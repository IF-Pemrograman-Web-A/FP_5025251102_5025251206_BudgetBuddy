<?php
// JWT sederhana (HS256) tanpa library tambahan.
// Secret dibaca dari .env:  JWT_SECRET=...   (opsional: JWT_TTL=86400)

function jwt_secret(): string
{
    $secret = $_ENV['JWT_SECRET'] ?? '';
    if (strlen($secret) < 32) {
        throw new RuntimeException('JWT_SECRET di .env belum diatur atau kurang dari 32 karakter');
    }
    return $secret;
}

function jwt_ttl(): int
{
    return (int) ($_ENV['JWT_TTL'] ?? 86400); // default 24 jam
}

function b64url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function b64url_decode(string $data): string
{
    $pad = (4 - strlen($data) % 4) % 4;
    $out = base64_decode(strtr($data, '-_', '+/') . str_repeat('=', $pad), true);
    return $out === false ? '' : $out;
}

function jwt_encode(array $payload): string
{
    $header = b64url_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
    $body   = b64url_encode(json_encode($payload));
    $sig    = b64url_encode(hash_hmac('sha256', "$header.$body", jwt_secret(), true));

    return "$header.$body.$sig";
}

// Mengembalikan payload kalau token valid dan belum kedaluwarsa, selain itu null.
function jwt_decode(string $token): ?array
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }
    [$h, $p, $s] = $parts;

    $header = json_decode(b64url_decode($h), true);
    if (!is_array($header) || ($header['alg'] ?? '') !== 'HS256') {
        return null; // tolak alg lain (termasuk "none")
    }

    $expected = b64url_encode(hash_hmac('sha256', "$h.$p", jwt_secret(), true));
    if (!hash_equals($expected, $s)) {
        return null;
    }

    $payload = json_decode(b64url_decode($p), true);
    if (!is_array($payload) || !isset($payload['exp']) || $payload['exp'] < time()) {
        return null;
    }

    return $payload;
}

// Buat token untuk user. $version = users.token_version saat ini.
// Token otomatis tidak berlaku kalau token_version user dinaikkan (logout / ganti password).
function issue_token(int $userId, int $version): string
{
    $now = time();
    return jwt_encode([
        'sub' => $userId,
        'ver' => $version,
        'iat' => $now,
        'exp' => $now + jwt_ttl(),
    ]);
}