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
$truckPage = render_page('truck-hire', $config);
preg_match('~<article[^>]*id="isuzu-fvz"[^>]*>(.*?)</article>~s', $truckPage, $fvzCard);
preg_match('~<article[^>]*id="isuzu-fvr90"[^>]*>(.*?)</article>~s', $truckPage, $fvrCard);
verify(str_contains($fvzCard[1] ?? '', '/assets/images/isuzu-fvz-supplied.webp'), 'FVZ image belongs to the FVZ model section');
verify(!str_contains($fvrCard[1] ?? '', '<img'), 'unconfirmed FVR90 image is not inferred from the FVZ');
$alternateHero = $config;
$alternateHero['business']['hero_image'] = '/assets/images/isuzu-fvz-supplied.webp';
$alternateHero['business']['hero_image_sources'] = [];
$alternateHome = explode('</section>', render_page('home', $alternateHero), 2)[0];
verify(str_contains($alternateHome, '/assets/images/isuzu-fvz-supplied.webp') && !str_contains($alternateHome, 'srcset='), 'alternate hero has no hardcoded image candidates');
$alternateHero['business']['hero_image_sources'] = ['/assets/images/missing-hero.webp', '/assets/images/isuzu-fvz-supplied.webp'];
$alternateHome = explode('</section>', render_page('home', $alternateHero), 2)[0];
verify(!str_contains($alternateHome, 'missing-hero.webp') && str_contains($alternateHome, 'isuzu-fvz-supplied.webp 800w'), 'responsive hero candidates omit missing files and use actual dimensions');
verify(substr_count($services, 'class="service-card"') === 9, 'all nine services render');
verify(substr_count($services, 'class="service-category"') === 3, 'three service categories');
verify(substr_count($services, 'Typical applications') === 9, 'all services explain applications');
verify(substr_count($services, '<img') === 9, 'nine illustrative service photographs render');
verify(preg_match_all('~<img [^>]*loading="lazy"~', $services) === 9, 'service photographs load lazily');
$noImages = $config;
foreach ($noImages['business']['services'] as &$service) { $service['image'] = ''; }
unset($service);
verify(!str_contains(render_page('services', $noImages), '<img'), 'missing service images use icons');
verify(str_contains($home, 'Kisii area'), 'confirmed Kisii area renders');
$noAreas = $config;
$noAreas['business']['service_areas'] = [];
verify(!str_contains(render_page('home', $noAreas), 'Service areas'), 'missing optional areas block hidden');
foreach (['ONZIL in pictures','From our customers'] as $label) {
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
    $optional['business']['videos'] = [];
    $optional['business']['supporting_clips'] = [];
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
