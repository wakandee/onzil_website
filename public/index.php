<?php
declare(strict_types=1);

ini_set('display_errors', '0');
try {
    $config = require dirname(__DIR__) . '/app/bootstrap.php';
    $business = $config['business'];
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    $schemaJson = json_encode(business_schema($config), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $schemaHash = base64_encode(hash('sha256', $schemaJson, true));
    header("Content-Security-Policy: default-src 'self'; img-src 'self'; style-src 'self'; script-src 'self' 'sha256-{$schemaHash}'; base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'");
    if ($config['deployment']['environment'] !== 'production') {
        header('X-Robots-Tag: noindex, nofollow');
    }
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($requestPath) ? rawurldecode($requestPath) : '';
    $base = $config['deployment']['base_path'];
    $inBase = $base === '' || $path === $base || str_starts_with($path, $base . '/');
    $path = $inBase ? substr($path, strlen($base)) : '/__not_found__';
    $path = '/' . ltrim($path, '/');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD'], true) && !($method === 'POST' && $path === '/contact')) {
        http_response_code(405);
        header('Allow: ' . ($path === '/contact' ? 'GET, HEAD, POST' : 'GET, HEAD'));
        $page = ['Request not supported', 'error', 'This request could not be completed.'];
    } else {
        $routeMap = routes($business);
        if ($path === '/robots.txt') {
            header('Content-Type: text/plain; charset=UTF-8');
            echo $config['deployment']['environment'] === 'production'
                ? "User-agent: *\nAllow: /\nSitemap: " . absolute_url($config, '/sitemap.xml') . "\n"
                : "User-agent: *\nDisallow: /\n";
            exit;
        }
        if ($path === '/sitemap.xml') {
            header('Content-Type: application/xml; charset=UTF-8');
            echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach ($routeMap as $route => $_) {
                echo '<url><loc>' . e(absolute_url($config, $route)) . '</loc></url>';
            }
            echo '</urlset>';
            exit;
        }
        if ($path !== '/' && str_ends_with($path, '/') && isset($routeMap[rtrim($path, '/')])) {
            header('Location: ' . site_url($config, rtrim($path, '/')), true, 308);
            exit;
        }
        $page = $routeMap[$path] ?? ['Page not found', 'error', 'The page you requested could not be found.'];
        if (!isset($routeMap[$path])) {
            http_response_code(404);
        }
    }
    if ($path === '/contact' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        header('Cache-Control: no-store');
        $serviceId = is_string($_GET['service'] ?? null) ? $_GET['service'] : '';
        $enquiry = \Onzil\EnquiryForm::prepare($config, $method, $_POST, $serviceId);
        http_response_code($enquiry['status']);
        if ($method === 'POST' && str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'ok' => false, 'notice' => $enquiry['notice'], 'errors' => $enquiry['errors'],
                'csrf' => $enquiry['csrf'], 'submission' => $enquiry['submission'],
            ], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
    }
    if (http_response_code() >= 400) { header('X-Robots-Tag: noindex, nofollow'); }
    require dirname(__DIR__) . '/app/partials/header.php';
    require dirname(__DIR__) . '/app/pages/' . $page[1] . '.php';
    require dirname(__DIR__) . '/app/partials/footer.php';
} catch (Throwable $exception) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    // Do not log enquiry contents or environment values.
    error_log('ONZIL: application configuration or rendering failure.');
    echo 'We could not load this page. Please try again.';
}
