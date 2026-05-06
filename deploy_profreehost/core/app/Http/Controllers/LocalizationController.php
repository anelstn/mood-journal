<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;

class LocalizationController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $allowedLocales = ['en', 'ru', 'kz'];

        if (!in_array($locale, $allowedLocales, true)) {
            $locale = config('app.fallback_locale', 'en');
        }

        App::setLocale($locale);
        session()->put('locale', $locale);

        return back();
    }
}
