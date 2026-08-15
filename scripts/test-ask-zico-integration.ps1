[CmdletBinding()]
param()

$ErrorActionPreference = 'Stop'
$repositoryRoot = Split-Path -Parent $PSScriptRoot

& (Join-Path $PSScriptRoot 'bootstrap-ask-zico.ps1') -SkipInstall
if ($LASTEXITCODE -ne 0) { throw 'Ask Zico bootstrap failed.' }

Push-Location $repositoryRoot
try {
    docker compose --profile ask-zico-contract up -d ask-zico-contract-stub
    if ($LASTEXITCODE -ne 0) { throw 'Ask Zico contract stub failed to start.' }

    docker compose run --rm --no-deps `
        -e ASK_ZICO_STUB_URL=http://ask-zico-contract-stub:8790 `
        -e ASK_ZICO_STUB_PROXY_TOKEN=stub-proxy-token `
        web php /var/www/html/tests/ask-zico-contract-integration.php
    if ($LASTEXITCODE -ne 0) { throw 'Madraset/Ask Zico contract integration failed.' }
} finally {
    docker compose --profile ask-zico-contract stop ask-zico-contract-stub | Out-Null
    Pop-Location
}
