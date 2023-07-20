<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class BlockIp
{
    protected array $black_listed_ips = [];

    public function __construct()
    {
        $this->black_listed_ips = config('security.blacklisted_ips');
    }

    public function handle(Request $request, Closure $next)
    {
        if (empty($this->black_listed_ips)) {
            return $next($request);
        }

        in_array($request->getClientIp(), $this->black_listed_ips, true) &&
        abort(403, 'You are restricted to access the site.');

        return $next($request);
    }
}
