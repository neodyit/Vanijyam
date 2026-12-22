<?php

namespace App\Services;

use RuntimeException;

class WebAuthnService
{
    public function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public function base64UrlDecode(string $data): string
    {
        $pad = strlen($data) % 4;
        if ($pad > 0) {
            $data .= str_repeat('=', 4 - $pad);
        }

        $decoded = base64_decode(strtr($data, '-_', '+/'), true);
        if ($decoded === false) {
            throw new RuntimeException('Invalid base64url encoding.');
        }

        return $decoded;
    }

    public function verifyClientData(string $clientDataB64, string $expectedType, string $expectedChallengeB64, string $expectedOrigin): string
    {
        $raw = $this->base64UrlDecode($clientDataB64);
        $json = json_decode($raw, true);

        if (! is_array($json)) {
            throw new RuntimeException('Invalid clientDataJSON.');
        }
        if (($json['type'] ?? '') !== $expectedType) {
            throw new RuntimeException('Invalid WebAuthn ceremony type.');
        }
        if (! hash_equals($expectedChallengeB64, (string) ($json['challenge'] ?? ''))) {
            throw new RuntimeException('Challenge mismatch.');
        }
        if (($json['origin'] ?? '') !== $expectedOrigin) {
            throw new RuntimeException('Origin mismatch.');
        }

        return $raw;
    }

    /**
     * Parses authenticatorData and verifies RP ID hash, User Present (UP), and User Verified (UV).
     */
    public function parseAndVerifyAuthData(string $authData, string $rpId): array
    {
        if (strlen($authData) < 37) {
            throw new RuntimeException('Invalid authenticatorData length.');
        }

        $rpIdHash = substr($authData, 0, 32);
        if (! hash_equals(hash('sha256', $rpId, true), $rpIdHash)) {
            throw new RuntimeException('RP ID hash mismatch.');
        }

        $flags = ord($authData[32]);
        $userPresent = ($flags & 0x01) !== 0;
        $userVerified = ($flags & 0x04) !== 0;

        if (! $userPresent || ! $userVerified) {
            throw new RuntimeException('Biometric/user verification required.');
        }

        $signCount = unpack('N', substr($authData, 33, 4))[1];

        return [
            'flags' => $flags,
            'sign_count' => $signCount,
            'rest' => substr($authData, 37),
        ];
    }

    /**
     * Extracts ES256 (P-256) public key from attestedCredentialData inside authData.
     */
    public function extractEs256PemFromAttestedData(string $rest): array
    {
        if (strlen($rest) < 18) {
            throw new RuntimeException('Missing attestedCredentialData.');
        }

        $credIdLen = unpack('n', substr($rest, 16, 2))[1];
        $offset = 18 + $credIdLen;
        if (strlen($rest) < $offset) {
            throw new RuntimeException('Truncated credentialId.');
        }

        $credId = substr($rest, 18, $credIdLen);
        $coseKeyBytes = substr($rest, $offset);
        $cose = $this->decodeCbor($coseKeyBytes);

        if (! is_array($cose) || ($cose[1] ?? null) !== 2 || ($cose[3] ?? null) !== -7 || ($cose[-1] ?? null) !== 1) {
            throw new RuntimeException('Only ES256 (P-256) biometric keys are supported.');
        }

        $x = $cose[-2] ?? '';
        $y = $cose[-3] ?? '';
        if (strlen($x) !== 32 || strlen($y) !== 32) {
            throw new RuntimeException('Invalid P-256 public key coordinates.');
        }

        // Uncompressed EC point: 0x04 || X || Y, wrapped in X.509 SubjectPublicKeyInfo ASN.1 for prime256v1
        $derPrefix = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200');
        $der = $derPrefix . "\x04" . $x . $y;
        $pem = "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END PUBLIC KEY-----\n";

        return [
            'credential_id' => $this->base64UrlEncode($credId),
            'public_key_pem' => $pem,
        ];
    }

    public function verifySignature(string $publicKeyPem, string $authData, string $clientDataRaw, string $signature): bool
    {
        $signedPayload = $authData . hash('sha256', $clientDataRaw, true);
        return openssl_verify($signedPayload, $signature, $publicKeyPem, OPENSSL_ALGO_SHA256) === 1;
    }

    /**
     * Minimal CBOR decoder for WebAuthn attestationObject & COSE_Key.
     */
    public function decodeCbor(string $bytes, int &$offset = 0): mixed
    {
        if ($offset >= strlen($bytes)) {
            throw new RuntimeException('Unexpected end of CBOR.');
        }

        $initial = ord($bytes[$offset++]);
        $major = $initial >> 5;
        $info = $initial & 0x1F;
        $val = $this->readCborLength($bytes, $offset, $info);

        return match ($major) {
            0 => $val,
            1 => -1 - $val,
            2 => $this->readBytes($bytes, $offset, $val),
            3 => $this->readBytes($bytes, $offset, $val),
            4 => $this->readCborArray($bytes, $offset, $val),
            5 => $this->readCborMap($bytes, $offset, $val),
            7 => match ($info) {
                20 => false,
                21 => true,
                22 => null,
                default => null,
            },
            default => throw new RuntimeException('Unsupported CBOR type.'),
        };
    }

    private function readCborLength(string $bytes, int &$offset, int $info): int
    {
        if ($info < 24) {
            return $info;
        }
        if ($info === 24) {
            return ord($bytes[$offset++]);
        }
        if ($info === 25) {
            $v = unpack('n', substr($bytes, $offset, 2))[1];
            $offset += 2;
            return $v;
        }
        if ($info === 26) {
            $v = unpack('N', substr($bytes, $offset, 4))[1];
            $offset += 4;
            return $v;
        }
        throw new RuntimeException('Unsupported CBOR length.');
    }

    private function readBytes(string $bytes, int &$offset, int $len): string
    {
        $out = substr($bytes, $offset, $len);
        $offset += $len;
        return $out;
    }

    private function readCborArray(string $bytes, int &$offset, int $count): array
    {
        $arr = [];
        for ($i = 0; $i < $count; $i++) {
            $arr[] = $this->decodeCbor($bytes, $offset);
        }
        return $arr;
    }

    private function readCborMap(string $bytes, int &$offset, int $count): array
    {
        $map = [];
        for ($i = 0; $i < $count; $i++) {
            $k = $this->decodeCbor($bytes, $offset);
            $v = $this->decodeCbor($bytes, $offset);
            $map[$k] = $v;
        }
        return $map;
    }
}
