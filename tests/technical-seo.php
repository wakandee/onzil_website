<?php
declare(strict_types=1);
$config = require dirname(__DIR__) . '/app/bootstrap.php';
$checks = 0;
function verify(bool $ok, string $label): void { global $checks; if (!$ok) { throw new RuntimeException($label); } $checks++; }
$production = $config;
$production['deployment'] = ['environment'=>'production','origin'=>\Onzil\Seo::PRODUCTION_ORIGIN,'base_path'=>'','trusted_proxy_ips'=>[]];
$secure = ['REQUEST_URI'=>'/','REQUEST_METHOD'=>'GET','HTTP_HOST'=>'www.onzil.co.ke','HTTPS'=>'on','SERVER_PORT'=>'443','REMOTE_ADDR'=>'127.0.0.1'];
foreach ([['www.onzil.co.ke','on',null],['onzil.co.ke','on','https://www.onzil.co.ke/'],['www.onzil.co.ke','off','https://www.onzil.co.ke/'],['untrusted.test','off','https://www.onzil.co.ke/']] as [$host,$https,$target]) {
    $server = array_replace($secure,['HTTP_HOST'=>$host,'HTTPS'=>$https,'SERVER_PORT'=>$https==='on'?'443':'80']);
    verify(\Onzil\Seo::request($production,$server)['redirect'] === $target, 'approved production host/scheme: '.$host.'/'.$https);
}
$query = '?service=transport-tippers&truck=isuzu-fvr90&utm_source=ads&gclid=a%2Bb%26c';
foreach (['/contact/','//contact//','/public/contact/','/public/index.php/contact/','/index.php/contact/','/%63ontact/'] as $path) {
    $server = array_replace($secure,['REQUEST_URI'=>$path.$query,'HTTP_HOST'=>'onzil.co.ke','HTTPS'=>'off','SERVER_PORT'=>'80']);
    $result = \Onzil\Seo::request($production,$server);
    verify($result['path']==='/contact' && $result['redirect']==='https://www.onzil.co.ke/contact'.$query,'one-hop normalization with exact query: '.$path);
    $post = \Onzil\Seo::request($production,array_replace($server,['REQUEST_METHOD'=>'POST']));
    verify($post['path']==='/contact' && $post['redirect']===null,'POST body is not redirected: '.$path);
}
verify(\Onzil\Seo::request($production,array_replace($secure,['REQUEST_URI'=>'/missing/']))['redirect']===null,'unknown paths are not redirected');
foreach (['/%00','/%0d%0aLocation:other','/%5cevil','https://evil.test/'] as $path) {
    verify(\Onzil\Seo::request($production,array_replace($secure,['REQUEST_URI'=>$path]))['bad_request'],'ambiguous/control path rejected');
}
$proxy = array_replace($secure,['HTTPS'=>'off','SERVER_PORT'=>'80','REMOTE_ADDR'=>'192.0.2.10','HTTP_X_FORWARDED_PROTO'=>'https']);
verify(\Onzil\Seo::request($production,$proxy)['redirect']!==null,'forwarded HTTPS ignored from untrusted address');
$production['deployment']['trusted_proxy_ips'] = ['192.0.2.10'];
verify(\Onzil\Seo::request($production,$proxy)['redirect']===null,'explicit trusted TLS proxy avoids a redirect loop');
verify(\Onzil\Seo::request($production,array_replace($proxy,['HTTP_X_FORWARDED_PROTO'=>'https,http']))['redirect']!==null,'ambiguous forwarded protocol not trusted');
$local = $config;
$local['deployment'] = ['environment'=>'local','origin'=>'http://localhost','base_path'=>'/onzil','trusted_proxy_ips'=>[]];
verify(\Onzil\Seo::request($local,['REQUEST_URI'=>'/onzil/contact/'.$query])['redirect']==='/onzil/contact'.$query,'local normalization stays on local base path');
verify(\Onzil\Seo::request($local,['REQUEST_URI'=>'/other/contact'])['path']==='/__not_found__','base path boundary enforced');
foreach (routes($production['business']) as $path => $page) {
    $graph = \Onzil\Seo::graph($production,$path,$page)['@graph'];
    $ids = array_column($graph,'@id');
    verify(count($ids)===count(array_unique($ids)),'unique graph entities: '.$path);
    $invalidKeys = [];
    $visit = function ($value) use (&$visit,&$invalidKeys,$ids,$path): void {
        if (!is_array($value)) { return; }
        if (array_keys($value)===['@id']) { verify(in_array($value['@id'],$ids,true),'graph reference resolves: '.$path); }
        foreach ($value as $key => $child) {
            if (in_array($key,['price','priceRange','offers','aggregateRating','review','geo','openingHours'],true)) { $invalidKeys[] = $key; }
            if (is_array($child)) { $visit($child); }
        }
    };
    $visit($graph);
    verify(!$invalidKeys,'no unconfirmed schema facts: '.$path);
    $byType = array_column($graph,null,'@type');
    if ($path === '/gallery' && ($videos = gallery_videos($production['business']))) {
        verify(count($byType['CollectionPage']['hasPart']) === count($videos), 'all gallery clips included');
        foreach ($byType['CollectionPage']['hasPart'] as $clip) {
            $expected = in_array(basename($clip['contentUrl']), ['loading.mp4','ballast.mp4','red-soil.mp4'], true)
                ? '2026-12-20T18:00:00+03:00' : '2026-12-21T11:30:00+03:00';
            verify(($clip['uploadDate'] ?? null) === $expected, 'Gallery timestamp for ' . $clip['contentUrl']);
        }
    }
    verify(isset($byType['Organization']) && !isset($byType['LocalBusiness']),'organization used without an invented public address');
    verify(($byType['WebPage'] ?? $byType['CollectionPage'])['url']==='https://www.onzil.co.ke'.$path,'schema uses canonical route');
    if (service_id_for_path($production['business'],$path)!==null) {
        verify(isset($byType['Service'],$byType['BreadcrumbList']),'service and breadcrumbs present');
        verify($byType['Service']['areaServed']===['Kisii area'],'confirmed service area only');
        verify(count($byType['BreadcrumbList']['itemListElement'])===count(\Onzil\Seo::breadcrumbs($production,$path)),'schema matches visible breadcrumb length');
    }
    $json = \Onzil\Seo::json($production,$path,$page);
    verify(str_contains(\Onzil\Seo::csp($json),base64_encode(hash('sha256',$json,true))),'exact page CSP hash');
}
$fixture = $production;
$fixture['business']['video_published_at'] = array_fill_keys(array_keys(gallery_videos($fixture['business'])), '2025-01-15T10:00:00+03:00');
$sample = \Onzil\Seo::graph($fixture, '/gallery', routes($fixture['business'])['/gallery']);
$clips = array_column($sample['@graph'], null, '@type')['CollectionPage']['hasPart'];
verify(count(array_column($clips, 'uploadDate')) === 6, 'all six clips support dated markup');
$fixture['business']['video_published_at'] = ['loading'=>'2026-12-20T18:00:00', 'ballast'=>'2999-01-01T18:00:00+03:00', 'red-soil'=>'2026-12-20'];
$sample = \Onzil\Seo::graph($fixture, '/gallery', routes($fixture['business'])['/gallery']);
verify(empty(array_column($sample['@graph'], null, '@type')['CollectionPage']['hasPart']), 'reject incomplete timestamps and future dates');
$fixture['business']['video_published_at'] = ['loading'=>'2025-01-15T10:00:00+03:00', 'ballast'=>'2025-02-30T10:00:00+03:00', 'red-soil'=>'unknown'];
$sample = \Onzil\Seo::graph($fixture, '/gallery', routes($fixture['business'])['/gallery']);
$clips = array_column($sample['@graph'], null, '@type')['CollectionPage']['hasPart'];
verify(array_column($clips, 'uploadDate') === ['2025-01-15T10:00:00+03:00'], 'only valid confirmed upload dates emitted');
$first = asset_url($config,'/assets/styles/site.css');
verify(preg_match('/\?v=[a-f0-9]{12}$/',$first)===1,'assets use content hashes');
$fixture = '/assets/styles/seo-check-' . bin2hex(random_bytes(5)) . '.css';
$fixtureFile = dirname(__DIR__) . '/public' . $fixture;
try {
    file_put_contents($fixtureFile,'body{color:red}');
    $before = asset_url($config,$fixture);
    touch($fixtureFile,time()+10);
    verify(asset_url($config,$fixture)===$before,'unchanged content keeps its cache version after a timestamp change');
    file_put_contents($fixtureFile,'body{color:blue}');
    verify(asset_url($config,$fixture)!==$before,'changed content gets a new cache version');
} finally { if (is_file($fixtureFile)) { unlink($fixtureFile); } }
verify(!str_contains(\Onzil\Seo::csp(),"'sha256-"),'error/redirect CSP has no stale schema hash');
$injected = $production;
$injected['business']['name'] = '</script><script>not-executable</script>';
verify(!str_contains(\Onzil\Seo::json($injected,'/',routes($injected['business'])['/']),'</script>'),'schema text cannot close its script element');
$previousEnvironment = [];
foreach (['APP_ENV','APP_URL','APP_BASE_PATH'] as $key) { $previousEnvironment[$key] = getenv($key); }
try {
    putenv('APP_ENV=production'); putenv('APP_URL=http://onzil.co.ke'); putenv('APP_BASE_PATH=/');
    $normalized = require dirname(__DIR__) . '/app/bootstrap.php';
    verify($normalized['deployment']['origin']==='https://www.onzil.co.ke' && $normalized['deployment']['base_path']==='', 'production settings normalize the legacy origin to the approved root');
    putenv('APP_BASE_PATH=/onzil');
    try { require dirname(__DIR__) . '/app/bootstrap.php'; $rejected = false; }
    catch (RuntimeException) { $rejected = true; }
    verify($rejected,'production cannot accidentally publish local subdirectory canonicals');
} finally {
    foreach ($previousEnvironment as $key => $value) { putenv($value===false?$key:$key.'='.$value); }
}
echo "PASS: $checks technical SEO checks\n";
