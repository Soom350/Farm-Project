<?php

namespace App\Http\Middleware;

use App\Services\SupabaseAuthClient;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('admin')->user();
        if (! $user) {
            return redirect()->route('admin.login');
        }

        $supabase = app(SupabaseAuthClient::class);
        $token = (string) $request->session()->get('admin_supabase_access_token', '');

        if (! $supabase->enabled() || $token === '' || ! $user->supabase_id) {
            $user->syncAdminFlag(false);

            abort(403, __('admin.access_denied'));
        }

        $identity = $supabase->userFromAccessToken($token);
        $remoteId = is_array($identity) ? (string) ($identity['id'] ?? '') : '';
        if (! is_array($identity) || $remoteId === '' || $remoteId !== (string) $user->supabase_id) {
            $request->session()->forget('admin_supabase_access_token');
            Auth::guard('admin')->logout();
            $request->session()->regenerate();

            return redirect()->route('admin.login');
        }

        $isAdmin = SupabaseAuthClient::isAdminFromIdentity($identity);
        $user->syncAdminFlag($isAdmin);

        if (! $isAdmin) {
            abort(403, __('admin.access_denied'));
        }

        Auth::shouldUse('admin');

        return $next($request);
    }
}
