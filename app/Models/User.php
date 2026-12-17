<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;

#[Fillable(["name", "email", "password", "free_plan_grandfathered", "locale", "referral_marketer_id"])]
#[Hidden(["password", "remember_token"])]
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
  /** @use HasFactory<UserFactory> */
  use HasApiTokens, HasFactory, Notifiable;
  use HasRoles;

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      "email_verified_at" => "datetime",
      "free_plan_grandfathered" => "boolean",
      "password" => "hashed",
      "referral_converted_at" => "datetime",
    ];
  }

  public function canAccessPanel(Panel $panel): bool
  {
    return $this->hasAnyRole(["admin", "content_creator", "school_admin"]);
  }

  public function child()
  {
    return $this->hasOne(Child::class);
  }

  public function isAdmin(): bool
  {
    return $this->hasRole("admin");
  }

  public function isTeacher(): bool
  {
    return $this->hasRole("teacher");
  }

  public function isParent(): bool
  {
    return $this->hasRole("parent");
  }

  public function isContentCreator(): bool
  {
    return $this->hasRole("content_creator");
  }

  public function isSchoolAdmin(): bool
  {
    return $this->hasRole("school_admin");
  }

  public function isMarketer(): bool
  {
    return $this->hasRole("marketer");
  }

  public function marketer(): HasOne
  {
    return $this->hasOne(Marketer::class);
  }

  public function referralMarketer(): BelongsTo
  {
    return $this->belongsTo(Marketer::class, "referral_marketer_id");
  }

  public function children()
  {
    return $this->hasMany(Child::class, "parent_id");
  }

  public function payments()
  {
    return $this->hasMany(Payment::class);
  }

  public function sendPasswordResetNotification($token): void
  {
    if ($this->isParent()) {
      $this->notify(new \App\Notifications\ParentResetPasswordNotification($token));

      return;
    }

    parent::sendPasswordResetNotification($token);
  }

    public function sendEmailVerificationNotification(): void
  {
    $this->notify(new \App\Notifications\ParentVerifyEmailNotification());
  }
}
