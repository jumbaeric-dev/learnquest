<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class MilestoneBadgeSeeder extends Seeder
{
    /**
     * Awarded by BadgeService from the slug pattern.
     *
     * slug => [name, description, icon, xp reward]
     */
    private const AUTOMATIC_BADGES = [
        'xp-100' => ['Spark Collector', 'Earned 100 XP.', 'heroicon-o-bolt', 10],
        'xp-1000' => ['XP Explorer', 'Earned 1,000 XP.', 'heroicon-o-sparkles', 40],
        'xp-2500' => ['XP Adventurer', 'Earned 2,500 XP.', 'heroicon-o-rocket-launch', 75],
        'xp-4000' => ['XP Hero', 'Earned 4,000 XP.', 'heroicon-o-trophy', 150],
        'level-3' => ['Level 3 Learner', 'Reached Level 3.', 'heroicon-o-star', 15],
        'level-5' => ['Rising Star', 'Reached Level 5.', 'heroicon-o-star', 30],
        'level-7' => ['Quest Hero', 'Reached Level 7.', 'heroicon-o-flag', 60],
        'level-10' => ['Master Explorer', 'Reached Level 10, the top level.', 'heroicon-o-trophy', 150],
        'streak-3' => ['Streak Starter', 'Learned for 3 days in a row.', 'heroicon-o-fire', 20],
        'streak-14' => ['Fortnight Flame', 'Learned for 14 days in a row.', 'heroicon-o-fire', 100],
    ];

    /**
     * Awarded by AchievementService::worldBadges().
     *
     * world slug => [explorer name, champion name, icon, label]
     */
    private const WORLD_BADGES = [
        'money-financial-wisdom' => ['Money Explorer', 'Money Champion', 'heroicon-o-banknotes', 'Money'],
        'math-number-sense' => ['Number Explorer', 'Math Champion', 'heroicon-o-calculator', 'Math'],
        'coding-robotics-engineering' => ['Code Explorer', 'Code Champion', 'heroicon-o-code-bracket', 'Coding'],
        'ai-future-intelligence' => ['Curious About AI', 'AI Champion', 'heroicon-o-cpu-chip', 'AI'],
        'self-discovery' => ['Feelings Explorer', 'Heart Hero', 'heroicon-o-heart', 'Self-Discovery'],
        'people-relationships' => ['Kindness Explorer', 'Teamwork Champion', 'heroicon-o-users', 'People and Relationships'],
        'critical-thinking' => ['Thinking Explorer', 'Thinking Champion', 'heroicon-o-light-bulb', 'Critical Thinking'],
        'digital-life-safety' => ['Safe Surfer', 'Digital Champion', 'heroicon-o-shield-check', 'Digital Life'],
        'science-nature-universe' => ['Nature Explorer', 'Science Champion', 'heroicon-o-beaker', 'Science'],
        'reading-storytelling' => ['Story Explorer', 'Story Champion', 'heroicon-o-book-open', 'Reading and Storytelling'],
    ];

    public function run(): void
    {
        foreach (self::AUTOMATIC_BADGES as $slug => [$name, $description, $icon, $xp]) {
            $this->upsert($slug, $name, $description, $icon, $xp);
        }

        foreach (self::WORLD_BADGES as $world => [$explorer, $champion, $icon, $label]) {
            $this->upsert(
                $world . '-explorer',
                $explorer,
                "Finished your first lesson in the {$label} world.",
                $icon,
                25
            );

            $this->upsert(
                $world . '-champion',
                $champion,
                "Completed a full course in the {$label} world.",
                $icon,
                100
            );
        }

        $this->command?->info(
            'Milestone badges seeded: '
                . (count(self::AUTOMATIC_BADGES) + (count(self::WORLD_BADGES) * 2)) . '.'
        );
    }

    private function upsert(string $slug, string $name, string $description, string $icon, int $xp): void
    {
        Badge::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'description' => $description,
                'icon' => $icon,
                'xp_reward' => $xp,
                'is_active' => true,
            ]
        );
    }
}