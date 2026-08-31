<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('app.supported_locales', ['fr', 'en']);
        $locale = $request->session()->get('app_lang')
            ?: $request->cookie('app_lang')
            ?: config('app.locale', 'fr');

        if (! in_array($locale, $supported, true)) {
            $locale = 'fr';
        }

        app()->setLocale($locale);
        $request->session()->put('app_lang', $locale);
        $request->session()->put('locale', $locale === 'fr' ? 'fr-FR' : 'en-US');
        $request->session()->put('currency', $request->session()->get('currency', 'USD'));

        $response = $next($request);

        $response->headers->setCookie(cookie(
            'app_lang',
            $locale,
            60 * 24 * 365,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax'
        ));

        return $response;
    }
}
