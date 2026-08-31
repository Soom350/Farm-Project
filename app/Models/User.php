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
        'password',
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
        'is_admin',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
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

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
