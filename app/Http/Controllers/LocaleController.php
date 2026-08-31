<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $lang): RedirectResponse
    {
        $supported = config('app.supported_locales', ['fr', 'en']);
        if (! in_array($lang, $supported, true)) {
            $lang = 'fr';
        }

        $request->session()->put('app_lang', $lang);
        $request->session()->put('locale', $lang === 'fr' ? 'fr-FR' : 'en-US');
        app()->setLocale($lang);

        $next = $request->query('next');
        if (is_string($next) && str_starts_with($next, '/') && ! str_starts_with($next, '//')) {
            return redirect($next);
        }

        return redirect()->back();
    }
}
