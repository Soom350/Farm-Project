<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\SupabaseAuthClient;
use Illuminate\Console\Command;

class PromoteAdminUser extends Command
{
    protected $signature = 'user:promote-admin {email : Email du compte Supabase} {--revoke : Retirer le droit admin}';

    protected $description = 'Attribue ou retire le rôle admin dans app_metadata Supabase (clé service_role uniquement).';

    public function handle(SupabaseAuthClient $supabase): int
    {
        if (! $supabase->hasServiceRole()) {
            $this->error('SUPABASE_SERVICE_ROLE_KEY est requis. Le droit admin ne peut pas être posé dans SQLite seul.');

            return self::FAILURE;
        }

        $email = strtolower(trim((string) $this->argument('email')));
        $admin = ! $this->option('revoke');
        $authUser = $supabase->findAuthUserByEmail($email);

        if ($authUser === null || empty($authUser['id'])) {
            $this->error('Aucun utilisateur Supabase avec cet email. Inscrivez-vous et confirmez l’email d’abord.');

            return self::FAILURE;
        }

        $supabase->setAdminRole((string) $authUser['id'], $admin);

        $local = User::query()
            ->where('email', $email)
            ->orWhere('supabase_id', $authUser['id'])
            ->first();
        $local?->syncAdminFlag($admin);

        $this->info($admin
            ? 'Rôle admin enregistré dans Supabase app_metadata.'
            : 'Rôle admin retiré de Supabase app_metadata.');
        $this->warn('L’utilisateur doit se reconnecter pour rafraîchir sa session.');

        return self::SUCCESS;
    }
}
