<?php
declare(strict_types=1);

require_once __DIR__ . '/services/Environment.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/services/EnquiryForm.php';
require_once __DIR__ . '/services/Seo.php';
require_once __DIR__ . '/services/Analytics.php';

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
$mode = $env('APP_ENV', 'local');
if ($mode === 'production') {
    if ($base !== '') { throw new RuntimeException('ONZIL production must serve the approved domain root.'); }
    $origin = \Onzil\Seo::PRODUCTION_ORIGIN;
}
$trustedProxyIps = array_values(array_filter(array_map('trim', explode(',', $env('APP_TRUSTED_PROXY_IPS')))));
foreach ($trustedProxyIps as $proxyIp) {
    if (!filter_var($proxyIp, FILTER_VALIDATE_IP)) { throw new RuntimeException('Trusted proxy entries must be IP addresses.'); }
}
return [
    'deployment' => [
        'environment' => $mode,
        'origin' => $origin,
        'base_path' => $base,
        'trusted_proxy_ips' => $trustedProxyIps,
    ],
    'business' => require __DIR__ . '/config/business.php',
    'analytics' => [
        // Public measurement ID supplied and confirmed by the owner on 22 November 2026.
        'measurement_id' => $env('GA4_MEASUREMENT_ID', 'G-WG8M5PNJ7W'),
        'enabled' => $env('GA4_ENABLED', 'false') === 'true',
        'test_mode' => $env('GA4_TEST_MODE', 'false') === 'true',
    ],
    // Private settings; never serialize the complete application config.
    'mail' => [
        'use_local_mail' => $env('ONZIL_USE_LOCAL_MAIL', 'false') === 'true',
        'host' => $env('MAIL_HOST'),
        'port' => $env('MAIL_PORT', '587'),
        'encryption' => $env('MAIL_ENCRYPTION', 'tls'),
        'username' => $env('MAIL_USERNAME'),
        'password' => $env('MAIL_PASSWORD'),
        'from_address' => $env('MAIL_FROM_ADDRESS'),
        'from_name' => $env('MAIL_FROM_NAME', 'ONZIL LIMITED'),
    ],
];
