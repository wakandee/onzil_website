<?php
declare(strict_types=1);

require_once __DIR__ . '/services/Environment.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/services/EnquiryForm.php';

$environment = \Onzil\Environment::load(dirname(__DIR__) . '/.env');
$env = static function (string $key, string $default = '') use ($environment): string {
    $system = getenv($key);
    return $system !== false ? $system : ($environment[$key] ?? $default);
};
$origin = rtrim($env('APP_URL', 'http://localhost'), '/');
$parts = parse_url($origin);
if (!$parts || !in_array($parts['scheme'] ?? '', ['http', 'https'], true)
    || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
    || isset($parts['query']) || isset($parts['fragment'])
    || !in_array($parts['path'] ?? '', ['', '/'], true)) {
    throw new RuntimeException('APP_URL must be an HTTP(S) origin without a path.');
}
$base = rtrim($env('APP_BASE_PATH'), '/');
if ($base !== '' && !preg_match('~^/[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*$~', $base)) {
    throw new RuntimeException('APP_BASE_PATH must be empty or a clean absolute path.');
}
return [
    'deployment' => [
        'environment' => $env('APP_ENV', 'local'),
        'origin' => $origin,
        'base_path' => $base,
    ],
    'business' => require __DIR__ . '/config/business.php',
    // Private settings; never serialize the complete application config.
    'mail' => [
        'host' => $env('MAIL_HOST'),
        'port' => $env('MAIL_PORT', '587'),
        'encryption' => $env('MAIL_ENCRYPTION', 'tls'),
        'username' => $env('MAIL_USERNAME'),
        'password' => $env('MAIL_PASSWORD'),
        'from_address' => $env('MAIL_FROM_ADDRESS'),
        'from_name' => $env('MAIL_FROM_NAME', 'ONZIL LIMITED'),
    ],
];
