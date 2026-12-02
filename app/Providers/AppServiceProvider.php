<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! function_exists('t')) {
            require_once app_path('Support/helpers.php');
        }

        $this->app->singleton(CartService::class);
        $this->app->singleton(\App\Services\SupabaseAuthClient::class);
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\Route::bind('orderRef', function (string $value): string {
            if (str_starts_with($value, 'TF-')) {
                return $value; // Existing bookmarks and emails.
            }

            try {
                $decoded = \Illuminate\Support\Facades\Crypt::decryptString(strtr($value, '-_~', '+/='));
            } catch (\Illuminate\Contracts\Encryption\DecryptException) {
                abort(404);
            }
            abort_unless(str_starts_with($decoded, 'order:'), 404);

            return substr($decoded, 6);
        });

        Password::defaults(fn () => Password::min(12)
            ->max(72)
            ->mixedCase()
            ->numbers()
            ->symbols());

        $this->configureFrontendRootUrl();

        View::composer(['layouts.app', 'home', 'layouts.admin', 'layouts.guest'], function ($view) {
            $view->with('currentUser', auth()->user());
            $view->with('currentLang', app()->getLocale());
        });
    }

    private function configureFrontendRootUrl(): void
    {
        if ($this->app->runningInConsole() || $this->app->runningUnitTests()) {
            return;
        }

        // Do not force APP_URL as the web root: a path like /Farm-Project
        // (XAMPP) would make route('login') unusable on artisan serve / ngrok.
        // HTTPS is still forced behind a TLS-terminating proxy.
        $request = request();
        $forwarded = strtolower((string) $request->headers->get('X-Forwarded-Proto', ''));
        if ($request->isSecure() || $forwarded === 'https') {
            URL::forceScheme('https');
        }
    }

}
