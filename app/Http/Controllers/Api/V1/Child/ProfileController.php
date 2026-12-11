<?php

namespace App\Http\Controllers\Api\V1\Child;

use App\Http\Resources\Api\ChildResource;
use App\Services\Child\Dashboard\UniverseDashboardService;
use App\Support\Api\LearningPresenter;
use Illuminate\Http\JsonResponse;

class ProfileController extends ChildApiController
{
    public function show(UniverseDashboardService $dashboard, LearningPresenter $presenter): JsonResponse
    {
        $child = $this->child();

        $earned = $child->badges()
            ->orderByPivot('earned_at', 'desc')
            ->get()
            ->map(fn ($badge): array => array_merge(
                $presenter->badges([$badge])[0],
                ['earned_at' => $badge->pivot->earned_at],
            ))
            ->values()
            ->all();

        return response()->json(['data' => [
            'child' => (new ChildResource($child))->resolve(),
            'stats' => $dashboard->explorerStats($child),
            'skills' => $dashboard->skills($child),
            'badges' => $earned,
        ]]);
    }
}