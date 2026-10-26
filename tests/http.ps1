param([string]$BaseUrl = 'http://localhost/onzil')
$ErrorActionPreference = 'Stop'
$checks = 0
function Assert-Check([bool]$Ok, [string]$Label) {
    if (-not $Ok) { throw $Label }
    $script:checks++
}
foreach ($path in @('/','/materials-and-services','/transport-and-equipment','/about-us','/faqs','/contact','/privacy','/assets/styles/site.css','/assets/scripts/enquiry.js','/robots.txt','/sitemap.xml')) {
    $r=Invoke-WebRequest ($BaseUrl+$path) -SkipHttpErrorCheck
    Assert-Check ($r.StatusCode -eq 200) ("Route: "+$path)
}
foreach ($path in @('/.env','/.env.example','/.git/config','/app/config/business.php','/app/bootstrap.php','/storage/','/storage/sessions/','/tests/enquiry.php','/docs/deployment.md','/README.md','/public/.htaccess')) {
    $r=Invoke-WebRequest ($BaseUrl+$path) -SkipHttpErrorCheck
    Assert-Check ($r.StatusCode -in @(403,404)) ("Private file: "+$path)
}
foreach ($path in @('/gallery','/does-not-exist')) {
    $r=Invoke-WebRequest ($BaseUrl+$path) -SkipHttpErrorCheck
    Assert-Check ($r.StatusCode -eq 404) ("Missing route: "+$path)
}
$get=Invoke-WebRequest ($BaseUrl+'/contact?service=sand-ballast') -SessionVariable enquirySession
Assert-Check ($get.Content -match 'I am interested in: Sand and ballast') 'Service prefill'
Assert-Check ([regex]::Matches($get.Content,'<label ').Count -eq 4) 'Four visible fields'
Assert-Check (($get.Headers['Cache-Control'] -join ',') -match 'no-store') 'Private response caching'
$csrf=[regex]::Match($get.Content,'name="csrf_token" value="([^"]+)"').Groups[1].Value
$submission=[regex]::Match($get.Content,'name="submission_token" value="([^"]+)"').Groups[1].Value
$body=@{name='HTTP Test';phone='0716 519-223';email='';message='Edited message <keep> & retain';csrf_token=$csrf;submission_token=$submission}
$headers=@{Accept='application/json'}
$failed=Invoke-WebRequest ($BaseUrl+'/contact') -Method Post -Body $body -WebSession $enquirySession -Headers $headers -SkipHttpErrorCheck
$json=$failed.Content | ConvertFrom-Json
Assert-Check ($failed.StatusCode -eq 503 -and $json.ok -eq $false) 'No delivery means no success'
Assert-Check ($json.submission -eq $submission) 'Retry keeps submission token'
$html=Invoke-WebRequest ($BaseUrl+'/contact') -Method Post -Body $body -WebSession $enquirySession -Headers @{Accept='text/html'} -SkipHttpErrorCheck
Assert-Check ($html.StatusCode -eq 503 -and $html.Content -match 'Edited message &lt;keep&gt; &amp; retain') 'No-JS failure preserves message'
Assert-Check ($html.Content -match 'value="0716 519-223"') 'No-JS failure preserves phone formatting'
Assert-Check ($html.Content -match 'My%20name%20is%20HTTP%20Test') 'No-JS WhatsApp draft'
$body.phone='bad'
$invalid=Invoke-WebRequest ($BaseUrl+'/contact') -Method Post -Body $body -WebSession $enquirySession -Headers $headers -SkipHttpErrorCheck
$json=$invalid.Content | ConvertFrom-Json
Assert-Check ($invalid.StatusCode -eq 422 -and $json.errors.phone) 'Invalid phone inline error'
$body.phone='0112345678'
$body.csrf_token='invalid'
$expired=Invoke-WebRequest ($BaseUrl+'/contact') -Method Post -Body $body -WebSession $enquirySession -Headers $headers -SkipHttpErrorCheck
Assert-Check ($expired.StatusCode -eq 403) 'Bad token rejected'
$normal=Invoke-WebRequest ($BaseUrl+'/contact') -WebSession $enquirySession -Headers @{Accept='text/html'}
Assert-Check ($normal.Content -match '(?s)<textarea[^>]*>\s*</textarea>') 'Ordinary visit starts empty'
$other=Invoke-WebRequest ($BaseUrl+'/about-us') -Method Post -Body @{name='Test'} -SkipHttpErrorCheck
Assert-Check ($other.StatusCode -eq 405) 'POST restricted to contact'
Write-Output "PASS: $checks HTTP checks"
