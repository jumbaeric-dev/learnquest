<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\PlanPrice;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(['key' => 'free'], [
            'name' => 'Explorer',
            'tagline' => 'Everything your child needs to start exploring.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $premium = Plan::updateOrCreate(['key' => 'premium'], [
            'name' => 'Family Premium',
            'tagline' => 'The full LearnQuest universe for the whole family.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        /*
         * Production subscription prices in minor units.
         * USD follows the app's existing displayed conversion: KES 100 = USD 1.
         * Re-running this seeder updates these existing price records in place.
         */
        $prices = [
            ['KES', 1, 200000],   // KSh 2,000.00
            ['KES', 3, 600000],   // KSh 6,000.00
            ['KES', 12, 1800000], // KSh 18,000.00
            ['USD', 1, 2000],     // $20.00
            ['USD', 3, 6000],     // $60.00
            ['USD', 12, 18000],   // $180.00
        ];

        foreach ($prices as [$currency, $months, $amount]) {
            PlanPrice::updateOrCreate(
                [
                    'plan_id' => $premium->id,
                    'currency' => $currency,
                    'months' => $months,
                ],
                [
                    'amount_minor' => $amount,
                    'is_active' => true,
                ]
            );
        }
    }
}