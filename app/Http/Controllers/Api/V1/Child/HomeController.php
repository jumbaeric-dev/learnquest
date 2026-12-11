<?php

namespace App\Http\Controllers\Api\V1\Child;

use App\Models\Course;
use App\Models\Subject;
use App\Services\Child\Dashboard\UniverseDashboardService;
use App\Services\Child\Learning\ChildAgeBandService;
use App\Services\Child\Learning\DailyChallengeService;
use App\Services\Child\Learning\LearningJourneyService;
use App\Services\Child\Worlds\WorldService;
use App\Support\Api\LearningPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends ChildApiController
{
    public function dashboard(UniverseDashboardService $dashboard): JsonResponse
    {
        return response()->json(['data' => $dashboard->cachedDashboard($this->child())]);
    }

    /**
     * Where the child should continue: ids the app can open directly.
     */
    public function journey(LearningJourneyService $journey): JsonResponse
    {
        $child = $this->child();

        $course = $journey->getCurrentCourse($child);
        $lesson = $journey->getCurrentLesson($child);
        $activity = $journey->getCurrentActivity($child);

        return response()->json(['data' => [
            'course' => $course ? [
                'id' => $course->id,
                'title' => $course->localized('title'),
                'progress_percent' => $journey->getCourseProgressPercentage($child, $course),
            ] : null,
            'lesson' => $lesson ? [
                'id' => $lesson->id,
                'title' => $lesson->localized('title'),
            ] : null,
            'activity' => $activity ? [
                'id' => $activity->id,
                'title' => $activity->localized('title'),
                'type' => strtolower((string) $activity->activity_type),
            ] : null,
        ]]);
    }

    public function worlds(UniverseDashboardService $dashboard): JsonResponse
    {
        $this->child();

        return response()->json(['data' => $dashboard->learningWorlds()]);
    }

    public function world(Subject $subject, WorldService $worlds): JsonResponse
    {
        abort_unless($subject->is_active, 404);

        return response()->json(['data' => $worlds->world($this->child(), $subject)]);
    }

    /**
     * Published courses for this child's age band, optionally for one world.
     */
    public function courses(
        Request $request,
        ChildAgeBandService $ageBands,
        LearningPresenter $presenter,
    ): JsonResponse {
        $child = $this->child();

        $world = $request->validate([
            'world' => ['nullable', 'string', 'max:100'],
        ])['world'] ?? null;

        $courses = Course::query()
            ->where('is_published', true)
            ->whereHas('subject', function ($query) use ($world): void {
                $query->where('is_active', true)
                    ->when($world, fn ($q) => $q->where('slug', $world));
            })
            ->with('subject')
            ->orderBy('subject_id')
            ->orderBy('position')
            ->get()
            ->filter(fn (Course $course): bool => $ageBands->allowsCourse($course, $child))
            ->values();

        $progress = $child->courseProgress()
            ->whereIn('course_id', $courses->pluck('id'))
            ->get()
            ->keyBy('course_id');

        return response()->json([
            'data' => $courses
                ->map(fn (Course $course): array => $presenter->courseCard($course, $progress->get($course->id)))
                ->all(),
        ]);
    }

    public function dailyChallenges(DailyChallengeService $challenges): JsonResponse
    {
        return response()->json(['data' => $challenges->forChild($this->child())]);
    }

    public function claimDailyChallenge(string $key, DailyChallengeService $challenges): JsonResponse
    {
        $child = $this->child();

        if ($this->isPreview()) {
            return $this->previewResponse();
        }

        $result = $challenges->claim($child, $key);

        if ($result === null) {
            return $this->error(
                'challenge_not_claimable',
                'This challenge is not completed yet, or was already claimed today.',
                422
            );
        }

        return response()->json(['data' => $result]);
    }
}