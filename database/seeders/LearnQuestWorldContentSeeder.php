<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LearnQuestWorldContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MoneyFinancialWisdomWorldSeeder::class,

            CodingRoboticsEngineeringAges3To5Seeder::class,
            CodingRoboticsEngineeringWorldSeeder::class,
            CodingRoboticsEngineeringAges10To14Seeder::class,

            AIFutureIntelligenceAges3To5Seeder::class,
            AIFutureIntelligenceWorldSeeder::class,
            AIFutureIntelligenceAges10To14Seeder::class,

            MathNumberSenseAges3To5Seeder::class,
            MathNumberSenseWorldSeeder::class,
            MathNumberSenseAges10To14Seeder::class,

            SelfDiscoveryFeelingsAges3To5Seeder::class,
            SelfDiscoveryFeelingsWorldSeeder::class,
            SelfDiscoveryFeelingsAges10To14Seeder::class,
        ]);
    }
}