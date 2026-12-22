<?php

namespace App\Http\Controllers;

use App\Models\LoginAttempt;
use App\Models\WebAuthnCredential;
use App\Services\JwtService;
use App\Services\WebAuthnService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebAuthnController extends Controller
{
    public function __construct(
        private readonly WebAuthnService $webAuthn,
        private readonly JwtService $jwt
    ) {}

    public function registerOptions(Request $request)
    {
        $user = Auth::user();
        $challenge = $this->webAuthn->base64UrlEncode(random_bytes(32));
        $rpId = parse_url((string) config('app.url'), PHP_URL_HOST) ?: $request->getHost();

        session([
            'webauthn_reg_challenge' => $challenge,
            'webauthn_reg_expires' => now()->addMinutes(2)->timestamp,
        ]);

        $exclude = WebAuthnCredential::where('user_id', $user->id)
            ->pluck('credential_id')
            ->map(fn ($id) => ['type' => 'public-key', 'id' => $id])
            ->values();

        return response()->json([
            'challenge' => $challenge,
            'rp' => ['name' => config('app.name', 'BizLedger ERP'), 'id' => $rpId],
            'user' => [
                'id' => $this->webAuthn->base64UrlEncode((string) $user->id),
                'name' => $user->email,
                'displayName' => $user->name,
            ],
            'pubKeyCredParams' => [
                ['type' => 'public-key', 'alg' => -7], // ES256 (P-256)
            ],
            'authenticatorSelection' => [
                'authenticatorAttachment' => 'platform',
                'userVerification' => 'required',
                'residentKey' => 'preferred',
            ],
            'timeout' => 60000,
            'excludeCredentials' => $exclude,
        ]);
    }

    public function registerVerify(Request $request)
    {
        $data = $request->validate([
            'clientDataJSON' => ['required', 'string'],
            'attestationObject' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $challenge = session('webauthn_reg_challenge');
        $expires = session('webauthn_reg_expires', 0);
        session()->forget(['webauthn_reg_challenge', 'webauthn_reg_expires']);

        if (! $challenge || time() > $expires) {
            return response()->json(['message' => 'Registration challenge expired. Try again.'], 422);
        }

        try {
            $this->webAuthn->verifyClientData(
                $data['clientDataJSON'],
                'webauthn.create',
                $challenge,
                rtrim((string) config('app.url'), '/') ?: $request->getSchemeAndHttpHost()
            );

            $attObjBytes = $this->webAuthn->base64UrlDecode($data['attestationObject']);
            $attObj = $this->webAuthn->decodeCbor($attObjBytes);
            $authData = $attObj['authData'] ?? '';

            $rpId = parse_url((string) config('app.url'), PHP_URL_HOST) ?: $request->getHost();
            $parsed = $this->webAuthn->parseAndVerifyAuthData($authData, $rpId);
            $extracted = $this->webAuthn->extractEs256PemFromAttestedData($parsed['rest']);

            WebAuthnCredential::updateOrCreate(
                ['credential_id' => $extracted['credential_id']],
                [
                    'user_id' => Auth::id(),
                    'public_key_pem' => $extracted['public_key_pem'],
                    'sign_count' => $parsed['sign_count'],
                    'device_name' => $data['device_name'] ?? 'Biometric Device',
                ]
            );

            return response()->json(['message' => 'Fingerprint / Biometric registered successfully.']);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function loginOptions(Request $request)
    {
        $challenge = $this->webAuthn->base64UrlEncode(random_bytes(32));

        session([
            'webauthn_login_challenge' => $challenge,
            'webauthn_login_expires' => now()->addMinutes(2)->timestamp,
        ]);

        return response()->json([
            'challenge' => $challenge,
            'rpId' => parse_url((string) config('app.url'), PHP_URL_HOST) ?: $request->getHost(),
            'userVerification' => 'required',
            'timeout' => 60000,
        ]);
    }

    public function loginVerify(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'string'],
            'clientDataJSON' => ['required', 'string'],
            'authenticatorData' => ['required', 'string'],
            'signature' => ['required', 'string'],
        ]);

        $challenge = session('webauthn_login_challenge');
        $expires = session('webauthn_login_expires', 0);
        session()->forget(['webauthn_login_challenge', 'webauthn_login_expires']);

        $fingerprint = $this->jwt->deviceFingerprint($request);

        if (! $challenge || time() > $expires) {
            return response()->json(['message' => 'Login challenge expired. Try again.'], 422);
        }

        $cred = WebAuthnCredential::with('user')->where('credential_id', $data['id'])->first();
        if (! $cred || ! $cred->user) {
            LoginAttempt::create([
                'user_id' => null,
                'identifier' => 'biometric:' . substr($data['id'], 0, 20),
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_fingerprint' => $fingerprint,
                'status' => 'failed',
                'failure_reason' => 'Unknown biometric credential',
                'attempted_at' => now(),
            ]);
            return response()->json(['message' => 'Unrecognized fingerprint credential.'], 401);
        }

        $user = $cred->user;
        if (! $user->is_active) {
            LoginAttempt::create([
                'user_id' => $user->id,
                'identifier' => $user->emp_id,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_fingerprint' => $fingerprint,
                'status' => 'blocked',
                'failure_reason' => 'Account inactive',
                'attempted_at' => now(),
            ]);
            return response()->json(['message' => 'Your account is inactive.'], 403);
        }

        try {
            $clientDataRaw = $this->webAuthn->verifyClientData(
                $data['clientDataJSON'],
                'webauthn.get',
                $challenge,
                rtrim((string) config('app.url'), '/') ?: $request->getSchemeAndHttpHost()
            );

            $authData = $this->webAuthn->base64UrlDecode($data['authenticatorData']);
            $rpId = parse_url((string) config('app.url'), PHP_URL_HOST) ?: $request->getHost();
            $parsed = $this->webAuthn->parseAndVerifyAuthData($authData, $rpId);
            $signature = $this->webAuthn->base64UrlDecode($data['signature']);

            if (! $this->webAuthn->verifySignature($cred->public_key_pem, $authData, $clientDataRaw, $signature)) {
                throw new \RuntimeException('Invalid biometric signature.');
            }

            // Clone detection: signCount must strictly increase if authenticator tracks it
            if ($parsed['sign_count'] > 0 && $parsed['sign_count'] <= $cred->sign_count) {
                throw new \RuntimeException('Authenticator clone detected (sign count mismatch).');
            }

            $cred->update([
                'sign_count' => $parsed['sign_count'],
                'last_used_at' => now(),
            ]);

            $issued = $this->jwt->issueToken($user, $request, JwtService::DEFAULT_TTL_MINUTES);

            LoginAttempt::create([
                'user_id' => $user->id,
                'identifier' => $user->emp_id,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_fingerprint' => $fingerprint,
                'status' => 'success',
                'failure_reason' => null,
                'attempted_at' => now(),
            ]);

            $redirectTo = \App\Models\Company::exists() ? route('dashboard') : route('company.setup');

            return response()->json(['redirect' => $redirectTo])
                ->withCookie(cookie('jwt_token', $issued['token'], $issued['ttl_minutes'], '/', null, false, true, false, 'Lax'));
        } catch (\Throwable $e) {
            LoginAttempt::create([
                'user_id' => $user->id,
                'identifier' => $user->emp_id,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_fingerprint' => $fingerprint,
                'status' => 'failed',
                'failure_reason' => $e->getMessage(),
                'attempted_at' => now(),
            ]);
            return response()->json(['message' => $e->getMessage()], 401);
        }
    }
}
