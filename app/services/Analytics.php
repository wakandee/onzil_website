<?php
declare(strict_types=1);

namespace Onzil;

final class Analytics
{
    /** Only known successful GET pages can offer analytics; preview exports stay disabled. */
    public static function settings(array $config, string $path, array $page, string $method, int $status, array $query = []): array
    {
        $options = $config['analytics'] ?? [];
        $deployment = $config['deployment'];
        $production = $deployment['environment'] === 'production' && $deployment['origin'] === Seo::PRODUCTION_ORIGIN;
        $test = $deployment['environment'] !== 'production' && ($options['test_mode'] ?? false) === true
            && in_array(parse_url($deployment['origin'], PHP_URL_HOST), ['127.0.0.1', 'localhost', '::1'], true);
        $id = $options['measurement_id'] ?? '';
        if (($options['enabled'] ?? false) !== true || !is_string($id) || !preg_match('/^G-[A-Z0-9]{10}$/D', $id)
            || (!$production && !$test) || $method !== 'GET' || $status !== 200 || !isset(\routes($config['business'])[$path])) {
            return ['enabled' => false];
        }
        $business = $config['business'];
        $service = \service_id_for_path($business, $path) ?? '';
        if ($path === '/contact' && is_string($query['service'] ?? null) && \enquiry_service($business, $query['service'])) {
            $service = $query['service'];
        }
        $truckIds = array_column($business['trucks'], 'id');
        $truck = $path === '/contact' && $service === 'transport-tippers' && is_string($query['truck'] ?? null)
            && in_array($query['truck'], $truckIds, true) ? $query['truck'] : '';
        return ['enabled' => true, 'measurement_id' => $id, 'test' => $test,
            'page_location' => \absolute_url($config, $path), 'page_title' => $page[0] . ' | ' . $business['name'],
            'service' => $service, 'truck' => $truck, 'services' => array_column($business['services'], 'id'), 'trucks' => $truckIds,
            'phone' => \contact_number($business['phone']) ?? '', 'whatsapp' => \contact_number($business['whatsapp']) ?? ''];
    }
}
