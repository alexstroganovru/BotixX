<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class BlockIp
{
    public $blacklistIps = [
        '62.138.179.199',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (in_array($request->getClientIp(), $this->blacklistIps, true)) {
            abort(403, 'You are restricted to access the site.');
        }

        return $next($request);
    }
}
