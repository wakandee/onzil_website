<?php
declare(strict_types=1);
// Export the NEW PHP templates only; no private configuration or sessions are published.
$root = dirname(__DIR__, 2);
$previewOrigin = $argv[1] ?? '';
if (!preg_match('~^https://[a-z0-9-]+\.onzil\.workers\.dev$~D', $previewOrigin)) {
    throw new RuntimeException('Supply the confirmed ONZIL workers.dev HTTPS origin.');
}
$config = require $root . '/app/bootstrap.php';
$config['deployment'] = ['environment' => 'staging', 'origin' => $previewOrigin, 'base_path' => ''];
$business = $config['business'];
$output = $root . '/storage/cloudflare/release-' . gmdate('Ymd-His');
if (!mkdir($output . '/assets/_pages', 0700, true)) { throw new RuntimeException('Cannot create release folder.'); }
$schemaJson = json_encode(business_schema($config), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
$settings = ['origin' => $previewOrigin, 'routes' => [], 'services' => [],
    'whatsapp' => contact_number($business['whatsapp']),
    'schemaHash' => base64_encode(hash('sha256', $schemaJson, true))];
$render = static function (string $path, array $page, string $serviceId = '', int $status = 200) use ($root, $config, $business, $schemaJson): string {
    $_GET = $serviceId === '' ? [] : ['service' => $serviceId];
    http_response_code($status);
    // No PHP session is created during export. The preview never accepts/stores enquiries.
    $enquiry = ['values' => \Onzil\EnquiryForm::initial($business['services'], $serviceId),
        'errors' => [], 'notice' => '', 'csrf' => '', 'submission' => ''];
    ob_start();
    require $root . '/app/partials/header.php';
    require $root . '/app/pages/' . $page[1] . '.php';
    require $root . '/app/partials/footer.php';
    $html = ob_get_clean();
    $html = preg_replace('~<input type="hidden" name="(?:csrf_token|submission_token)"[^>]*>\s*~', '', $html);
    if ($path === '/privacy') {
        $html = preg_replace('~A necessary session cookie.*?We do not use analytics cookies\.~s', 'This website does not store enquiry messages or set analytics or session cookies. Submitted details are processed only to validate the form and return any errors.', $html);
    }
    if (str_contains($html, '<?php') || str_contains($html, '/onzil/assets/')) { throw new RuntimeException('Invalid static output.'); }
    return $html;
};
foreach (routes($business) as $path => $page) {
    $asset = '/_pages/' . $page[1] . '.html';
    file_put_contents($output . '/assets' . $asset, $render($path, $page));
    $settings['routes'][$path] = $asset;
}
foreach ($business['services'] as $service) {
    if (!preg_match('/^[a-z0-9-]+$/D', $service['id'])) { throw new RuntimeException('Invalid service id.'); }
    $asset = '/_pages/contact-' . $service['id'] . '.html';
    file_put_contents($output . '/assets' . $asset, $render('/contact', routes($business)['/contact'], $service['id']));
    $settings['services'][$service['id']] = $asset;
}
file_put_contents($output . '/assets/_pages/not-found.html', $render('/not-found', ['Page not found', 'error', 'The requested page could not be found.'], '', 404));
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/public/assets', FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    if (!$file->isFile() || !in_array(strtolower($file->getExtension()), ['css', 'js', 'webp', 'png', 'jpg', 'jpeg', 'svg', 'ico'], true)) { continue; }
    $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root . '/public')));
    $target = $output . '/assets' . $relative;
    if (!is_dir(dirname($target))) { mkdir(dirname($target), 0700, true); }
    copy($file->getPathname(), $target);
}
copy(__DIR__ . '/worker.mjs', $output . '/worker.mjs');
file_put_contents($output . '/settings.mjs', 'export default ' . json_encode($settings, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . ';');
$workerName = explode('.', parse_url($previewOrigin, PHP_URL_HOST))[0];
file_put_contents($output . '/wrangler.json', json_encode([
    'name' => $workerName, 'main' => 'worker.mjs', 'compatibility_date' => '2026-10-25',
    'account_id' => '305687702e235e17c67e94091d4f8de5', 'workers_dev' => true,
    'preview_urls' => false, 'assets' => ['directory' => './assets', 'binding' => 'ASSETS', 'run_worker_first' => true, 'html_handling' => 'none', 'not_found_handling' => 'none'],
    'observability' => ['enabled' => false],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
file_put_contents($root . '/storage/cloudflare/current-release.txt', $output);
echo 'Built ' . count($settings['routes']) . ' pages and ' . count($settings['services']) . " service-prefilled forms.\nRelease: " . $output . "\n";
