<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class RequestLoggerMiddleware
{
    public function handle($request, Closure $next)
    {
        Log::info('Incoming Request', [
            'method' => $request->method(),
            'url'    => $request->fullUrl(),
            'ip'     => $request->ip(),
            'body'   => $request->all()
        ]);

        return $next($request);
    }
}