<?php

namespace App\Support\Api;

use App\Models\Badge;
use App\Models\Child;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Services\Billing\EntitlementService;
use App\Services\Child\Learning\LearningJourneyService;
use App\Support\VideoEmbed;

class LearningPresenter
{
    public function __construct(
        private readonly LearningJourneyService $journey,
        private readonly EntitlementService $plans,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function courseCard(Course $course, ?CourseProgress $progress): array
    {
        return [
            'id' => $course->id,
            'title' => $course->localized('title'),
            'description' => $course->localized('description'),
            'age_group' => $course->age_group,
            'world' => [
                'id' => $course->subject?->id,
                'slug' => $course->subject?->slug,
                'name' => $course->subject?->localized('name'),
                'icon' => $course->subject?->icon,
                'theme_color' => $course->subject?->theme_color,
            ],
            'progress_percent' => (int) round($progress?->progress_percentage ?? 0),
            'completed' => (bool) $progress?->completed,
        ];
    }

    /**
     * Expects the course loaded by LearningContentAccessService::course().
     *
     * @return array<string, mixed>
     */
    public function course(Course $course, Child $child): array
    {
        $progress = $child->courseProgress()->where('course_id', $course->id)->first();

        $lessonIds = $course->modules->flatMap(fn ($module) => $module->lessons)->pluck('id');

        $completedIds = $child->lessonProgress()
            ->whereIn('lesson_id', $lessonIds)
            ->where('completed', true)
            ->pluck('lesson_id')
            ->all();

        $current = $this->journey->getCurrentCourse($child);

        return array_merge($this->courseCard($course, $progress), [
            'is_current_course' => $current !== null && (int) $current->id === (int) $course->id,
            'total_lessons' => $lessonIds->count(),
            'completed_lessons' => count($completedIds),
            'total_xp' => (int) $course->modules->flatMap(fn ($module) => $module->lessons)->sum('xp_reward'),
            'modules' => $course->modules->map(function ($module) use ($child, $completedIds): array {
                $first = $module->lessons->first();

                return [
                    'id' => $module->id,
                    'title' => $module->localized('title'),
                    'description' => $module->localized('description'),
                    'position' => $module->position,
                    // Plans limit how many modules per course are open.
                    'included_in_plan' => $first ? $this->plans->isLessonIncluded($child, $first) : true,
                    'lessons' => $module->lessons->map(fn (Lesson $lesson): array => [
                        'id' => $lesson->id,
                        'title' => $lesson->localized('title'),
                        'description' => $lesson->localized('description'),
                        'position' => $lesson->position,
                        'xp_reward' => (int) $lesson->xp_reward,
                        'estimated_minutes' => $lesson->estimated_minutes,
                        'activity_count' => $lesson->activities->count(),
                        'completed' => in_array($lesson->id, $completedIds, true),
                    ])->values()->all(),
                ];
            })->values()->all(),
        ]);
    }

    /**
     * Expects the lesson loaded by LearningContentAccessService::lesson().
     *
     * @return array<string, mixed>
     */
    public function lesson(Lesson $lesson, Child $child): array
    {
        $completedIds = $child->activityProgress()
            ->whereIn('activity_id', $lesson->activities->pluck('id'))
            ->where('completed', true)
            ->pluck('activity_id')
            ->all();

        $next = $lesson->activities->first(
            fn (LessonActivity $activity): bool => ! in_array($activity->id, $completedIds, true)
        );

        return [
            'id' => $lesson->id,
            'title' => $lesson->localized('title'),
            'description' => $lesson->localized('description'),
            'xp_reward' => (int) $lesson->xp_reward,
            'estimated_minutes' => $lesson->estimated_minutes,
            'course' => [
                'id' => $lesson->module->course->id,
                'title' => $lesson->module->course->localized('title'),
            ],
            'completed' => $child->lessonProgress()
                ->where('lesson_id', $lesson->id)
                ->where('completed', true)
                ->exists(),
            'next_activity_id' => $next?->id,
            'activities' => $lesson->activities->map(fn (LessonActivity $activity): array => [
                'id' => $activity->id,
                'title' => $activity->localized('title'),
                'type' => strtolower((string) $activity->activity_type),
                'xp_reward' => (int) $activity->xp_reward,
                'position' => $activity->position,
                'completed' => in_array($activity->id, $completedIds, true),
            ])->values()->all(),
        ];
    }

    /**
     * Expects the activity loaded by LearningContentAccessService::activity().
     *
     * @return array<string, mixed>
     */
    public function activity(LessonActivity $activity, Child $child): array
    {
        $progress = $child->activityProgress()->where('activity_id', $activity->id)->first();

        return [
            'id' => $activity->id,
            'title' => $activity->localized('title'),
            'type' => strtolower((string) $activity->activity_type),
            'xp_reward' => (int) $activity->xp_reward,
            'lesson' => [
                'id' => $activity->lesson->id,
                'title' => $activity->lesson->localized('title'),
            ],
            'course' => [
                'id' => $activity->lesson->module->course->id,
            ],
            'skills' => $activity->skills->map(fn ($skill): array => [
                'id' => $skill->id,
                'name' => $skill->name,
            ])->values()->all(),
            'content' => $this->content($activity),
            'progress' => [
                'attempted' => $progress !== null,
                'completed' => (bool) $progress?->completed,
                'score' => $progress?->score,
            ],
        ];
    }

    /**
     * Client-safe activity content. Never exposes quiz answers or AI system prompts.
     *
     * @return array<string, mixed>
     */
    private function content(LessonActivity $activity): array
    {
        $content = $activity->localizedContent();
        $type = strtolower((string) $activity->activity_type);

        $out = [
            'body' => $content['instructions']
                ?? $content['story_text']
                ?? $content['project_description']
                ?? $content['challenge']
                ?? $content['goal']
                ?? null,
        ];

        if ($type === 'quiz' || ! empty($content['question'])) {
            $out['quiz'] = [
                'question' => $content['question'] ?? null,
                'options' => collect($content['options'] ?? [])
                    ->map(fn ($option): string => is_array($option) ? (string) ($option['option'] ?? '') : (string) $option)
                    ->values()
                    ->all(),
            ];
        }

        if ($type === 'video') {
            $url = $content['video_url'] ?? null;

            $out['video'] = [
                'url' => $url,
                'player' => VideoEmbed::resolve($url),
                'duration_seconds' => $content['duration'] ?? null,
                'transcript' => $content['transcript'] ?? null,
            ];
        }

        if ($type === 'project') {
            $out['steps'] = $content['steps'] ?? [];
        }

        if ($type === 'coding_challenge') {
            $out['difficulty'] = $content['difficulty'] ?? 'easy';
            $out['hints'] = $content['hints'] ?? [];
        }

        if ($type === 'ai_chat') {
            $out['goal'] = $content['goal'] ?? null;
        }

        return $out;
    }

    /**
     * Summarise what a completion changed, for the celebration screen.
     *
     * @param  array<string, mixed>  $result
     * @return array<string, mixed>
     */
    public function outcome(array $result, int $xpBefore): array
    {
        $level = $result['level'];

        return [
            'xp' => (int) $result['xp'],
            'xp_gained' => max(0, (int) $result['xp'] - $xpBefore),
            'level' => [
                'current' => (int) $level['new_level'],
                'previous' => (int) $level['old_level'],
                'leveled_up' => (bool) $level['leveled_up'],
            ],
            'streak_days' => $result['streak']?->current_streak,
            'lesson_completed' => (bool) data_get($result, 'lesson_progress.completed'),
            'course_completed' => (bool) data_get($result, 'course_progress.completed'),
            'course_progress_percent' => (int) round((float) data_get($result, 'course_progress.progress_percentage', 0)),
            'badges' => $this->badges(array_merge($result['badges'] ?? [], $result['achievements'] ?? [])),
        ];
    }

    /**
     * @param  array<int, mixed>  $badges
     * @return array<int, array<string, mixed>>
     */
    public function badges(array $badges): array
    {
        return collect($badges)
            ->filter(fn ($badge): bool => $badge instanceof Badge)
            ->unique('id')
            ->map(fn (Badge $badge): array => [
                'id' => $badge->id,
                'slug' => $badge->slug,
                'name' => $badge->name,
                'description' => $badge->description,
                'icon' => $badge->icon,
                'xp_reward' => (int) $badge->xp_reward,
            ])
            ->values()
            ->all();
    }
}