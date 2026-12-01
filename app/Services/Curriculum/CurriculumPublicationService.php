<?php

namespace App\Services\Curriculum;

use App\Models\Course;
use App\Models\LessonActivity;
use App\Models\Subject;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Validates and explicitly publishes the canonical age-banded curriculum.
 *
 * Publication is intentionally separate from DatabaseSeeder: seeded content
 * remains private until an operator runs the publication command.
 */
class CurriculumPublicationService
{
    private const AGE_BANDS = [
        '3-5' => 'Little Explorers',
        '6-9' => 'Curious Explorers',
        '10-14' => 'Independent Explorers',
    ];

    /** @return Collection<int, Course> */
    public function validate(): Collection
    {
        $subjects = Subject::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($subjects->count() !== 12) {
            throw new RuntimeException(
                'Curriculum publication stopped: expected 12 active worlds; found '.$subjects->count().'.'
            );
        }

        $courses = collect();

        foreach ($subjects as $subject) {
            foreach (self::AGE_BANDS as $ageGroup => $ageLabel) {
                $suffix = ' — '.$ageLabel;

                $matches = Course::query()
                    ->where('subject_id', $subject->id)
                    ->where('age_group', $ageGroup)
                    ->where('title', 'like', '%'.$suffix)
                    ->with(['subject', 'modules.lessons.activities.skills'])
                    ->get();

                if ($matches->count() !== 1) {
                    throw new RuntimeException(
                        "Curriculum publication stopped: world '{$subject->name}' must have exactly one {$ageGroup} course ending '{$suffix}'; found {$matches->count()}."
                    );
                }

                $course = $matches->first();
                $this->validateCourse($course);
                $courses->push($course);
            }
        }

        if ($courses->count() !== 36) {
            throw new RuntimeException(
                'Curriculum publication stopped: expected 36 canonical courses; found '.$courses->count().'.'
            );
        }

        return $courses;
    }

    /**
     * @return array{courses:int,modules:int,lessons:int,activities:int}
     */
    public function publish(): array
    {
        // Complete every validation before writing anything.
        $courses = $this->validate();

        $counts = [
            'courses' => $courses->count(),
            'modules' => 0,
            'lessons' => 0,
            'activities' => 0,
        ];

        foreach ($courses as $course) {
            $counts['modules'] += $course->modules->count();

            foreach ($course->modules as $module) {
                $counts['lessons'] += $module->lessons->count();

                foreach ($module->lessons as $lesson) {
                    $counts['activities'] += $lesson->activities->count();
                }
            }
        }

        DB::transaction(function () use ($courses): void {
            foreach ($courses as $course) {
                $course->forceFill(['is_published' => true])->save();

                foreach ($course->modules as $module) {
                    foreach ($module->lessons as $lesson) {
                        $lesson->forceFill(['is_published' => true])->save();

                        foreach ($lesson->activities as $activity) {
                            $activity->forceFill(['is_published' => true])->save();
                        }
                    }
                }
            }
        });

        return $counts;
    }

    private function validateCourse(Course $course): void
    {
        $courseName = "Course '{$course->title}'";
        $this->assertText($course->title, "{$courseName} has no title.");
        $this->assertText($course->description, "{$courseName} has no learner-facing description.");

        if (! $course->subject?->is_active) {
            throw new RuntimeException("Curriculum publication stopped: {$courseName} belongs to an inactive world.");
        }

        if ($course->modules->count() !== 2) {
            throw new RuntimeException("Curriculum publication stopped: {$courseName} must contain exactly two modules.");
        }

        $lessons = $course->modules->flatMap(fn ($module) => $module->lessons);

        if ($lessons->count() !== 4) {
            throw new RuntimeException("Curriculum publication stopped: {$courseName} must contain exactly four lessons.");
        }

        foreach ($course->modules as $module) {
            $this->assertText($module->title, "{$courseName} contains a module without a title.");
            $this->assertText($module->description, "Module '{$module->title}' has no description.");

            if ($module->lessons->count() !== 2) {
                throw new RuntimeException("Curriculum publication stopped: module '{$module->title}' must contain exactly two lessons.");
            }
        }

        foreach ($lessons as $lesson) {
            $this->assertText($lesson->title, "{$courseName} contains a lesson without a title.");
            $this->assertText($lesson->description, "Lesson '{$lesson->title}' has no learner-facing teaching text.");

            if ((int) $lesson->estimated_minutes < 1) {
                throw new RuntimeException("Curriculum publication stopped: lesson '{$lesson->title}' has no valid estimated duration.");
            }

            if ($lesson->activities->count() !== 2) {
                throw new RuntimeException("Curriculum publication stopped: lesson '{$lesson->title}' must contain exactly two activities.");
            }

            $stories = $lesson->activities->where('activity_type', 'story');
            $quizzes = $lesson->activities->where('activity_type', 'quiz');

            if ($stories->count() !== 1 || $quizzes->count() !== 1) {
                throw new RuntimeException("Curriculum publication stopped: lesson '{$lesson->title}' must contain one story and one quiz.");
            }

            foreach ($lesson->activities as $activity) {
                $this->validateActivity($activity);
            }
        }
    }

    private function validateActivity(LessonActivity $activity): void
    {
        $this->assertText($activity->title, 'An activity has no title.');

        if (! $activity->skills->contains(fn ($skill) => (bool) $skill->is_active)) {
            throw new RuntimeException("Curriculum publication stopped: activity '{$activity->title}' has no active skill mapping.");
        }

        $content = $activity->content;

        if (! is_array($content)) {
            throw new RuntimeException("Curriculum publication stopped: activity '{$activity->title}' has invalid content.");
        }

        if ($activity->activity_type === 'story') {
            $this->assertText(
                $content['instructions'] ?? null,
                "Curriculum publication stopped: story '{$activity->title}' has no teaching instructions."
            );

            return;
        }

        if ($activity->activity_type !== 'quiz') {
            throw new RuntimeException("Curriculum publication stopped: activity '{$activity->title}' has an unsupported activity type.");
        }

        $options = $content['options'] ?? null;
        $answer = $content['answer'] ?? null;

        if (
            ! is_string($content['question'] ?? null)
            || trim($content['question']) === ''
            || ! is_array($options)
            || count($options) < 2
            || ! is_int($answer)
            || ! array_key_exists($answer, $options)
        ) {
            throw new RuntimeException("Curriculum publication stopped: quiz '{$activity->title}' has an invalid question, options, or answer.");
        }

        foreach ($options as $option) {
            if (! is_array($option) || ! is_string($option['option'] ?? null) || trim($option['option']) === '') {
                throw new RuntimeException("Curriculum publication stopped: quiz '{$activity->title}' contains an invalid option.");
            }
        }
    }

    private function assertText(mixed $value, string $message): void
    {
        if (! is_string($value) || trim($value) === '') {
            throw new RuntimeException($message);
        }
    }
}
