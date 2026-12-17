<?php

namespace App\Services\ParentPortal;

use App\Models\User;
use App\Models\Marketer;
use App\Notifications\WelcomeParentNotification;
use App\Services\Billing\SubscriptionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParentRegistrationService
{
    public function __construct(
        private readonly SubscriptionService $subscriptions,
    ) {}

    public function register(array $data, ?int $referralMarketerId = null): User
    {
        $parent = DB::transaction(function () use ($data, $referralMarketerId): User {
            $marketer = $referralMarketerId === null
                ? null
                : Marketer::query()->approved()->findOrFail($referralMarketerId);

            $parent = User::create([
                'name' => trim($data['name']),
                'email' => Str::lower(trim($data['email'])),
                'password' => $data['password'],
                'referral_marketer_id' => $marketer?->id,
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
