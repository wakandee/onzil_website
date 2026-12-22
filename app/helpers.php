<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function site_url(array $config, string $path = '/'): string
{
    return $config['deployment']['base_path'] . '/' . ltrim($path, '/');
}
function absolute_url(array $config, string $path = '/'): string
{
    return $config['deployment']['origin'] . site_url($config, $path);
}
function contact_number(string $value): ?string
{
    $value = preg_replace('/[\x{0009}-\x{000D}\x{0020}\x{00A0}\x{1680}\x{2000}-\x{200A}\x{2028}\x{2029}\x{202F}\x{205F}\x{3000}\x{FEFF}()-]+/u', '', $value) ?? '';
    if (preg_match('/^0([17][0-9]{8})$/', $value, $match)) {
        return '+254' . $match[1];
    }
    return preg_match('/^\+254[17][0-9]{8}$/', $value) ? $value : null;
}
function display_phone(string $value): string
{
    $number = contact_number($value);
    return $number ? '0' . substr($number, 4, 3) . ' ' . substr($number, 7) : '';
}
function whatsapp_url(array $business, string $message = 'Hello ONZIL, I would like a quote.'): ?string
{
    $number = contact_number($business['whatsapp']);
    return $number ? 'https://wa.me/' . substr($number, 1) . '?text=' . rawurlencode($message) : null;
}
function verified_photos(array $business): array
{
    return array_values(array_filter($business['photos'], static fn(array $photo): bool =>
        ($photo['verified'] ?? false) === true && !empty($photo['src'])
        && !empty($photo['alt']) && !empty($photo['caption']) && local_image($photo['src']) !== null));
}
function action_videos(array $business): array
{
    return array_filter($business['videos'] ?? [], static function ($slug) {
        $base = dirname(__DIR__) . '/public/assets/videos/' . $slug;
        return preg_match('/^[a-z0-9-]+$/D', $slug) && is_file($base . '.mp4') && is_file($base . '.webp');
    }, ARRAY_FILTER_USE_KEY);
}
function gallery_videos(array $business): array
{
    return action_videos($business) + action_videos(['videos' => $business['supporting_clips'] ?? []]);
}
function routes(array $business): array
{
    $routes = [
        '/' => ['Building Materials & Tipper Hire in Kisii', 'home', 'Get sand, ballast, murram, stones or bricks delivered in the Kisii area. Already have a supplier? Request a tipper hire quote for transport only.'],
        '/materials-and-services' => ['Building Materials & Site Services in Kisii', 'services', 'Find sand, ballast, murram, bricks and building stones in the Kisii area. Send ONZIL LIMITED your materials list and location for a delivery quote.'],
        '/transport-and-equipment' => ['Construction Transport & Equipment in Kisii', 'transport', 'Need a tipper, loader or concrete mixer in the Kisii area? Share your site location and the work you need done to check availability and get a quote.'],
        '/tipper-truck-hire' => ['Isuzu Tipper Truck Hire in Kisii', 'truck-hire', 'Need a tipper in the Kisii area? Get an Isuzu FVZ or FVR90 hire quote by WhatsApp. Share the load, pickup point, destination and preferred date.'],
        '/about-us' => ['About Our Construction Supply Team in Kisii', 'about', 'ONZIL LIMITED supplies construction materials and provides transport and site services for homeowners, fundis and commercial projects in the Kisii area.'],
        '/faqs' => ['Materials Delivery & Truck Hire FAQs', 'faqs', 'Planning a delivery in the Kisii area? Find out what to include in a quote request, how to explain site access and when to ask about tipper hire.'],
        '/delivery-and-site-preparation' => ['Delivery & Site Preparation Guide', 'planning-guide', 'Prepare for a building materials delivery in the Kisii area. Check truck access, unloading space and quantities before requesting your quote.'],
        '/contact' => ['Building Materials & Tipper Quotes in Kisii', 'contact', 'Contact ONZIL LIMITED for building materials, tipper hire and site services in the Kisii area.' . (($phone = display_phone($business['phone'])) ? ' Call ' . $phone . ' or enquire on WhatsApp.' : ' Discuss your site requirements.')],
        '/privacy' => ['Privacy Notice', 'privacy', 'How ONZIL handles the details you share when discussing your enquiry.'],
    ];
    if (verified_photos($business) || gallery_videos($business)) {
        $routes['/gallery'] = ['Loading & Delivery Videos in Kisii', 'gallery', 'Watch ONZIL trucks being loaded and delivering ballast and red soil. Choose a clip to request a quote for loading or transport in the Kisii area.'];
    }
    foreach (gallery_videos($business) as $slug => [$caption]) {
        if (isset($business['video_pages'][$slug])) {
            [$title, $summary] = $business['video_pages'][$slug];
            $routes['/gallery/' . $slug] = [$title, 'watch', $summary, $slug];
        }
    }
    foreach ($business['service_pages'] ?? [] as $serviceId => $detail) {
        if (!isset($detail['title'], $detail['description'])) { continue; }
        $routes[$detail['path']] = [$detail['title'], 'service-detail', $detail['description'], $serviceId];
    }
    foreach ($business['buying_guides'] ?? [] as $slug => $guide) {
        $routes['/guides/' . $slug] = [$guide['title'], 'buying-guide', $guide['description'], $slug];
    }
    return $routes;
}

/** Detailed service/resource pages are linked from relevant content and the footer. */
function navigation_routes(array $business): array
{
    return array_filter(routes($business), static fn(array $page): bool => !in_array($page[1], ['service-detail', 'planning-guide', 'buying-guide', 'watch'], true));
}

