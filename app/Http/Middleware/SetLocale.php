<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'id');

        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        app()->setLocale($locale);
        app('translator')->setFallback('id');

        return $next($request);
    }
}
