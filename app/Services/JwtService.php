<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JwtService
{
    public const DEFAULT_TTL_MINUTES = 10080; // 7 days persistent cookie session

    public function deviceFingerprint(Request $request): string
    {
        $clientFp = (string) ($request->header('X-Device-Fingerprint') ?? $request->input('device_fingerprint') ?? '');
        $raw = implode('|', [
            $request->ip() ?? '',
            (string) $request->userAgent(),
            (string) $request->header('Accept-Language', ''),
            $clientFp,
        ]);

        return hash('sha256', $raw);
    }

    public function issueToken(User $user, Request $request, int $ttlMinutes = self::DEFAULT_TTL_MINUTES): array
    {
        $now = now();
        $expiresAt = $now->copy()->addMinutes($ttlMinutes);
        $jti = (string) Str::uuid();

        $session = UserSession::create([
            'user_id' => $user->id,
            'jti' => $jti,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'device_fingerprint' => $this->deviceFingerprint($request),
            'expires_at' => $expiresAt,
            'last_used_at' => $now,
        ]);

        $payload = [
            'sub' => $user->id,
            'emp_id' => $user->emp_id,
            'role' => $user->role,
            'jti' => $jti,
            'iat' => $now->timestamp,
            'exp' => $expiresAt->timestamp,
        ];

        $token = $this->encode($payload);

        return [
            'token' => $token,
            'expires_at' => $expiresAt,
            'ttl_minutes' => $ttlMinutes,
            'session' => $session,
        ];
    }

    public function verifyToken(string $token): ?array
    {
        $payload = $this->decode($token);
        if (! $payload || empty($payload['jti']) || empty($payload['sub']) || empty($payload['exp'])) {
            return null;
        }

        if ($payload['exp'] < time()) {
            return null;
        }

        $session = UserSession::where('jti', $payload['jti'])->first();
        if (! $session || ! $session->isValid()) {
            return null;
        }

        $session->update(['last_used_at' => now()]);

        return [
            'payload' => $payload,
            'session' => $session,
        ];
    }

    public function revokeToken(string $token): void
    {
        $payload = $this->decode($token);
        if (! $payload || empty($payload['jti'])) {
            return;
        }

        UserSession::where('jti', $payload['jti'])
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }

    private function encode(array $payload): string
    {
        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $body = $this->base64UrlEncode(json_encode($payload));
        $sig = $this->base64UrlEncode(hash_hmac('sha256', "{$header}.{$body}", $this->secret(), true));

        return "{$header}.{$body}.{$sig}";
    }

    private function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $body, $sig] = $parts;
        $expectedSig = $this->base64UrlEncode(hash_hmac('sha256', "{$header}.{$body}", $this->secret(), true));

        if (! hash_equals($expectedSig, $sig)) {
            return null;
        }

        $decoded = json_decode($this->base64UrlDecode($body), true);
        return is_array($decoded) ? $decoded : null;
    }

    private function secret(): string
    {
        $key = (string) config('app.key');
        if (str_starts_with($key, 'base64:')) {
            return base64_decode(substr($key, 7)) ?: $key;
        }

        return $key;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $pad = strlen($data) % 4;
        if ($pad > 0) {
            $data .= str_repeat('=', 4 - $pad);
        }

        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }
}
