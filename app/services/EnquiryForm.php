<?php
declare(strict_types=1);

namespace Onzil;

final class EnquiryForm
{
    public const LIMITS = ['name' => 100, 'phone' => 32, 'email' => 254, 'message' => 2000];

    public static function initial(array $services, string $serviceId = '', array $trucks = [], string $truckId = ''): array
    {
        $values = array_fill_keys(array_keys(self::LIMITS), '');
        $selected = \enquiry_service(['services' => $services, 'trucks' => $trucks], $serviceId, $truckId);
        if ($selected !== null) {
            $values['message'] = 'I am interested in: ' . $selected['name'];
        }
        return $values;
    }

    /** Keep entered strings separate from normalised values for failed submissions. */
    public static function validate(array $input): array
    {
        $values = $errors = $clean = [];
        foreach (self::LIMITS as $field => $limit) {
            $values[$field] = is_string($input[$field] ?? null) ? $input[$field] : '';
            $clean[$field] = \trim_form_text($values[$field]);
            if (!mb_check_encoding($values[$field], 'UTF-8')) {
                $errors[$field] = 'Please enter valid text.';
            } elseif (mb_strlen($values[$field], 'UTF-8') > $limit) {
                $errors[$field] = 'Use ' . $limit . ' characters or fewer.';
            }
        }
        if (!isset($errors['name']) && $clean['name'] === '') {
            $errors['name'] = 'Enter your full name.';
        }
        $phone = \contact_number($clean['phone']);
        if (!isset($errors['phone']) && $phone === null) {
            $errors['phone'] = 'Enter a Kenyan number starting with 07, 01 or +254.';
        }
        if (!isset($errors['email']) && $clean['email'] !== '' && !self::validEmail($clean['email'])) {
            $errors['email'] = 'Enter a valid email address, or leave it blank.';
        }
        if (!isset($errors['message']) && $clean['message'] === '') {
            $errors['message'] = 'Briefly describe what you need.';
        }
        if ($phone !== null) { $clean['phone'] = $phone; }
        return ['values' => $values, 'clean' => $clean, 'errors' => $errors];
    }

    // Use the same conventional mailbox syntax as the browser form.
    private static function validEmail(string $value): bool
    {
        $parts = explode('@', $value);
        if (count($parts) !== 2) { return false; }
        [$local, $domain] = $parts;
        return strlen($local) <= 64 && strlen($domain) <= 253
            && preg_match("/^[a-zA-Z0-9.!#$%&'*+\\/=?^_`{|}~-]+$/D", $local) === 1
            && !str_starts_with($local, '.') && !str_ends_with($local, '.') && !str_contains($local, '..')
            && preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\\.[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)+$/iD', $domain) === 1;
    }

    public static function canSend(array $config): bool
    {
        return ($config['mail']['use_local_mail'] ?? false) === true
            && function_exists('mail')
            && self::validEmail($config['business']['enquiry_to'] ?? '')
            && self::validEmail($config['mail']['from_address'] ?? '');
    }

    /** No personal enquiry values are written into the session. */
    public static function prepare(array $config, string $method, array $input, string $serviceId = '', string $truckId = ''): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $directory = dirname(__DIR__, 2) . '/storage/sessions';
            if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
                throw new \RuntimeException('Cannot prepare enquiry session.');
            }
            session_save_path($directory);
            session_name('onzil_session');
            session_start([
                'use_strict_mode' => 1,
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'cookie_secure' => str_starts_with($config['deployment']['origin'], 'https://'),
                'cookie_path' => $config['deployment']['base_path'] . '/',
                'gc_maxlifetime' => 1800,
            ]);
        }
        $state = $_SESSION['enquiry'] ?? [];
        $validState = isset($state['csrf'], $state['submission'], $state['expires'])
            && $state['expires'] > time();
        $validToken = $validState && is_string($input['csrf_token'] ?? null)
            && is_string($input['submission_token'] ?? null)
            && hash_equals($state['csrf'], $input['csrf_token'])
            && hash_equals($state['submission'], $input['submission_token']);
        if (!$validState) {
            $state = ['csrf' => bin2hex(random_bytes(32)), 'submission' => bin2hex(random_bytes(24)), 'expires' => time() + 1800];
            $_SESSION['enquiry'] = $state;
        }
        $deliver = $method === 'POST' && $validToken && self::canSend($config);
        if ($deliver) {
            // Reserve a valid submission before releasing the session lock.
            $result = self::validate($input);
            if (!$result['errors']) {
                $state['submission'] = bin2hex(random_bytes(24));
                $_SESSION['enquiry'] = $state;
            }
        }
        session_write_close();
        $model = [
            'values' => self::initial($config['business']['services'], $serviceId, $config['business']['trucks'] ?? [], $truckId),
            'errors' => [], 'notice' => '', 'status' => 200,
            'csrf' => $state['csrf'], 'submission' => $state['submission'],
        ];
        if ($method !== 'POST') { return $model; }
        $result = self::validate($input);
        $model['values'] = $result['values'];
        $model['errors'] = $result['errors'];
        $model['clean'] = $result['clean'];
        if (!$validToken) {
            $model['status'] = 403;
            $model['notice'] = 'Your form session has expired. Your details are still here. Please try again.';
        } elseif ($result['errors']) {
            $model['status'] = 422;
            $model['notice'] = 'Please check the highlighted fields.';
        } else {
            if ($deliver) {
                $details = $result['clean'];
                $body = "Name: {$details['name']}\nPhone: {$details['phone']}\nEmail: {$details['email']}\n\n{$details['message']}";
                $headers = ['From' => $config['mail']['from_address'], 'MIME-Version' => '1.0',
                    'Content-Type' => 'text/plain; charset=UTF-8', 'Content-Transfer-Encoding' => 'base64'];
                if (@mail($config['business']['enquiry_to'], 'ONZIL website enquiry', chunk_split(base64_encode($body)), $headers)) {
                    $model['ok'] = true;
                    $model['notice'] = 'Your enquiry was accepted for delivery. Thank you.';
                    $model['values'] = self::initial([]);
                    return $model;
                }
            }
            $model['status'] = 503;
            $model['notice'] = "We couldn't send your enquiry. Your details are still here. Please try again, call us or send on WhatsApp instead.";
        }
        return $model;
    }
}
