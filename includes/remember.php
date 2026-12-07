<?php
/**
 * ANVNA Care — Signed "Remember Me" Cookie Helpers
 * Uses HMAC-SHA256 bound to the user's password hash so tokens cannot be forged
 * and are automatically invalidated when a user's password changes.
 */

function remember_secret(): string {
    $envSecret = getenv('APP_SECRET');
    if (is_string($envSecret) && $envSecret !== '') {
        return $envSecret;
    }
    return hash('sha256', __DIR__ . '|anvnacare-remember-me-v1');
}

function remember_cookie_options(int $expires): array {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);

    return [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function set_remember_cookie(array $user, int $ttlSeconds = 2592000): void {
    $expires = time() + $ttlSeconds;
    $payload = $user['id'] . '|' . $expires;
    $payloadB64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    $sig = hash_hmac('sha256', $payload . '|' . $user['password'], remember_secret());
    $token = $payloadB64 . '.' . $sig;

    setcookie('remember_user', $token, remember_cookie_options($expires));
}

function clear_remember_cookie(): void {
    setcookie('remember_user', '', remember_cookie_options(time() - 3600));
}

function verify_remember_cookie(PDO $pdo): ?array {
    $token = $_COOKIE['remember_user'] ?? '';
    if (!is_string($token) || !str_contains($token, '.')) {
        return null;
    }

    [$payloadB64, $sig] = explode('.', $token, 2);
    $padded = strtr($payloadB64, '-_', '+/') . str_repeat('=', (4 - strlen($payloadB64) % 4) % 4);
    $payload = base64_decode($padded, true);
    if ($payload === false || !str_contains($payload, '|')) {
        return null;
    }

    [$userIdStr, $expiresStr] = explode('|', $payload, 2);
    $userId = (int)$userIdStr;
    $expires = (int)$expiresStr;

    if ($userId <= 0 || $expires < time()) {
        return null;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if (!$user) {
        return null;
    }

    $expectedSig = hash_hmac('sha256', $payload . '|' . $user['password'], remember_secret());
    if (!hash_equals($expectedSig, $sig)) {
        return null;
    }

    return $user;
}
