<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function __construct(private SupabaseAuthClient $supabase) {}

    /** @param array<string, mixed> $data */
    public function register(array $data): void
    {
        $this->supabase->signUp((string) $data['email'], (string) $data['password'], $this->metadata($data), supabase_callback_url());
    }

    public function resend(string $email): void
    {
        $this->supabase->resendSignup($email, supabase_callback_url());
    }

    /** @param array<string, mixed> $identity */
    public function loginFromSupabase(array $identity): User
    {
        $id = (string) ($identity['id'] ?? '');
        $email = strtolower((string) ($identity['email'] ?? ''));
        $metadata = (array) ($identity['user_metadata'] ?? []);
        $confirmedAt = $identity['email_confirmed_at'] ?? null;
        if ($id === '' || $email === '') {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.supabase_unavailable'),
            ]);
        }
        if (! is_string($confirmedAt) || $confirmedAt === '') {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.verify_before_login'),
            ]);
        }

        $user = User::query()->where('supabase_id', $id)->first()
            ?: User::query()->where('email', $email)->first()
            ?: new User;

        if ($user->supabase_id !== null && (string) $user->supabase_id !== $id) {
            throw ValidationException::withMessages([
                'email' => __('site.auth.err.supabase_unavailable'),
            ]);
        }

        $user->fill([
            'email' => $email,
            'full_name' => (string) ($metadata['full_name'] ?? $user->full_name ?? $email),
            'phone' => $metadata['phone'] ?? $user->phone,
            'company_name' => $metadata['company_name'] ?? $user->company_name,
            'locale' => $metadata['locale'] ?? $user->locale ?? 'fr-FR',
            'default_shipping_line1' => $metadata['default_shipping_line1'] ?? $user->default_shipping_line1,
            'default_shipping_city' => $metadata['default_shipping_city'] ?? $user->default_shipping_city,
            'default_shipping_region' => $metadata['default_shipping_region'] ?? $user->default_shipping_region,
            'default_shipping_postal_code' => $metadata['default_shipping_postal_code'] ?? $user->default_shipping_postal_code,
            'default_shipping_country' => $metadata['default_shipping_country'] ?? $user->default_shipping_country,
            'email_verified_at' => $confirmedAt,
        ]);
        $user->forceFill([
            'supabase_id' => $id,
            'is_admin' => SupabaseAuthClient::isAdminFromIdentity($identity),
        ])->save();

        $this->syncUserToSupabase($user);

        return $user->fresh();
    }

    public function syncUserToSupabase(User $user): void
    {
        if (! $user->supabase_id) {
            return;
        }

        $this->supabase->syncProfile((string) $user->supabase_id, [
            'email' => $user->email,
            'full_name' => $user->full_name,
            'phone' => $user->phone,
            'company_name' => $user->company_name,
            'locale' => $user->locale,
            'timezone' => $user->timezone,
            'default_shipping_line1' => $user->default_shipping_line1,
            'default_shipping_line2' => $user->default_shipping_line2,
            'default_shipping_city' => $user->default_shipping_city,
            'default_shipping_region' => $user->default_shipping_region,
            'default_shipping_postal_code' => $user->default_shipping_postal_code,
            'default_shipping_country' => $user->default_shipping_country,
            'default_billing_line1' => $user->default_billing_line1,
            'default_billing_line2' => $user->default_billing_line2,
            'default_billing_city' => $user->default_billing_city,
            'default_billing_region' => $user->default_billing_region,
            'default_billing_postal_code' => $user->default_billing_postal_code,
            'default_billing_country' => $user->default_billing_country,
            'email_verified_at' => $user->email_verified_at,
        ]);
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function metadata(array $data): array
    {
        return [
            'full_name' => $data['full_name'] ?? '',
            'phone' => $data['phone'] ?? null,
            'company_name' => $data['company_name'] ?? null,
            'locale' => $data['locale'] ?? 'fr-FR',
            'default_shipping_line1' => $data['default_shipping_line1'] ?? null,
            'default_shipping_city' => $data['default_shipping_city'] ?? null,
            'default_shipping_region' => $data['default_shipping_region'] ?? null,
            'default_shipping_postal_code' => $data['default_shipping_postal_code'] ?? null,
            'default_shipping_country' => $data['default_shipping_country'] ?? 'US',
        ];
    }
}
