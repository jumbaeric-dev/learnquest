<?php

namespace App\Services\ParentPortal;

use App\Models\User;
use App\Notifications\WelcomeParentNotification;
use App\Services\Billing\SubscriptionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParentRegistrationService
{
    public function __construct(
        private readonly SubscriptionService $subscriptions,
    ) {}

    public function register(array $data): User
    {
        $parent = DB::transaction(function () use ($data): User {
            $parent = User::create([
                'name' => trim($data['name']),
                'email' => Str::lower(trim($data['email'])),
                'password' => $data['password'],
                'free_plan_grandfathered' => (bool) config('learnquest.billing.free_plan_enabled', true),
            ]);

            $parent->assignRole('parent');

            return $parent;
        });

        try {
            $parent->sendEmailVerificationNotification();
        } catch (\Throwable $exception) {
            report($exception);
        }

        $trial = config('learnquest.billing.trial.requires_verified_email')
            ? null
            : $this->subscriptions->startTrialIfEligible($parent);

        try {
            $parent->notify(new WelcomeParentNotification($trial?->ends_at));
        } catch (\Throwable $exception) {
            report($exception);
        }

        return $parent;
    }
}
