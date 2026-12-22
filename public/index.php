<?php
declare(strict_types=1);

ini_set('display_errors', '0');
try {
    $config = require dirname(__DIR__) . '/app/bootstrap.php';
    $business = $config['business'];
    $analytics = ['enabled' => false];
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Content-Security-Policy: ' . \Onzil\Seo::csp());
    header('Cache-Control: no-store');
    if ($config['deployment']['environment'] !== 'production') {
        header('X-Robots-Tag: noindex, nofollow');
    }
    $routing = \Onzil\Seo::request($config, $_SERVER);
    $path = $routing['path'];
    if ($routing['redirect'] !== null) {
        header('Location: ' . $routing['redirect'], true, 308);
        exit;
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($routing['bad_request']) {
        http_response_code(400);
        $page = ['Invalid request', 'error', 'The request could not be completed.'];
    } elseif (!in_array($method, ['GET', 'HEAD'], true) && !($method === 'POST' && $path === '/contact')) {
        http_response_code(405);
        header('Allow: ' . ($path === '/contact' ? 'GET, HEAD, POST' : 'GET, HEAD'));
        $page = ['Request not supported', 'error', 'This request could not be completed.'];
    } else {
        $routeMap = routes($business);
        if ($path === '/robots.txt') {
            header('Content-Type: text/plain; charset=UTF-8');
            if ($config['deployment']['environment'] === 'production') { header('Cache-Control: public, max-age=3600'); }
            echo $config['deployment']['environment'] === 'production'
                ? "User-agent: *\nAllow: /\nSitemap: " . absolute_url($config, '/sitemap.xml') . "\n"
                : "User-agent: *\nDisallow: /\n";
            exit;
        }
        if ($path === '/sitemap.xml') {
            header('Content-Type: application/xml; charset=UTF-8');
            if ($config['deployment']['environment'] === 'production') { header('Cache-Control: public, max-age=3600'); }
            echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">';
            foreach ($routeMap as $route => $entry) {
                echo '<url><loc>' . e(absolute_url($config, $route)) . '</loc>';
                if ($entry[1] === 'watch') {
                    $asset = absolute_url($config, '/assets/videos/' . $entry[3]);
                    echo '<video:video><video:thumbnail_loc>' . e($asset . '.webp') . '</video:thumbnail_loc>',
                        '<video:title>', e($entry[0]), '</video:title>',
                        '<video:description>', e($entry[2]), '</video:description>',
                        '<video:content_loc>', e($asset . '.mp4'), '</video:content_loc>';
                    $published = \Onzil\Seo::videoPublishedAt($business, $entry[3]);
                    if ($published !== null) {
                        echo '<video:publication_date>', e($published), '</video:publication_date>';
                    }
                    echo '</video:video>';
                }
                echo '</url>';
            }
            echo '</urlset>';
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
        $truckId = is_string($_GET['truck'] ?? null) ? $_GET['truck'] : '';
        $enquiry = \Onzil\EnquiryForm::prepare($config, $method, $_POST, $serviceId, $truckId);
        http_response_code($enquiry['status']);
        if ($method === 'POST' && str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'ok' => $enquiry['ok'] ?? false, 'notice' => $enquiry['notice'], 'errors' => $enquiry['errors'],
                'csrf' => $enquiry['csrf'], 'submission' => $enquiry['submission'],
            ], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
    }
    if (http_response_code() >= 400) { header('X-Robots-Tag: noindex, nofollow'); }
    $schemaJson = http_response_code() < 400 ? \Onzil\Seo::json($config, $path, $page) : '';
    $analytics = \Onzil\Analytics::settings($config, $path, $page, $method, http_response_code() ?: 200, $_GET);
    header('Content-Security-Policy: ' . \Onzil\Seo::csp($schemaJson, $analytics['enabled']));
    if (http_response_code() < 400 && $path !== '/contact' && $config['deployment']['environment'] === 'production') {
        header('Cache-Control: no-cache');
    }
    // Compress public HTML on XAMPP when Apache compression is unavailable.
    if ($method === 'GET' && $path !== '/contact' && http_response_code() === 200
        && function_exists('apache_get_modules') && !in_array('mod_deflate', apache_get_modules(), true)
        && function_exists('ob_gzhandler') && !ini_get('zlib.output_compression')) {
        header('Vary: Accept-Encoding', false);
        if (preg_match('/(?:^|,)\s*gzip\s*(?:,|$)/i', $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '')) {
            ob_start('ob_gzhandler');
        }
    }
    require dirname(__DIR__) . '/app/partials/header.php';
    require dirname(__DIR__) . '/app/pages/' . $page[1] . '.php';
    require dirname(__DIR__) . '/app/partials/footer.php';
} catch (Throwable $exception) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    header('Content-Security-Policy: ' . \Onzil\Seo::csp());
    // Do not log enquiry contents or environment values.
    error_log('ONZIL: application configuration or rendering failure.');
    echo 'We could not load this page. Please try again.';
}
