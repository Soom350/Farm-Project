<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'full_name',
        'phone',
        'company_name',
        'locale',
        'timezone',
        'default_shipping_country',
        'default_shipping_line1',
        'default_shipping_line2',
        'default_shipping_city',
        'default_shipping_region',
        'default_shipping_postal_code',
        'default_billing_country',
        'default_billing_line1',
        'default_billing_line2',
        'default_billing_city',
        'default_billing_region',
        'default_billing_postal_code',
        'email_verified_at',
    ];

    protected $hidden = [
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
        ];
    }

    public function getNameAttribute(): string
    {
        return (string) $this->full_name;
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function syncAdminFlag(bool $isAdmin): void
    {
        if ((bool) $this->is_admin === $isAdmin) {
            return;
        }

        $this->forceFill(['is_admin' => $isAdmin])->save();
    }

    public function sendEmailVerificationNotification(): void
    {
        if ($this->email === '') {
            return;
        }

        app(\App\Services\RegistrationService::class)->resend($this->email);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function syncSupabaseAccount(): void
    {
        app(\App\Services\RegistrationService::class)->syncUserToSupabase($this);
    }
}
