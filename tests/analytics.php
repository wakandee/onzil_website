<?php
declare(strict_types=1);
$config = require dirname(__DIR__) . '/app/bootstrap.php';
$checks = 0;
function verify(bool $ok, string $label): void { global $checks; if (!$ok) { throw new RuntimeException($label); } $checks++; }
$page = routes($config['business'])['/contact'];
$production = $config;
$production['deployment'] = ['environment'=>'production','origin'=>\Onzil\Seo::PRODUCTION_ORIGIN,'base_path'=>''];
$production['analytics'] = ['measurement_id'=>'G-WG8M5PNJ7W','enabled'=>true,'test_mode'=>false];
$query = ['service'=>'transport-tippers','truck'=>'isuzu-fvr90','email'=>'synthetic@example.test','message'=>'private-test-marker'];
$settings = \Onzil\Analytics::settings($production,'/contact',$page,'GET',200,$query);
verify($settings['enabled'] && $settings['measurement_id']==='G-WG8M5PNJ7W','confirmed stream enabled for reviewed production');
verify($settings['page_location']==='https://www.onzil.co.ke/contact' && $settings['service']==='transport-tippers' && $settings['truck']==='isuzu-fvr90','query-free page and validated model context');
verify(!str_contains(json_encode($settings),'private-test-marker') && !str_contains(json_encode($settings),'synthetic@example.test'),'customer values excluded from settings');
verify(!\Onzil\Analytics::settings($config,'/contact',$page,'GET',200)['enabled'],'current local configuration remains disabled');
foreach ([['local','http://localhost',false,false],['staging','https://www.onzil.workers.dev',false,false],
    ['staging','https://www.onzil.workers.dev',true,false],['staging','http://127.0.0.1:8133',true,true],
    ['local','http://localhost',true,true],['production','https://unapproved.example.test',true,false]] as [$mode,$origin,$test,$expected]) {
    $case = $production; $case['deployment']['environment']=$mode; $case['deployment']['origin']=$origin; $case['analytics']['test_mode']=$test;
    verify(\Onzil\Analytics::settings($case,'/contact',$page,'GET',200)['enabled']===$expected,'environment boundary: '.$origin);
}
foreach ([['POST',200],['GET',404],['GET',422],['GET',503],['HEAD',200]] as [$method,$status]) {
    verify(!\Onzil\Analytics::settings($production,'/contact',$page,$method,$status)['enabled'],'excluded response: '.$method.'/'.$status);
}
$case=$production; $case['analytics']['measurement_id']='invalid-id';
verify(!\Onzil\Analytics::settings($case,'/contact',$page,'GET',200)['enabled'],'invalid ID cannot reach markup');
$case=$production; $case['analytics']['enabled']=false;
verify(!\Onzil\Analytics::settings($case,'/contact',$page,'GET',200)['enabled'],'explicit kill switch');
$invalid=\Onzil\Analytics::settings($production,'/contact',$page,'GET',200,['service'=>'unknown','truck'=>'private-test-marker']);
verify($invalid['service']==='' && $invalid['truck']==='','unknown context is not analytics data');
verify(!\Onzil\Analytics::settings($production,'/missing',$page,'GET',200)['enabled'],'unknown route cannot be tracked');
verify(!str_contains(\Onzil\Seo::csp(), 'googletagmanager') && str_contains(\Onzil\Seo::csp('',true),'https://www.googletagmanager.com'),'CSP widens only when analytics is eligible');
verify(!str_contains(\Onzil\Seo::csp('',true), 'unsafe-'),'no unsafe inline/eval permissions');
echo "PASS: $checks analytics configuration/privacy checks\n";
