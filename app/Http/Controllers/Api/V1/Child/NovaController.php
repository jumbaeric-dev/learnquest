<?php

namespace App\Http\Controllers\Api\V1\Child;

use App\Services\Nova\NovaConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NovaController extends ChildApiController
{
    public function messages(NovaConversationService $nova): JsonResponse
    {
        $child = $this->child();

        // A previewing parent must not be able to read the child's chats.
        if ($this->isPreview()) {
            return response()->json(['data' => [
                'messages' => [],
                'limit_reached' => false,
                'preview' => true,
            ]]);
        }

        return response()->json(['data' => [
            'messages' => $nova->history($child),
            'limit_reached' => $nova->hasReachedDailyLimit($child),
            'preview' => false,
        ]]);
    }

    public function send(Request $request, NovaConversationService $nova): JsonResponse
    {
        $request->merge(['message' => trim((string) $request->input('message'))]);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $child = $this->child();

        if ($this->isPreview()) {
            return response()->json(['data' => [
                'reply' => 'You\'re previewing as a parent, so Nova stays quiet here and nothing is saved.',
                'saved' => false,
                'limit_reached' => false,
            ]]);
        }

        if ($nova->hasReachedDailyLimit($child)) {
            return $this->error(
                'nova_limit_reached',
                'You have used all your Nova messages for today. Come back tomorrow!',
                429
            );
        }

        $reply = $nova->respond($child, $data['message']);

        return response()->json(['data' => [
            'reply' => $reply,
            'saved' => true,
            'limit_reached' => $nova->hasReachedDailyLimit($child),
        ]]);
    }
}