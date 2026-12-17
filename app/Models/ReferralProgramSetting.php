<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralProgramSetting extends Model
{
    protected $fillable = [
        'is_active',
        'commission_mode',
        'fixed_amount_minor',
        'fixed_currency',
        'percentage_basis_points',
        'updated_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'fixed_amount_minor' => 'integer',
            'percentage_basis_points' => 'integer',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate(
            ['id' => 1],
            [
                'is_active' => false,
                'commission_mode' => 'percentage',
                'fixed_amount_minor' => 0,
                'fixed_currency' => 'KES',
                'percentage_basis_points' => 0,
            ],
        );
    }
}
