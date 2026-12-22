<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthMiddleware
{
    public function __construct(private readonly JwtService $jwt) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken() ?: $request->cookie('jwt_token');

        if (! $token) {
            return $this->unauthenticated($request);
        }

        $verified = $this->jwt->verifyToken($token);
        if (! $verified) {
            return $this->unauthenticated($request);
        }

        $user = $verified['session']->user;
        if (! $user || ! $user->is_active) {
            return $this->unauthenticated($request);
        }

        Auth::setUser($user);
        $request->attributes->set('jwt_session', $verified['session']);
        $request->attributes->set('jwt_payload', $verified['payload']);

        return $next($request);
    }

    private function unauthenticated(Request $request): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Unauthenticated or JWT expired.'], 401);
        }

        return redirect()->route('login')->withoutCookie('jwt_token');
    }
}
