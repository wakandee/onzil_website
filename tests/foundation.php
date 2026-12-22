<?php
declare(strict_types=1);
$config = require dirname(__DIR__) . '/app/bootstrap.php';
$checks = 0;
function check(bool $condition, string $message): void {
    global $checks;
    if (!$condition) { throw new RuntimeException('FAIL: ' . $message); }
    $checks++;
}
check(count($config['business']['services']) === 9, 'nine services');
check(contact_number('0716519223') === '+254716519223', '07 format');
check(contact_number('0112345678') === '+254112345678', '01 format');
check(contact_number('+254 716 519 223') === '+254716519223', 'international format');
check(contact_number('071651922') === null, 'short number rejected');
check(contact_number('+255716519223') === null, 'wrong country rejected');
check(display_phone('+254727312507') === '0727 312507', 'approved phone display');
check(display_phone('0112345678') === '0112 345678', '01 phone display');
check(display_phone('not a phone') === '', 'invalid phone has no display label');
$business = $config['business'];
$business['photos'] = [];
$business['videos'] = [];
check(isset(routes($business)['/gallery/tipper-on-site']), 'supporting footage can have its own watch page');
$business['supporting_clips'] = [];
$business['videos'] = ['loading' => ['Loader', 7, []]];
check(isset(routes($business)['/gallery']), 'video enables Gallery');
$business['videos'] = ['missing-media' => ['Missing', 7, []]];
check(!isset(routes($business)['/gallery']), 'missing video hidden');
$business['videos'] = [];
check(!isset(routes($business)['/gallery']), 'empty Gallery has no route');
$business['photos'] = [['verified' => false, 'src' => '/assets/images/example.webp', 'alt' => 'Materials', 'caption' => 'Materials']];
check(!isset(routes($business)['/gallery']), 'unverified Gallery hidden');
$business['photos'][0]['verified'] = true;
check(!isset(routes($business)['/gallery']), 'missing photo file hides Gallery');
check(!array_key_exists('price', $config['business']), 'no business price field');
check(str_contains(e('<script>'), '&lt;script&gt;'), 'output escaping');
$business['whatsapp'] = '';
check(whatsapp_url($business) === null, 'missing WhatsApp hidden');
$business['whatsapp'] = '+254716519223';
check(str_ends_with(whatsapp_url($business, 'Sand & ballast'), 'Sand%20%26%20ballast'), 'WhatsApp message encoding');
$local = $config;
$local['deployment']['base_path'] = '/onzil';
check(site_url($local, '/contact') === '/onzil/contact', 'subdirectory links');
$local['deployment']['base_path'] = '';
check(site_url($local, '/contact') === '/contact', 'domain root links');

// Prove .env loading and literal secrets without outputting their values.
$fixture = tempnam(sys_get_temp_dir(), 'onzil-env-');
try {
    file_put_contents($fixture, "# comment\nNAME=\"A name\"\nSECRET='literal $ # text'\nEMPTY=\n");
    $values = \Onzil\Environment::load($fixture);
    check($values['NAME'] === 'A name', 'quoted environment values');
    check($values['SECRET'] === 'literal $ # text', 'literal environment values');
    check($values['EMPTY'] === '', 'empty environment values');
    file_put_contents($fixture, "INVALID LINE\n");
    try { \Onzil\Environment::load($fixture); $rejected = false; }
    catch (RuntimeException) { $rejected = true; }
    check($rejected, 'invalid environment lines fail closed');
} finally { unlink($fixture); }

// Process values override .env and missing contact fields render no broken links.
$keys = ['ONZIL_PHONE', 'ONZIL_WHATSAPP', 'ONZIL_EMAIL', 'ENQUIRY_TO'];
$previous = [];
foreach ($keys as $key) { $previous[$key] = getenv($key); }
try {
    putenv('ONZIL_PHONE=+254700000001');
    putenv('ONZIL_WHATSAPP=+254700000002');
    putenv('ONZIL_EMAIL=public@example.test');
    putenv('ENQUIRY_TO=private@example.test');
    $alternate = require dirname(__DIR__) . '/app/bootstrap.php';
    check($alternate['business']['phone'] === '+254700000001', 'phone from environment');
    check($alternate['business']['email'] === 'public@example.test', 'email from environment');
    check($alternate['business']['enquiry_to'] === 'private@example.test', 'recipient from environment');
    $business = $alternate['business'];
    ob_start(); require dirname(__DIR__) . '/app/partials/contact-links.php'; $html = ob_get_clean();
    check(str_contains($html, 'tel:+254700000001'), 'rendered phone updates');
    check(str_contains($html, 'wa.me/254700000002'), 'rendered WhatsApp updates');
    check(str_contains($html, 'mailto:public@example.test'), 'rendered email updates');
    check(!str_contains($html, 'private@example.test'), 'private recipient not rendered');
    check(str_contains($html, 'Call 0700 000001'), 'phone label follows environment configuration');
    $contactPoint = business_schema($alternate)['contactPoint'];
    check($contactPoint['telephone'] === '+254700000001' && $contactPoint['email'] === 'public@example.test'
        && !str_contains(json_encode($contactPoint), 'private@example.test'), 'search contact uses public settings only');
    $business['phone'] = $business['whatsapp'] = $business['email'] = '';
    ob_start(); require dirname(__DIR__) . '/app/partials/contact-links.php'; $html = ob_get_clean();
    check(trim($html) === '', 'empty contacts produce no block');
    $alternate['business'] = $business;
    check(!isset(business_schema($alternate)['contactPoint']), 'empty contacts omit search contact');
} finally {
    foreach ($previous as $key => $value) { putenv($value === false ? $key : $key . '=' . $value); }
}
echo "PASS: $checks foundation checks\n";
