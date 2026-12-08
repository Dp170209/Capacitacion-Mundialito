<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Api-Key') !== config('app.api_key')) {
            return response()->json([
                'message' => 'Api key no valida',
            ], 401);
        }

        return $next($request);
    }
}