function service_page_path(array $business, string $serviceId): ?string
{
    return $business['service_pages'][$serviceId]['path'] ?? null;
}

function service_id_for_path(array $business, string $path): ?string
{
    foreach ($business['service_pages'] ?? [] as $serviceId => $detail) {
        if ($detail['path'] === $path) { return $serviceId; }
    }
    return null;
}

/** Resolve approved enquiry subjects only; truck models remain separate from the nine services. */
function enquiry_service(array $business, string $serviceId = '', string $truckId = ''): ?array
{
    foreach ($business['services'] as $service) {
        if ($service['id'] !== $serviceId) { continue; }
        if ($serviceId === 'transport-tippers') {
            foreach ($business['trucks'] ?? [] as $truck) {
                if ($truck['id'] === $truckId) {
                    $service['name'] = $truck['name'] . ' hire';
                    break;
                }
            }
        }
        return $service;
    }
    return null;
}

function clean_text_list(array $values): array
{
    return array_values(array_filter($values, static fn($value): bool => is_string($value) && trim($value) !== ''));
}
function safe_external_url(string $value): ?string
{
    $url = parse_url($value);
    return filter_var($value, FILTER_VALIDATE_URL) && $url
        && in_array($url['scheme'] ?? '', ['https', 'http'], true)
        && !isset($url['user']) && !isset($url['pass']) ? $value : null;
}
function local_image(string $src): ?array
{
    if (!preg_match('~^/assets/images/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*\.(?:webp|png|jpe?g)$~i', $src)) {
        return null;
    }
    $path = dirname(__DIR__) . '/public' . $src;
    if (!is_file($path)) { return null; }
    // Reuse dimensions across templates for this request.
    static $sizes = [];
    $size = $sizes[$path] ??= @getimagesize($path);
    return $size && in_array($size[2], [IMAGETYPE_WEBP, IMAGETYPE_PNG, IMAGETYPE_JPEG], true)
        ? ['width' => $size[0], 'height' => $size[1]] : null;
}


function asset_url(array $config, string $path): string
{
    $file = dirname(__DIR__) . '/public' . $path;
    return site_url($config, $path) . (is_file($file) ? '?v=' . substr(hash_file('sha256', $file), 0, 12) : '');
}

function responsive_image_srcset(array $config, string $src): string
{
    $candidates = [];
    $variants = [];
    foreach ([400, 640] as $width) { $variants[] = preg_replace('/\.(?:webp|png|jpe?g)$/i', '-' . $width . '.webp', $src); }
    foreach (array_unique([...$variants, $src]) as $candidate) {
        if ($size = local_image($candidate)) { $candidates[$size['width']] = site_url($config, $candidate) . ' ' . $size['width'] . 'w'; }
    }
    ksort($candidates);
    return implode(', ', $candidates);
}

function navigation_icon(string $route): string
{
    $shape = match ($route) {
        '/' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        '/materials-and-services' => '<path d="M3 4h18v16H3zM3 12h18M12 4v8M8 12v8M16 12v8"/>',
        '/transport-and-equipment', '/tipper-truck-hire' => '<path d="M2 5h12v12H2zM14 10h4l4 4v3h-8"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
        '/about-us' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7v1"/>',
        '/faqs' => '<path d="M9 8a3 3 0 0 1 6 0c0 2-3 2-3 5M12 16v1"/><circle cx="12" cy="12" r="10"/>',
        '/gallery' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8" cy="8" r="1"/><path d="m3 17 5-5 4 4 4-6 5 7"/>',
        '/privacy' => '<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6zM8 12l3 3 5-6"/>',
        default => '<path d="M4 4h16v12H9l-5 4zM8 8h8M8 12h5"/>',
    };
    return '<svg class="nav-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $shape . '</svg>';
}

function business_schema(array $config): array
{
    $business = $config['business'];
    $schema = ['@context' => 'https://schema.org', '@type' => 'Organization',
        '@id' => absolute_url($config) . '#business', 'name' => $business['name'],
        'url' => absolute_url($config), 'slogan' => $business['tagline']];
    if ($phone = contact_number($business['phone'])) { $schema['telephone'] = $phone; }
    if (filter_var($business['email'], FILTER_VALIDATE_EMAIL)) { $schema['email'] = $business['email']; }
    if (trim($business['address']) !== '') { $schema['address'] = $business['address']; }
    if ($areas = clean_text_list($business['service_areas'])) { $schema['areaServed'] = $areas; }
    if (isset($schema['telephone']) || isset($schema['email'])) {
        $contact = ['@type' => 'ContactPoint', 'contactType' => 'enquiries', 'url' => absolute_url($config, '/contact')];
        foreach (['telephone', 'email', 'areaServed'] as $field) {
            if (isset($schema[$field])) { $contact[$field] = $schema[$field]; }
        }
        $schema['contactPoint'] = $contact;
    }
    if ($social = array_values(array_filter(array_map('safe_external_url', $business['social_links'])))) { $schema['sameAs'] = $social; }
    if (local_image($business['logo'])) { $schema['logo'] = absolute_url($config, $business['logo']); }
    return $schema;
}

// Match JavaScript String.trim(), including spaces copied from mobile messages.
function trim_form_text(string $value): string
{
    return preg_replace('/^[\x{0009}-\x{000D}\x{0020}\x{00A0}\x{1680}\x{2000}-\x{200A}\x{2028}\x{2029}\x{202F}\x{205F}\x{3000}\x{FEFF}]+|[\x{0009}-\x{000D}\x{0020}\x{00A0}\x{1680}\x{2000}-\x{200A}\x{2028}\x{2029}\x{202F}\x{205F}\x{3000}\x{FEFF}]+$/u', '', $value) ?? $value;
}
