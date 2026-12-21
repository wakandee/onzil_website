param(
    [string]$XamppRoot = 'D:\Xampp',
    [string]$SiteRoot = '',
    [switch]$Serve
)
$ErrorActionPreference = 'Stop'
$workspaceRoot = (Resolve-Path -LiteralPath (Split-Path (Split-Path $PSScriptRoot -Parent) -Parent)).Path
$projectRoot = if ($SiteRoot) { (Resolve-Path -LiteralPath $SiteRoot).Path } else { $workspaceRoot }
$resolvedXampp = (Resolve-Path -LiteralPath $XamppRoot).Path
$apache = Join-Path $resolvedXampp 'apache\bin\httpd.exe'
if (!(Test-Path -LiteralPath $apache -PathType Leaf)) { throw 'XAMPP Apache executable not found.' }
$template = Get-Content -LiteralPath (Join-Path $workspaceRoot 'tests\fixtures\apache-seo.conf.template') -Raw
$unixProject = $projectRoot.Replace('\','/')
$unixParent = (Split-Path $projectRoot -Parent).Replace('\','/')
$unixXampp = $resolvedXampp.Replace('\','/')
foreach ($value in @($unixProject,$unixParent,$unixXampp)) {
    if ($value.Contains('"') -or $value.Contains("`n") -or $value.Contains("`r")) { throw 'Preview paths must be single-line paths without quotation marks.' }
}
$basePath = '/' + (Split-Path $projectRoot -Leaf)
$configuration = $template.Replace('@@REPO@@',$unixProject).Replace('@@PARENT@@',$unixParent).Replace('@@XAMPP@@',$unixXampp).Replace('@@BASE@@',$basePath)
$previewDirectory = Join-Path $projectRoot 'storage\apache-seo'
New-Item -ItemType Directory -Path $previewDirectory -Force | Out-Null
$configurationPath = Join-Path $previewDirectory 'httpd.conf'
[System.IO.File]::WriteAllText($configurationPath,$configuration,[System.Text.UTF8Encoding]::new($false))
& $apache -t -f $configurationPath
if ($LASTEXITCODE -ne 0) { throw 'Preview Apache configuration failed validation.' }
Write-Output ('Subdirectory preview: http://127.0.0.1:8130' + $basePath)
Write-Output 'Public-root preview: http://127.0.0.1:8131'
Write-Output 'Production-policy test listener: http://127.0.0.1:8132 (loopback only)'
Write-Output 'Analytics test listener: http://127.0.0.1:8133 (Google requests must be intercepted)'
Write-Output 'Release-root fallback preview: http://127.0.0.1:8134'
if ($Serve) { & $apache -f $configurationPath -DFOREGROUND }
