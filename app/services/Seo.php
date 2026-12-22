<?php
declare(strict_types=1);

namespace Onzil;

final class Seo
{
    public const PRODUCTION_ORIGIN = 'https://www.onzil.co.ke';

    /** Normalize only known public routes. Query strings survive redirects unchanged. */
    public static function request(array $config, array $server): array
    {
        $uri = is_string($server['REQUEST_URI'] ?? null) ? $server['REQUEST_URI'] : '/';
        [$rawPath, $query] = array_pad(explode('?', $uri, 2), 2, '');
        $decoded = rawurldecode($rawPath);
        if (!str_starts_with($rawPath, '/') || preg_match('/[\x00-\x1f\x7f\\\\]/', $decoded)
            || preg_match('/[\r\n\x00]/', $query)) {
            return ['path' => '/__not_found__', 'redirect' => null, 'bad_request' => true];
        }
        $base = $config['deployment']['base_path'];
        if ($base !== '' && $decoded !== $base && !str_starts_with($decoded, $base . '/')) {
            return ['path' => '/__not_found__', 'redirect' => null, 'bad_request' => false];
        }
        $relative = '/' . ltrim(substr($decoded, strlen($base)), '/');
        $candidate = preg_replace('~/+~', '/', $relative);
        foreach (['/public', '/index.php'] as $prefix) {
            if ($candidate === $prefix || str_starts_with($candidate, $prefix . '/')) {
                $candidate = '/' . ltrim(substr($candidate, strlen($prefix)), '/');
            }
        }
        $candidate = $candidate === '/' ? '/' : rtrim($candidate, '/');
        $known = isset(\routes($config['business'])[$candidate]) || in_array($candidate, ['/robots.txt', '/sitemap.xml'], true);
        if (!$known) { return ['path' => '/__not_found__', 'redirect' => null, 'bad_request' => false]; }
        $target = \site_url($config, $candidate);
        $changed = $target !== $rawPath;
        $host = is_string($server['HTTP_HOST'] ?? null) ? strtolower($server['HTTP_HOST']) : '';
        if ($config['deployment']['environment'] === 'production' && $host !== '') {
            $secure = in_array(strtolower((string) ($server['HTTPS'] ?? '')), ['on', '1'], true)
                || (string) ($server['SERVER_PORT'] ?? '') === '443';
            if (in_array($server['REMOTE_ADDR'] ?? '', $config['deployment']['trusted_proxy_ips'] ?? [], true)) {
                $forwarded = strtolower(trim((string) ($server['HTTP_X_FORWARDED_PROTO'] ?? '')));
                if (in_array($forwarded, ['http', 'https'], true)) { $secure = $forwarded === 'https'; }
            }
            if ($host !== 'www.onzil.co.ke' || !$secure) { $changed = true; }
            $target = self::PRODUCTION_ORIGIN . $target;
        }
        // POST values are handled in place; never move a customer's form body between hosts.
        $redirect = $changed && in_array($server['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
            ? $target . ($query !== '' ? '?' . $query : '') : null;
        return ['path' => $candidate, 'redirect' => $redirect, 'bad_request' => false];
    }

    public static function breadcrumbs(array $config, string $path): array
    {
        $page = \routes($config['business'])[$path] ?? null;
        if (($page[1] ?? '') === 'watch') {
            return [
                ['path' => '/', 'name' => 'Home'],
                ['path' => '/gallery', 'name' => 'Gallery'],
                ['path' => $path, 'name' => $page[0]],
            ];
        }
        if (($page[1] ?? '') === 'buying-guide') {
            return [
                ['path' => '/', 'name' => 'Home'],
                ['path' => '/delivery-and-site-preparation', 'name' => 'Delivery planning', 'fragment' => 'buying-guides'],
                ['path' => $path, 'name' => $config['business']['buying_guides'][$page[3]]['label']],
            ];
        }
        $id = \service_id_for_path($config['business'], $path);
        $service = $id !== null ? \enquiry_service($config['business'], $id) : null;
        return $service ? [
            ['path' => '/', 'name' => 'Home'],
            ['path' => '/materials-and-services', 'name' => 'Materials and Services', 'fragment' => $id],
            ['path' => $path, 'name' => $service['name']],
        ] : [];
    }

    public static function videoPublishedAt(array $business, string $slug): ?string
    {
        $value = $business['video_published_at'][$slug] ?? null;
        if (!is_string($value) || !preg_match('/T\d{2}:\d{2}:\d{2}[+-](?:(?:0\d|1[0-3]):[0-5]\d|14:00)$/D', $value) || str_contains($value, "\0")) {
            return null;
        }
        $date = \DateTimeImmutable::createFromFormat('!' . DATE_ATOM, $value);
        return $date && $date->format(DATE_ATOM) === $value && $date->getTimestamp() <= time() ? $value : null;
    }

    public static function graph(array $config, string $path, array $page): array
    {
        $business = $config['business'];
        $entity = \business_schema($config);
        unset($entity['@context']);
        $home = \absolute_url($config);
        $url = \absolute_url($config, $path);
        $webPage = ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url,
            'name' => $page[0] . ' | ' . $business['name'], 'description' => $page[2], 'inLanguage' => 'en-KE',
            'isPartOf' => ['@id' => $home . '#website'], 'publisher' => ['@id' => $entity['@id']]];
        $graph = [$entity, ['@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home,
            'name' => $business['name'], 'publisher' => ['@id' => $entity['@id']], 'inLanguage' => 'en-KE']];
        $serviceId = \service_id_for_path($business, $path);
        if ($serviceId !== null && ($service = \enquiry_service($business, $serviceId))) {
            $serviceNode = ['@type' => 'Service', '@id' => $url . '#service', 'name' => $service['name'],
                'serviceType' => $service['name'], 'description' => $page[2], 'url' => $url,
                'provider' => ['@id' => $entity['@id']], 'mainEntityOfPage' => ['@id' => $url . '#webpage']];
            if ($areas = \clean_text_list($business['service_areas'])) { $serviceNode['areaServed'] = $areas; }
            $graph[] = $serviceNode;
            $webPage['mainEntity'] = ['@id' => $serviceNode['@id']];
        }
        if ($page[1] === 'buying-guide') {
            $guide = $business['buying_guides'][$page[3]];
            $article = ['@type' => 'Article', '@id' => $url . '#article', 'url' => $url,
                'headline' => $guide['heading'], 'description' => $page[2], 'inLanguage' => 'en-KE',
                'publisher' => ['@id' => $entity['@id']], 'mainEntityOfPage' => ['@id' => $webPage['@id']]];
            $graph[] = $article;
            $webPage['mainEntity'] = ['@id' => $article['@id']];
        }
        if ($serviceId !== null || in_array($page[1], ['buying-guide', 'watch'], true)) {
            $crumbs = [];
            foreach (self::breadcrumbs($config, $path) as $position => $crumb) {
                $crumbs[] = ['@type' => 'ListItem', 'position' => $position + 1,
                    'name' => $crumb['name'], 'item' => \absolute_url($config, $crumb['path'])];
            }
            $graph[] = ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $crumbs];
            $webPage['breadcrumb'] = ['@id' => $url . '#breadcrumb'];
        }
        if (($path === '/gallery' || $page[1] === 'watch') && ($clips = \gallery_videos($business))) {
            $watch = $page[1] === 'watch';
            if ($watch) {
                $clips = [$page[3] => $clips[$page[3]]];
            } else {
                $webPage['@type'] = 'CollectionPage';
            }
            foreach ($clips as $slug => [$title, $duration]) {
                $asset = \absolute_url($config, '/assets/videos/' . $slug);
                $video = ['@type' => 'VideoObject', 'name' => $title,
                    'description' => $title . '. Silent clip from the ONZIL loading and delivery gallery.',
                    'thumbnailUrl' => $asset . '.webp', 'contentUrl' => $asset . '.mp4',
                    'duration' => 'PT' . (int)$duration . 'S'];
                $published = self::videoPublishedAt($business, $slug);
                if ($published === null) { continue; }
                $video['uploadDate'] = $published;
                if (isset($business['video_pages'][$slug])) {
                    $video['url'] = \absolute_url($config, '/gallery/' . $slug);
                    $video['@id'] = $video['url'] . '#video';
                    [$video['name'], $video['description']] = $business['video_pages'][$slug];
                }
                if ($watch) {
                    $webPage['mainEntity'] = ['@id' => $video['@id']];
                    $graph[] = $video;
                } else {
                    $webPage['hasPart'][] = $video;
                }
            }
        }
        $graph[] = $webPage;
        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    public static function json(array $config, string $path, array $page): string
    {
        return json_encode(self::graph($config, $path, $page), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS
            | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    public static function csp(string $json = '', bool $analytics = false): string
    {
        $hash = $json !== '' ? " 'sha256-" . base64_encode(hash('sha256', $json, true)) . "'" : '';
        if ($analytics) {
            return "default-src 'self'; img-src 'self' https://www.googletagmanager.com https://*.google-analytics.com; style-src 'self'; script-src 'self'{$hash} https://www.googletagmanager.com; connect-src 'self' https://www.googletagmanager.com https://*.google-analytics.com https://*.google.com; base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'";
        }
        return "default-src 'self'; img-src 'self'; style-src 'self'; script-src 'self'{$hash}; base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'";
    }
}
