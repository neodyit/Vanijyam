<?php

namespace App\Http\Controllers;

use App\Models\LoginAttempt;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly JwtService $jwt) {}

    public function showLogin(Request $request)
    {
        $token = $request->cookie('jwt_token');
        if ($token && $this->jwt->verifyToken($token)) {
            return redirect()->route('dashboard');
        }

        $hasUsers = User::exists();
        return view('auth.login', compact('hasUsers'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($credentials['login']);
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'emp_id';
        $lookup = $field === 'emp_id' ? strtoupper($loginValue) : strtolower($loginValue);

        $user = User::where($field, $lookup)->first();
        $fingerprint = $this->jwt->deviceFingerprint($request);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            LoginAttempt::create([
                'user_id' => $user?->id,
                'identifier' => $lookup,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_fingerprint' => $fingerprint,
                'status' => 'failed',
                'failure_reason' => 'Invalid credentials',
                'attempted_at' => now(),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Invalid Employee ID/Email or password.'], 401);
            }

            return back()
                ->withErrors(['login' => 'Invalid Employee ID/Email or password.'])
                ->onlyInput('login');
        }

        if (! $user->is_active) {
            LoginAttempt::create([
                'user_id' => $user->id,
                'identifier' => $lookup,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_fingerprint' => $fingerprint,
                'status' => 'blocked',
                'failure_reason' => 'Account inactive',
                'attempted_at' => now(),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your account is inactive.'], 403);
            }

            return back()
                ->withErrors(['login' => 'Your account is inactive. Contact an administrator.'])
                ->onlyInput('login');
        }

        $ttl = $request->boolean('remember') ? 60 * 24 * 7 : JwtService::DEFAULT_TTL_MINUTES;
        $issued = $this->jwt->issueToken($user, $request, $ttl);

        LoginAttempt::create([
            'user_id' => $user->id,
            'identifier' => $lookup,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'device_fingerprint' => $fingerprint,
            'status' => 'success',
            'failure_reason' => null,
            'attempted_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'token' => $issued['token'],
                'token_type' => 'Bearer',
                'expires_at' => $issued['expires_at']->toIso8601String(),
                'user' => $user,
            ]);
        }

        $redirectTo = \App\Models\Company::exists() ? route('dashboard') : route('company.setup');

        return redirect()->intended($redirectTo)
            ->withCookie(cookie('jwt_token', $issued['token'], $ttl, '/', null, false, true, false, 'Lax'));
    }

    public function showSignup(Request $request)
    {
        $token = $request->cookie('jwt_token');
        if ($token && $this->jwt->verifyToken($token)) {
            return redirect()->route('dashboard');
        }

        return view('auth.signup');
    }

    public function signup(Request $request)
    {
        $data = $request->validate([
            'emp_id' => ['required', 'string', 'max:50', 'unique:users,emp_id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $isFirstUser = ! User::exists();

        $user = User::create([
            'emp_id' => strtoupper(trim($data['emp_id'])),
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
            'role' => $isFirstUser ? 'admin' : 'user',
            'company_ids' => $isFirstUser ? ['*'] : [],
            'unit_ids' => $isFirstUser ? ['*'] : [],
            'permissions' => $isFirstUser ? ['*'] : ['dashboard'],
            'can_modify_masters' => $isFirstUser,
            'is_active' => true,
        ]);

        $issued = $this->jwt->issueToken($user, $request);

        if ($request->expectsJson()) {
            return response()->json([
                'token' => $issued['token'],
                'token_type' => 'Bearer',
                'expires_at' => $issued['expires_at']->toIso8601String(),
                'user' => $user,
            ], 201);
        }

        $redirectTo = \App\Models\Company::exists() ? route('dashboard') : route('company.setup');

        return redirect($redirectTo)
            ->withCookie(cookie('jwt_token', $issued['token'], $issued['ttl_minutes'], '/', null, false, true, false, 'Lax'));
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken() ?: $request->cookie('jwt_token');
        if ($token) {
            $this->jwt->revokeToken($token);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logged out.']);
        }

        return redirect()->route('login')->withoutCookie('jwt_token');
    }

    public function sessions(Request $request)
    {
        $sessions = Auth::user()->sessions()->latest()->paginate(15);
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($sessions);
        }

        return view('security.sessions', compact('sessions'));
    }

    public function loginAttempts(Request $request)
    {
        $attempts = LoginAttempt::where('user_id', Auth::id())
            ->latest('attempted_at')
            ->paginate(15);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($attempts);
        }

        return view('security.login-attempts', compact('attempts'));
    }

    public function destroySession(\App\Models\UserSession $userSession)
    {
        if ($userSession->user_id !== Auth::id()) {
            abort(403);
        }
        $userSession->delete();

        return redirect()->route('sessions')->with('success', 'Session deleted.');
    }

    public function destroyLoginAttempt(LoginAttempt $loginAttempt)
    {
        if ($loginAttempt->user_id !== Auth::id()) {
            abort(403);
        }
        $loginAttempt->delete();

        return redirect()->route('login-attempts')->with('success', 'Login attempt deleted.');
    }

    public function clearSessions(Request $request)
    {
        $currentJti = $request->attributes->get('jwt_session')?->jti;
        $query = Auth::user()->sessions();
        if ($currentJti) {
            $query->where('jti', '!=', $currentJti);
        }
        $query->delete();

        return redirect()->route('sessions')->with('success', 'Other sessions cleared.');
    }

    public function clearLoginAttempts()
    {
        LoginAttempt::where('user_id', Auth::id())->delete();

        return redirect()->route('login-attempts')->with('success', 'All login attempts cleared.');
    }
}
