<?php

namespace Tests\Feature\Referrals;

use App\Models\Marketer;
use App\Models\Payment;
use App\Models\PlanPrice;
use App\Models\ReferralCommission;
use App\Models\ReferralProgramSetting;
use App\Models\User;
use App\Services\Billing\DTO\VerifiedPaymentWebhook;
use App\Services\Billing\PaymentService;
use App\Services\Billing\PaymentWebhookProcessor;
use App\Services\Referrals\ReferralAttributionService;
use Database\Seeders\PlanSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReferralProgramTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-16 12:00:00'));
        $this->seed(RolesSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(PlanSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function marketer(string $status = Marketer::STATUS_APPROVED): Marketer
    {
        $user = User::factory()->create();
        $user->assignRole('marketer');

        return Marketer::query()->create([
            'user_id' => $user->id,
            'referral_code' => Str::upper(Str::random(12)),
            'status' => $status,
        ]);
    }

    private function parentReferredBy(Marketer $marketer): User
    {
        $parent = User::factory()->create([
            'referral_marketer_id' => $marketer->id,
        ]);
        $parent->assignRole('parent');

        return $parent;
    }

    private function successfulPayment(User $parent): Payment
    {
        $price = PlanPrice::query()
            ->where('currency', 'KES')
            ->where('months', 1)
            ->whereHas('plan', fn ($query) => $query->where('key', 'premium'))
            ->firstOrFail();

        return app(PaymentService::class)->createPending($parent, $price, 'intasend');
    }

    private function successWebhook(Payment $payment, string $eventId): VerifiedPaymentWebhook
    {
        return new VerifiedPaymentWebhook(
            provider: $payment->provider,
            eventId: $eventId,
            eventType: 'payment.completed',
            paymentReference: $payment->reference,
            providerTransactionId: 'txn-'.$eventId,
            amountMinor: $payment->amount_minor,
            currency: $payment->currency,
            outcome: 'succeeded',
            signatureVerifiedAt: now()->toDateTimeImmutable(),
            metadata: [],
        );
    }

    public function test_marketer_can_apply_and_must_be_approved_before_using_a_referral_link(): void
    {
        $this->get(route('marketer.register'))->assertOk();
        $this->get(route('marketer.login'))->assertOk();

        $this->post(route('marketer.register.submit'), [
            'name' => 'Taylor Marketer',
            'email' => 'taylor@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
        ])->assertRedirect(route('marketer.dashboard'));

        $user = User::query()->where('email', 'taylor@example.com')->firstOrFail();
        $this->assertTrue($user->isMarketer());
        $this->assertSame(Marketer::STATUS_PENDING, $user->marketer->status);

        $this->actingAs($user)
            ->get(route('marketer.dashboard'))
            ->assertOk()
            ->assertSee('awaiting admin approval');

        $this->get(route('referral.visit', $user->marketer->referral_code))
            ->assertRedirect(route('parent.register'));
        $this->assertDatabaseCount('referral_clicks', 0);

        $this->post(route('marketer.logout'))->assertRedirect(route('marketer.login'));
        $this->post(route('marketer.login.submit'), [
            'email' => 'taylor@example.com',
            'password' => 'secure-pass-123',
        ])->assertRedirect(route('marketer.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_last_referral_click_cookie_attributes_parent_signup_within_30_days(): void
    {
        $marketer = $this->marketer();

        $this->get(route('referral.visit', $marketer->referral_code))
            ->assertRedirect(route('parent.register'))
            ->assertCookie(ReferralAttributionService::COOKIE_NAME);

        $this->withCookie(
            ReferralAttributionService::COOKIE_NAME,
            $marketer->referral_code.'|'.now()->timestamp,
        )->post(route('parent.register.submit'), [
            'name' => 'Referred Parent',
            'email' => 'referred@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
        ])->assertRedirect(route('parent.dashboard'));

        $parent = User::query()->where('email', 'referred@example.com')->firstOrFail();
        $this->assertSame($marketer->id, $parent->referral_marketer_id);
        $this->assertDatabaseHas('referral_clicks', ['marketer_id' => $marketer->id]);
    }

    public function test_out_of_window_referral_cookie_is_not_attributed(): void
    {
        $marketer = $this->marketer();

        $this->withCookie(
            ReferralAttributionService::COOKIE_NAME,
            $marketer->referral_code.'|'.now()->subDays(31)->timestamp,
        )->post(route('parent.register.submit'), [
            'name' => 'Unattributed Parent',
            'email' => 'unattributed@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
        ])->assertRedirect(route('parent.dashboard'));

        $parent = User::query()->where('email', 'unattributed@example.com')->firstOrFail();
        $this->assertNull($parent->referral_marketer_id);
    }

    public function test_first_successful_payment_creates_exactly_one_percentage_commission(): void
    {
        $marketer = $this->marketer();
        $parent = $this->parentReferredBy($marketer);
        ReferralProgramSetting::current()->update([
            'is_active' => true,
            'commission_mode' => 'percentage',
            'percentage_basis_points' => 1000,
        ]);

        $payment = $this->successfulPayment($parent);
        $processor = app(PaymentWebhookProcessor::class);
        $first = $processor->process($this->successWebhook($payment, 'referral-success'));
        $secondPayment = $this->successfulPayment($parent);
        $processor->process($this->successWebhook($secondPayment, 'referral-second-payment'));

        $this->assertSame('succeeded', $first['status']);
        $this->assertSame(1, ReferralCommission::query()->count());
        $commission = ReferralCommission::query()->firstOrFail();
        $this->assertSame($marketer->id, $commission->marketer_id);
        $this->assertSame($parent->id, $commission->referred_user_id);
        $this->assertSame($payment->id, $commission->payment_id);
        $this->assertSame(intdiv($payment->amount_minor, 10), $commission->commission_amount_minor);
        $this->assertSame(ReferralCommission::STATUS_PENDING, $commission->status);
    }

    public function test_fixed_commission_uses_configured_amount_and_currency(): void
    {
        $marketer = $this->marketer();
        $parent = $this->parentReferredBy($marketer);
        ReferralProgramSetting::current()->update([
            'is_active' => true,
            'commission_mode' => 'fixed',
            'fixed_amount_minor' => 7500,
            'fixed_currency' => 'KES',
        ]);

        $payment = $this->successfulPayment($parent);
        app(PaymentWebhookProcessor::class)->process(
            $this->successWebhook($payment, 'referral-fixed-success'),
        );

        $commission = ReferralCommission::query()->firstOrFail();
        $this->assertSame(7500, $commission->commission_amount_minor);
        $this->assertSame('KES', $commission->currency);
        $this->assertSame('fixed', $commission->commission_mode);
    }

    public function test_admin_can_approve_marketers_configure_commission_and_record_one_manual_payout(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findByName('admin'));
        $marketer = $this->marketer(Marketer::STATUS_PENDING);
        $commission = ReferralCommission::query()->create([
            'marketer_id' => $marketer->id,
            'commission_mode' => 'fixed',
            'commission_amount_minor' => 5000,
            'currency' => 'KES',
            'status' => ReferralCommission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.referrals.marketers.approve', $marketer))
            ->assertRedirect();
        $this->assertSame(Marketer::STATUS_APPROVED, $marketer->fresh()->status);
        $this->get(route('admin.referrals.index'))
            ->assertOk()
            ->assertSee('Commission settings')
            ->assertSee('Marketer applications')
            ->assertSee('Commission ledger');

        $this->put(route('admin.referrals.settings'), [
            'is_active' => '1',
            'commission_mode' => 'percentage',
            'percentage' => '12.50',
        ])->assertRedirect();
        $settings = ReferralProgramSetting::current()->fresh();
        $this->assertTrue($settings->is_active);
        $this->assertSame(1250, $settings->percentage_basis_points);

        $this->post(route('admin.referrals.commissions.paid', $commission), [
            'payout_reference' => 'BANK-123',
        ])->assertRedirect();
        $this->assertSame(ReferralCommission::STATUS_PAID, $commission->fresh()->status);
        $this->assertSame($admin->id, $commission->fresh()->paid_by_user_id);

        $this->post(route('admin.referrals.commissions.paid', $commission), [])
            ->assertSessionHasErrors('commission');
    }

    public function test_non_admin_cannot_manage_referral_program(): void
    {
        $marketer = $this->marketer();

        $this->actingAs($marketer->user)
            ->get(route('admin.referrals.index'))
            ->assertForbidden();
    }
}
