<?php

namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        if ($request->getMethod() === "OPTIONS") {
            return response('', 200)
                ->withHeaders([
                    'Access-Control-Allow-Origin'=>'*',
                    'Access-Control-Allow-Methods'=>'GET, POST, PUT, DELETE, OPTIONS',
                    'Access-Control-Allow-Headers'=>'Content-Type, Authorization',
                ]);
        }

        if ($request->is('api/books/export/csv')) {
            return $next($request);
        }

        $response = $next($request);

        if (method_exists($response,'header')) {
            $response->header('Access-Control-Allow-Origin','*')
                     ->header('Access-Control-Allow-Methods','GET, POST, PUT, DELETE, OPTIONS')
                     ->header('Access-Control-Allow-Headers','Content-Type, Authorization');
        }

        return $response;
    }
}
