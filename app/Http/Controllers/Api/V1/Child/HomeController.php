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

        $filters = $request->validate([
            'world' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);
        $world = $filters['world'] ?? null;
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 20);
        $ageGroup = $ageBands->ageGroupFor($child);
        $canonicalWorlds = ChildAgeBandService::CANONICAL_WORLD_SLUGS;

        $courses = Course::query()
            ->where('is_published', true)
            ->whereHas('subject', function ($query) use ($world): void {
                $query->where('is_active', true)
                    ->when($world, fn ($q) => $q->where('slug', $world));
            })
            ->where(function ($query) use ($canonicalWorlds, $ageGroup): void {
                $query->whereHas('subject', fn ($subject) => $subject->whereNotIn('slug', $canonicalWorlds))
                    ->orWhere(function ($canonical) use ($canonicalWorlds, $ageGroup): void {
                        $canonical->whereHas('subject', fn ($subject) => $subject->whereIn('slug', $canonicalWorlds));

                        if ($ageGroup === null) {
                            $canonical->whereRaw('1 = 0');
                        } else {
                            $canonical->where('age_group', $ageGroup);
                        }
                    });
            })
            ->with('subject')
            ->orderBy('subject_id')
            ->orderBy('position')
            ->paginate($perPage, ['*'], 'page', $page);

        $progress = $child->courseProgress()
            ->whereIn('course_id', $courses->getCollection()->pluck('id'))
            ->get()
            ->keyBy('course_id');

        return response()->json([
            'data' => $courses->getCollection()
                ->map(fn (Course $course): array => $presenter->courseCard($course, $progress->get($course->id)))
                ->all(),
            'meta' => [
                'current_page' => $courses->currentPage(),
                'per_page' => $courses->perPage(),
                'last_page' => $courses->lastPage(),
                'total' => $courses->total(),
                'has_more' => $courses->hasMorePages(),
            ],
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