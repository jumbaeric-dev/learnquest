<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralCommission extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    protected $fillable = [
        'marketer_id',
        'referred_user_id',
        'payment_id',
        'commission_mode',
        'commission_amount_minor',
        'currency',
        'percentage_basis_points',
        'fixed_amount_minor',
        'status',
        'paid_by_user_id',
        'paid_at',
        'payout_reference',
        'payout_note',
    ];

    protected function casts(): array
    {
        return [
            'commission_amount_minor' => 'integer',
            'percentage_basis_points' => 'integer',
            'fixed_amount_minor' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function marketer(): BelongsTo
    {
        return $this->belongsTo(Marketer::class);
    }

    public function referredUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by_user_id');
    }

    public function formattedAmount(): string
    {
        return Money::format($this->commission_amount_minor, $this->currency);
    }
}
