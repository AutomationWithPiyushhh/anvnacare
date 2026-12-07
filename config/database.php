<?php
// ANVNA Care Database Configuration
// Loads environment variables from .env (if present) or server environment.

(function (): void {
    $envFile = __DIR__ . '/../.env';
    if (!is_file($envFile) || !is_readable($envFile)) {
        return;
    }
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $trimmed, 2);
        $name = trim($name);
        $value = trim($value);
        if (strlen($value) >= 2 && (
            ($value[0] === '"' && $value[-1] === '"') ||
            ($value[0] === "'" && $value[-1] === "'")
        )) {
            $value = substr($value, 1, -1);
        }
        if ($name !== '' && getenv($name) === false) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
})();

$env = static function (string $key, string $default = ''): string {
    $val = getenv($key);
    return ($val !== false) ? $val : ($_ENV[$key] ?? $default);
};

$host    = $env('DB_HOST', '127.0.0.1');
$port    = $env('DB_PORT', '3306');
$db      = $env('DB_NAME', 'anvnacare_db');
$user    = $env('DB_USER', 'root');
$pass    = $env('DB_PASS', '');
$charset = 'utf8mb4';
$debug   = filter_var($env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN);

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    $publicMessage = $debug
        ? 'Database connection failed: ' . $e->getMessage()
        : 'Database connection failed. Please try again later.';

    if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $publicMessage]);
        exit;
    }
    http_response_code(500);
    die($publicMessage);
}
