<?php

namespace App\Http\Resources\Api;

use App\Models\Child;
use App\Services\Child\Learning\ChildAgeBandService;
use App\Services\LevelService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Child
 */
class ChildResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Child $child */
        $child = $this->resource;
        $levels = app(LevelService::class);

        return [
            'id' => $child->id,
            'first_name' => $child->first_name,
            'last_name' => $child->last_name,
            'username' => $child->username,
            'avatar' => $child->avatar,
            'age_group' => app(ChildAgeBandService::class)->ageGroupFor($child),
            'xp' => (int) $child->xp,
            'level' => (int) $child->level,
            'next_level_xp' => $levels->nextLevelXp($child),
            'xp_remaining' => $levels->xpRemaining($child),
            'level_progress_percent' => (int) round($levels->progressToNextLevel($child)),
            'streak_days' => (int) ($child->streak?->current_streak ?? 0),
        ];
    }
}