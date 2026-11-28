<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireUserRank
{
    public function handle(Request $request, Closure $next, int $minimumRank): Response
    {
        abort_unless($request->user() && $request->user()->user_rank >= $minimumRank, 403);

        return $next($request);
    }
}
