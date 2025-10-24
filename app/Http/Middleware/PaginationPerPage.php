<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PaginationPerPage
{
    public function handle(Request $request, Closure $next)
    {
        $allowed = config('pagination.allowed');      // [25, 50, 100]
        $default = (int)config('pagination.default'); // 25

        if (empty($allowed) || !in_array($default, $allowed, true)) {
            abort(500, 'pagination config invalid: default must be in allowed and allowed must be non-empty.');
        }

        // Kért érték (ha nincs, default)
        $asked = (int)$request->query('per_page', $default);

        // Ha nem engedélyezett, legyen a default
        $perPage = in_array($asked, $allowed, true) ? $asked : $default;

        // Controller-nek átadjuk az attribútumok között
        $request->attributes->set('per_page', $perPage);

        return $next($request);
    }
}
