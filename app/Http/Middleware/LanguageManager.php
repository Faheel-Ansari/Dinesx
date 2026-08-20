<?php

namespace App\Http\Middleware;

use App;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LanguageManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        // List of supported locales
        $supportedLocales = ['en', 'nl'];

        if (in_array($locale, $supportedLocales)) {
            // Set the app locale from the URL
            App::setLocale($locale);
            // Also store it in session for consistency
            session(['locale' => $locale]);
        } elseif (session()->has('locale')) {
            // If no locale in URL, fallback to session locale
            App::setLocale(session()->get('locale'));
        } else {
            // Fallback to default locale if nothing else is set
            $defaultLocale = config('app.locale'); // usually 'en'
            App::setLocale($defaultLocale);
            session(['locale' => $defaultLocale]);
        }

        return $next($request);
    }
}
