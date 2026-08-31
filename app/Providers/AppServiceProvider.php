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
    }

    public function boot(): void
    {
        Password::defaults(fn () => Password::min(12)
            ->mixedCase()
            ->numbers()
            ->symbols());

        if (! $this->app->runningInConsole() && ! $this->app->runningUnitTests()) {
            $request = request();
            $base = rtrim($request->getBasePath(), '/');
            if (str_ends_with($base, '/public')) {
                $base = substr($base, 0, -7);
            }
            $root = rtrim($request->getSchemeAndHttpHost().$base, '/');
            if ($root !== '') {
                URL::forceRootUrl($root);
            }
        }

        View::composer(['layouts.app', 'home', 'layouts.admin', 'layouts.guest'], function ($view) {
            $view->with('currentUser', auth()->user());
            $view->with('currentLang', app()->getLocale());
        });
    }
}
