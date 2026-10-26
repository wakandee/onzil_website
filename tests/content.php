<?php
declare(strict_types=1);
$config = require dirname(__DIR__) . '/app/bootstrap.php';
$business = $config['business'];
$count = 0;
function verify(bool $ok, string $label): void { global $count; if (!$ok) { throw new RuntimeException($label); } $count++; }
function render_page(string $name, array $config): string {
    $business = $config['business'];
    ob_start(); require dirname(__DIR__) . '/app/pages/' . $name . '.php'; return ob_get_clean();
}
$home = render_page('home', $config);
$services = render_page('services', $config);
verify(substr_count($services, 'class="service-card"') === 9, 'all nine services render');
verify(substr_count($services, 'class="service-category"') === 3, 'three service categories');
verify(substr_count($services, 'Typical applications') === 9, 'all services explain applications');
verify(!str_contains($services, '<img'), 'empty service images use icons');
foreach (['Service areas','ONZIL in pictures','From our customers'] as $label) {
    verify(!str_contains($home, $label), 'missing optional home block: ' . $label);
}
verify(substr_count(render_page('faqs', $config), '<details>') === 9, 'all required FAQ topics');
verify(!str_contains(render_page('contact', $config), 'View location on map'), 'missing map hidden');
verify(safe_external_url('javascript:alert(1)') === null, 'unsafe URL rejected');
verify(local_image('/assets/images/../../.env') === null, 'non-image paths rejected');
$optional = $config;
$optional['business']['service_areas'] = ['Nairobi', '', 'Kiambu'];
$optional['business']['testimonials'] = [['name'=>'Approved name', 'quote'=>'Approved feedback', 'approved'=>true], ['name'=>'Hidden name', 'quote'=>'Hidden feedback', 'approved'=>false]];
$optional['business']['social_links'] = ['Example'=>'https://example.test','Unsafe'=>'javascript:alert(1)'];
$optional['business']['payment_information'] = ['approved'=>false, 'details'=>['Unapproved payment']];
$optional['business']['equipment_arrangements'] = ['formwork'=>['Confirmed test arrangement']];
$html = render_page('home', $optional);
verify(str_contains($html, 'Nairobi') && str_contains($html, 'Kiambu'), 'supplied areas render');
verify(str_contains($html, 'Approved feedback') && !str_contains($html, 'Hidden feedback'), 'testimonial approval filter');
$html = render_page('contact', $optional);
verify(str_contains($html, 'https://example.test') && !str_contains($html, 'javascript:'), 'safe social links only');
verify(!str_contains($html, 'Unapproved payment'), 'payment approval gate');
verify(str_contains(render_page('services', $optional), 'Confirmed test arrangement'), 'confirmed equipment details render');
$optional['business']['payment_information']['approved'] = true;
verify(str_contains(render_page('contact', $optional), 'Unapproved payment'), 'approved payment details render');
$fixture = 'content-check-' . bin2hex(random_bytes(6)) . '.png';
$target = dirname(__DIR__) . '/public/assets/images/' . $fixture;
try {
    file_put_contents($target, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l9sAAAAASUVORK5CYII='));
    $optional['business']['photos'] = [['src'=>'/assets/images/'.$fixture,'alt'=>'Fixture','caption'=>'Fixture caption','verified'=>false]];
    verify(verified_photos($optional['business']) === [], 'unverified image excluded');
    $optional['business']['photos'][0]['verified'] = true;
    verify(isset(routes($optional['business'])['/gallery']), 'approved local image enables Gallery');
    $gallery = render_page('gallery', $optional);
    verify(str_contains($gallery, '<dialog') && str_contains($gallery, 'Fixture caption'), 'gallery and lightbox markup render');
    $optional['business']['photos'][0]['src'] = '/assets/images/missing-file.webp';
    verify(!isset(routes($optional['business'])['/gallery']), 'missing photo file hides Gallery');
} finally { if (is_file($target)) unlink($target); }
echo "PASS: $count content checks\n";
