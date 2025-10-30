<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role == 1) {
            return $next($request);
        }

        // Ha a felhasználó nem admin, akkor irányítsuk át a főoldalra egy hibaüzenettel
        return redirect()->route('fooldal.index')->with('is_admin_error', 'Nincs jogosultságod az oldal megtekintéséhez!');
    }
}
