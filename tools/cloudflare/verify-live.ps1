param([string]$BaseUrl = 'https://www.onzil.workers.dev')
$ErrorActionPreference = 'Stop'
$checks = 0
function Check([bool]$OK, [string]$Label) {
    if (!$OK) { throw "Failed: $Label" }
    $script:checks++
}
function Fetch([string]$Path) {
    Invoke-WebRequest ($BaseUrl + $Path) -SkipHttpErrorCheck -TimeoutSec 25
}
foreach ($path in @('/','/materials-and-services','/transport-and-equipment','/about-us','/faqs','/contact','/privacy')) {
    $r = Fetch $path
    Check ($r.StatusCode -eq 200) "Page $path"
    Check (($r.Headers['X-Robots-Tag'] -join ',') -match 'noindex') "Noindex $path"
    Check (!$r.Content.Contains('localhost')) "Public URLs $path"
    Check ($r.Content.Contains('<link rel="canonical" href="' + $BaseUrl + $path + '">')) "Canonical URL $path"
}
foreach ($path in @('/assets/styles/site.css','/assets/scripts/site.js','/assets/scripts/enquiry.js','/sitemap.xml')) {
    Check ((Fetch $path).StatusCode -eq 200) "Asset $path"
}
foreach ($id in @('sand-ballast','murram-foundation-stones','machine-cut-stones','building-bricks','transport-tippers','excavation-loading','mixer-vibrator','formwork','supply-delivery')) {
    $r = Fetch ('/contact?service=' + $id)
    Check ($r.StatusCode -eq 200 -and $r.Content -match '<textarea[^>]*>I am interested in: ') "Service prefill $id"
}
foreach ($path in @('/.env','/app/bootstrap.php','/storage/','/_pages/contact.html','/gallery','/missing')) {
    Check ((Fetch $path).StatusCode -eq 404) "Protected or absent $path"
}
Check ((Fetch '/robots.txt').Content -match 'Disallow: /') 'Preview robots'
$body = @{name='Deployment Check';phone='0716 519-223';email='';message='Verification only <keep> & retain'}
foreach ($accept in @('application/json','text/html')) {
    $r = Invoke-WebRequest ($BaseUrl + '/contact') -Method Post -Body $body -Headers @{Accept=$accept} -SkipHttpErrorCheck -TimeoutSec 25
    Check ($r.StatusCode -eq 503) "No email acceptance $accept"
    if ($accept -eq 'application/json') {
        Check (($r.Content | ConvertFrom-Json).ok -eq $false) 'Truthful JSON failure'
    } else {
        Check ($r.Content.Contains('Verification only &lt;keep&gt; &amp; retain')) 'Message preserved safely'
        Check ($r.Content.Contains('value="0716 519-223"')) 'Phone preserved'
        Check ($r.Content.Contains('value="Deployment Check"')) 'Name preserved'
        Check ($r.Content.Contains('My%20name%20is%20Deployment%20Check')) 'WhatsApp draft'
    }
}
$body.phone='invalid'
$r = Invoke-WebRequest ($BaseUrl + '/contact') -Method Post -Body $body -Headers @{Accept='application/json'} -SkipHttpErrorCheck -TimeoutSec 25
Check ($r.StatusCode -eq 422 -and ($r.Content | ConvertFrom-Json).errors.phone) 'Invalid phone rejected'
$old = Invoke-WebRequest 'https://onzil-staging.onzil.workers.dev' -SkipHttpErrorCheck -TimeoutSec 25
Check ($old.StatusCode -eq 200) 'Existing staging remains reachable'
Write-Output "PASS: $checks live Cloudflare checks."
