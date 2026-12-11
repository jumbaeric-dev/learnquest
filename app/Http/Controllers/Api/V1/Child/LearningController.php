<?php

namespace App\Http\Controllers\Api\V1\Child;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Services\Child\Learning\ActivityAttemptService;
use App\Services\Child\Learning\LearningContentAccessService;
use App\Support\Api\LearningPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LearningController extends ChildApiController
{
    public function __construct(
        private readonly LearningContentAccessService $access,
        private readonly LearningPresenter $presenter,
        private readonly ActivityAttemptService $attempts,
    ) {}

    public function course(Course $course): JsonResponse
    {
        $child = $this->child();
        $course = $this->access->course($course, $child);

        return response()->json(['data' => $this->presenter->course($course, $child)]);
    }

    public function lesson(Lesson $lesson): JsonResponse
    {
        $child = $this->child();
        $lesson = $this->access->lesson($lesson, $child);

        return response()->json(['data' => $this->presenter->lesson($lesson, $child)]);
    }

    public function activity(LessonActivity $activity): JsonResponse
    {
        $child = $this->child();
        $activity = $this->access->activity($activity, $child);

        return response()->json(['data' => $this->presenter->activity($activity, $child)]);
    }

    /**
     * Submit a quiz answer. The correct answer stays on the server.
     */
    public function submit(Request $request, LessonActivity $activity): JsonResponse
    {
        $data = $request->validate([
            'option' => ['required', 'integer', 'min:0'],
        ]);

        $child = $this->child();

        if ($this->isPreview()) {
            return $this->previewResponse();
        }

        $activity = $this->access->activity($activity, $child);
        $xpBefore = (int) $child->xp;

        $attempt = $this->attempts->submitQuiz($child, $activity, (int) $data['option']);

        return response()->json(['data' => $this->attemptPayload($attempt, $xpBefore)]);
    }

    /**
     * Complete a story, video, project, AI chat, or coding challenge.
     */
    public function complete(LessonActivity $activity): JsonResponse
    {
        $child = $this->child();

        if ($this->isPreview()) {
            return $this->previewResponse();
        }

        $activity = $this->access->activity($activity, $child);
        $xpBefore = (int) $child->xp;

        $attempt = $this->attempts->complete($child, $activity);

        return response()->json(['data' => $this->attemptPayload($attempt, $xpBefore)]);
    }

    /**
     * @param  array<string, mixed>  $attempt
     * @return array<string, mixed>
     */
    private function attemptPayload(array $attempt, int $xpBefore): array
    {
        return [
            'saved' => true,
            'already_completed' => $attempt['already_completed'],
            'correct' => $attempt['correct'],
            'passed' => $attempt['correct'],
            'score' => $attempt['score'],
            'explanation' => $attempt['explanation'],
            'outcome' => $attempt['result']
                ? $this->presenter->outcome($attempt['result'], $xpBefore)
                : null,
        ];
    }
}