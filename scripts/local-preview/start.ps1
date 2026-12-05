<#
.SYNOPSIS
  Lightweight local preview of the website without Docker.

.DESCRIPTION
  Runs the site with PHP's built-in server and the Vite dev server, against a
  LOCAL MySQL database only. Email, push notifications and Ask Zico are switched
  off so nothing you click reaches real users or production services.

  One-time setup: run setup-db.ps1 first (see docs/Platform/local-preview.md).

.EXAMPLE
  .\scripts\local-preview\start.ps1            # PHP + Vite, open http://localhost:8080
  .\scripts\local-preview\start.ps1 -NoVite    # PHP only, CSS/JS from the live CDN
  .\scripts\local-preview\start.ps1 -NoBrowser # do not open a browser tab
#>
param(
    [int]$Port = 8080,
    [switch]$NoVite,
    [switch]$NoBrowser,
    [string]$Database = 'shamamsa_local',
    [string]$DbUser = 'preview',
    [string]$DbPass = 'preview'
)
$ErrorActionPreference = 'Stop'

$repo = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$site = Join-Path $repo 'madraset-elshamamsa.com'
$prepend = Join-Path $PSScriptRoot 'prepend.php'
$marker = Join-Path $site '.vite-dev'

# Find PHP: PATH first, then Laragon's newest bundled PHP.
$php = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $php) {
    $php = Get-ChildItem 'C:\laragon\bin\php\*\php.exe' -ErrorAction SilentlyContinue |
        Sort-Object FullName -Descending | Select-Object -First 1 -ExpandProperty FullName
}
if (-not $php) { throw 'PHP not found. Install Laragon or add php.exe to PATH.' }

# Local database only. SECRETS_ENV_PRECEDENCE makes these win over php/secrets.php,
# which may hold production credentials. Every value must be non-empty, because
# an empty value falls back to secrets.php.
$env:SECRETS_ENV_PRECEDENCE = '1'
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_NAME = $Database
$env:DB_USER = $DbUser
$env:DB_PASS = $DbPass

# Switch off outbound services so local clicks never email, notify or bill anyone.
$env:RESEND_API_KEY = 'disabled-local-preview'
$env:ONESIGNAL_REST_API_KEY = 'disabled-local-preview'
$env:ASSISTANT_WORKER_BASE_URL = 'http://127.0.0.1:9'
$env:ASSISTANT_PROXY_TOKEN = 'disabled-local-preview'
$env:ASSISTANT_ALERT_WEBHOOK_SECRET = 'disabled-local-preview'
$env:ASSISTANT_ALERT_EMAIL_TO = 'nobody@localhost'

# Refuse to start if the local database is not reachable, instead of failing on every page.
$probe = & $php -r "mysqli_report(MYSQLI_REPORT_OFF); `$c=@mysqli_connect('127.0.0.1','$DbUser','$DbPass','$Database'); echo `$c ? 'ok' : mysqli_connect_error();"
if ($probe -ne 'ok') {
    throw "Local MySQL is not ready ($probe). Start MySQL in Laragon, or run setup-db.ps1 once."
}

# The .vite-dev marker (gitignored, empty) tells common/vite.php to load assets
# from the Vite dev server. Remember whether it was there and put it back as it was.
$hadMarker = Test-Path $marker
$vite = $null
try {
    if ($NoVite) {
        if ($hadMarker) { Remove-Item $marker -Force }
    } else {
        if (-not $hadMarker) { New-Item $marker -ItemType File | Out-Null }
        if (-not (Test-Path (Join-Path $site 'node_modules'))) {
            Push-Location $site; npm ci; Pop-Location
        }
        $vite = Start-Process -FilePath 'cmd.exe' -ArgumentList '/c', 'npm run dev' `
            -WorkingDirectory $site -PassThru -WindowStyle Minimized
    }

    Write-Host ''
    Write-Host "  Preview: http://localhost:$Port   (database: $Database on this PC)" -ForegroundColor Green
    Write-Host '  Press Ctrl+C to stop.' -ForegroundColor Green
    Write-Host ''
    if (-not $NoBrowser) { Start-Process "http://localhost:$Port/" | Out-Null }
    # Some forms use PHP mail() directly instead of Resend. Point it at Laragon's
    # Mailpit (SMTP 1025, inbox at http://localhost:8025) so nothing leaves this PC;
    # if Mailpit is not running, mail() just fails.
    & $php -d "auto_prepend_file=$prepend" -d display_errors=1 `
        -d SMTP=127.0.0.1 -d smtp_port=1025 -S "localhost:$Port" -t $site
}
finally {
    if ($vite -and -not $vite.HasExited) { & taskkill /PID $vite.Id /T /F | Out-Null }
    if ($hadMarker -and -not (Test-Path $marker)) { New-Item $marker -ItemType File | Out-Null }
    if (-not $hadMarker -and (Test-Path $marker)) { Remove-Item $marker -Force }
}
