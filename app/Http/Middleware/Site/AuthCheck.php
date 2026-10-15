<?php

namespace App\Http\Middleware\Site;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (thisAuth()->check()) {
            return $next($request);
        }

        if (checkUrl() != 'admin' && request()->isMethod('GET') && !request()->ajax()) {
            session()->put('url.intended', request()->fullUrl());

            return response()->view('page.login-guide', [
                'main_menu' => 'M7',
                'sub_menu' => 'S7',
            ]);
        }

        return authRedirect();
    }
}
