<?php

namespace App\Services\Child\Learning;

use App\Models\Child;
use App\Models\LessonActivity;
use App\Services\Progress\LearningEngineService;

class ActivityAttemptService
{
    public function __construct(private readonly LearningEngineService $engine) {}

    public function isQuiz(LessonActivity $activity): bool
    {
        $content = $activity->localizedContent();

        return strtolower((string) $activity->activity_type) === 'quiz'
            || (is_array($content) && ! empty($content['question']));
    }

    /**
     * Grade a quiz answer on the server and run the learning engine.
     *
     * @return array{already_completed: bool, correct: bool, score: int, explanation: ?string, result: ?array<string, mixed>}
     */
    public function submitQuiz(Child $child, LessonActivity $activity, int $option): array
    {
        $existing = $child->activityProgress()->where('activity_id', $activity->id)->first();

        if ($existing?->completed) {
            return $this->alreadyCompleted((int) $existing->score);
        }

        $content = $activity->localizedContent();

        abort_unless(
            is_array($content) && ! empty($content['question']),
            422,
            'This activity does not contain a valid quiz question.'
        );

        $options = $content['options'] ?? null;

        abort_unless(
            is_array($options)
                && array_is_list($options)
                && $options !== []
                && array_key_exists($option, $options),
            422,
            'This quiz does not contain valid answer options.'
        );

        $correctAnswer = $this->correctAnswer($content['answer'] ?? null, $options);

        $score = $option === $correctAnswer ? 100 : 0;

        $result = $this->engine->completeActivity($child, $activity, $score);

        return [
            'already_completed' => false,
            'correct' => $score === 100,
            'score' => $score,
            'explanation' => $score === 100 ? ($content['explanation'] ?? null) : null,
            'result' => $result,
        ];
    }

    /**
     * Complete a non-quiz activity (story, video, project, AI chat, challenge).
     *
     * @return array{already_completed: bool, correct: bool, score: int, explanation: ?string, result: ?array<string, mixed>}
     */
    public function complete(Child $child, LessonActivity $activity): array
    {
        $existing = $child->activityProgress()->where('activity_id', $activity->id)->first();

        if ($existing?->completed) {
            return $this->alreadyCompleted((int) $existing->score);
        }

        abort_if(
            $this->isQuiz($activity),
            403,
            'Quiz activities must be completed by submitting an answer.'
        );

        $result = $this->engine->completeActivity($child, $activity, 100);

        return [
            'already_completed' => false,
            'correct' => true,
            'score' => 100,
            'explanation' => null,
            'result' => $result,
        ];
    }

    /**
     * Never coerce a missing or malformed answer to index 0.
     *
     * @param  array<int, mixed>  $options
     */
    private function correctAnswer(mixed $raw, array $options): int
    {
        if (is_int($raw)) {
            $answer = $raw;
        } elseif (is_string($raw) && preg_match('/^(0|[1-9][0-9]*)$/D', $raw) === 1) {
            $answer = (int) $raw;
        } else {
            abort(422, 'This quiz has an invalid answer configuration.');
        }

        abort_unless(
            array_key_exists($answer, $options),
            422,
            'This quiz answer does not match an available option.'
        );

        return $answer;
    }

    /**
     * @return array{already_completed: bool, correct: bool, score: int, explanation: ?string, result: ?array<string, mixed>}
     */
    private function alreadyCompleted(int $score): array
    {
        return [
            'already_completed' => true,
            'correct' => true,
            'score' => $score,
            'explanation' => null,
            'result' => null,
        ];
    }
}