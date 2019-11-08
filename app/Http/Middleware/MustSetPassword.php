<?php

namespace App\Http\Middleware;

use Closure;

class MustSetPassword
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Don't do anything if they are on the create password route
        if ($request->routeIs('password.store') ||
            $request->routeIs('password.create') ||
            $request->routeIs('logout')
        ) {
            return $next($request);
        }

        // Check if they still have a provisional password
        if (optional($request->user())->provisional_password) {
            // Set the "url.intended" session key to redirect user after they have set their password.
            session()->put('url.intended', $request->fullUrl());

            return redirect()
                ->route('password.create')
                ->with('status', 'Por motivos de seguridad debes cambiar tu contraseña.');
        }

        return $next($request);
    }
}
