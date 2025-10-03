<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySignature
{
    public function handle(Request $request, Closure $next): Response
    {
  

        $secretKey = config('app.secret_key');

        $providedKey = $request->header('X-Secret-Key');

        if (!$providedKey || $providedKey !== $secretKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Invalid secret key.'
            ], 403);
        }

        return $next($request);
    }
}
