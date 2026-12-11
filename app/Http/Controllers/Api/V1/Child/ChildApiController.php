<?php

namespace App\Http\Controllers\Api\V1\Child;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Services\Child\Context\CurrentChildService;
use Illuminate\Http\JsonResponse;

abstract class ChildApiController extends Controller
{
    protected function child(): Child
    {
        $child = app(CurrentChildService::class)->current();

        abort_unless($child, 403);

        return $child;
    }

    /**
     * A parent token previewing a child. Progress is never saved.
     */
    protected function isPreview(): bool
    {
        return app(CurrentChildService::class)->isParentPreview();
    }

    protected function previewResponse(): JsonResponse
    {
        return response()->json(['data' => [
            'saved' => false,
            'preview' => true,
            'message' => 'Preview mode: answers are not saved to your child\'s progress.',
        ]]);
    }

    protected function error(string $code, string $message, int $status): JsonResponse
    {
        return response()->json(['message' => $message, 'code' => $code], $status);
    }
}