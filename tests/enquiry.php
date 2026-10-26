<?php
declare(strict_types=1);
$config = require dirname(__DIR__) . '/app/bootstrap.php';
use Onzil\EnquiryForm;
$count = 0;
function verify(bool $condition, string $label): void {
    global $count;
    if (!$condition) { throw new RuntimeException('FAIL: ' . $label); }
    $count++;
}
$base = ['name' => 'Test Customer', 'phone' => '0716519223', 'email' => '', 'message' => 'Please supply ballast to my site.'];
foreach (['0716519223'=>'+254716519223','0112345678'=>'+254112345678','+254716519223'=>'+254716519223','0716 519-223'=>'+254716519223'] as $raw=>$expected) {
    $result = EnquiryForm::validate(array_replace($base, ['phone'=>(string)$raw]));
    verify(!$result['errors'] && $result['clean']['phone'] === $expected, 'accepted phone ' . $raw);
}
foreach (['071651922','+255716519223','0816519223','+2540716519223','abc',''] as $phone) {
    verify(isset(EnquiryForm::validate(array_replace($base,['phone'=>$phone]))['errors']['phone']), 'invalid phone rejected');
}
verify(!EnquiryForm::validate(array_replace($base,['email'=>'customer@example.test']))['errors'], 'email accepted');
foreach (['wrong','a@b','a@@example.test', "a@example.test\r\nBcc: x@example.test"] as $email) {
    verify(isset(EnquiryForm::validate(array_replace($base,['email'=>$email]))['errors']['email']), 'bad email rejected');
}
verify(!EnquiryForm::validate($base)['errors'], 'optional email empty');
foreach (['name','message'] as $field) {
    verify(isset(EnquiryForm::validate(array_replace($base,[$field=>'  ']))['errors'][$field]), 'required ' . $field);
}
foreach (EnquiryForm::LIMITS as $field=>$limit) {
    verify(isset(EnquiryForm::validate(array_replace($base,[$field=>str_repeat('a',$limit+1)]))['errors'][$field]), 'length limit ' . $field);
}
verify(isset(EnquiryForm::validate(array_replace($base,['name'=>['bad']]))['errors']['name']), 'array input rejected');
foreach ($config['business']['services'] as $service) {
    verify(EnquiryForm::initial($config['business']['services'],$service['id'])['message'] === 'I am interested in: '.$service['name'], 'service prefill '.$service['id']);
}
verify(EnquiryForm::initial($config['business']['services'],'unknown')['message'] === '', 'unknown service ignored');
verify(EnquiryForm::initial($config['business']['services'])['message'] === '', 'ordinary contact empty');
$sessionId = 'onziltest' . bin2hex(random_bytes(8));
session_id($sessionId);
$sessionFile = dirname(__DIR__) . '/storage/sessions/sess_' . $sessionId;
try {
    $get = EnquiryForm::prepare($config,'GET',[],'sand-ballast');
    $sessionFile = dirname(__DIR__) . '/storage/sessions/sess_' . session_id();
    verify(strlen($get['csrf']) === 64 && strlen($get['submission']) === 48,'issued tokens');
    $input = $base + ['csrf_token'=>$get['csrf'],'submission_token'=>$get['submission']];
    $post = EnquiryForm::prepare($config,'POST',$input,'formwork');
    verify($post['status'] === 503,'no delivery returns failure');
    verify($post['values'] === $base,'failure preserves entered values, not service default');
    $again = EnquiryForm::prepare($config,'POST',$input);
    verify($again['status'] === 503 && $again['submission'] === $post['submission'],'safe retry reuses token');
    $bad = EnquiryForm::prepare($config,'POST',array_replace($input,['phone'=>'invalid']));
    verify($bad['status'] === 422 && $bad['values']['phone'] === 'invalid','inline error retains invalid value');
    $missing = EnquiryForm::prepare($config,'POST',$base);
    verify($missing['status'] === 403 && $missing['values'] === $base,'missing tokens preserve entries');
    $wrong = EnquiryForm::prepare($config,'POST',array_replace($input,['submission_token'=>'wrong']));
    verify($wrong['status'] === 403,'wrong submission token rejected');
    $saved = file_get_contents($sessionFile);
    verify(!str_contains($saved,'Test Customer') && !str_contains($saved,'ballast'),'session contains no enquiry personal details');
    session_start();
    $_SESSION['enquiry']['expires'] = time()-1;
    session_write_close();
    $expired = EnquiryForm::prepare($config,'POST',$input);
    verify($expired['status'] === 403 && $expired['csrf'] !== $get['csrf'] && $expired['values'] === $base,'expired token refreshed without losing fields');
    $enquiry = $bad;
    $business = $config['business']; $serviceId = '';
    ob_start(); require dirname(__DIR__) . '/app/partials/enquiry-form.php'; $html = ob_get_clean();
    verify(substr_count($html,'<label ') === 4,'exactly four customer fields');
    verify(str_contains($html,'aria-invalid="true"') && str_contains($html,'value="invalid"'),'accessible server errors render');
    $enquiry['values']['message'] = '<script>alert("x")</script>';
    ob_start(); require dirname(__DIR__) . '/app/partials/enquiry-form.php'; $html = ob_get_clean();
    verify(!str_contains($html,'<script>alert') && str_contains($html,'&lt;script&gt;'),'message escaped');
    verify(str_contains($html,'My%20name%20is%20Test%20Customer'),'server-rendered WhatsApp draft');
} finally {
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    if (is_file($sessionFile)) unlink($sessionFile);
}
echo "PASS: $count enquiry checks\n";
