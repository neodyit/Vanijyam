<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ValidateApiSessionMiddleware
{
    public function __construct(private readonly JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('jwt_token') ?: $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Session cookie or Bearer token missing.',
            ], 401);
        }

        $verified = $this->jwt->verifyToken($token);
        if (! $verified) {
            return response()->json([
                'message' => 'Session expired or revoked. Please log in again.',
            ], 401);
        }

        $user = $verified['session']->user;
        if (! $user || ! $user->is_active) {
            return response()->json([
                'message' => 'User account is inactive.',
            ], 403);
        }

        Auth::setUser($user);
        $request->attributes->set('jwt_session', $verified['session']);
        $request->attributes->set('jwt_payload', $verified['payload']);

        return $next($request);
    }
}
