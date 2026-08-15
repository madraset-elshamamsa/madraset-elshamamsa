[CmdletBinding()]
param(
    [switch]$SkipInstall
)

$ErrorActionPreference = 'Stop'
$repositoryRoot = Split-Path -Parent $PSScriptRoot
$pinPath = Join-Path $PSScriptRoot 'ask-zico-pin.json'
$pin = Get-Content -LiteralPath $pinPath -Raw | ConvertFrom-Json
$checkoutPath = Join-Path $repositoryRoot $pin.checkout
$checkoutParent = Split-Path -Parent $checkoutPath

if (-not (Test-Path -LiteralPath $checkoutParent)) {
    New-Item -ItemType Directory -Path $checkoutParent | Out-Null
}

$newCheckout = -not (Test-Path -LiteralPath (Join-Path $checkoutPath '.git'))
if ($newCheckout) {
    git clone --no-checkout $pin.repository $checkoutPath
    if ($LASTEXITCODE -ne 0) { throw 'Ask Zico clone failed.' }
}

if (-not $newCheckout) {
    $dirty = git -C $checkoutPath status --porcelain
    if ($LASTEXITCODE -ne 0) { throw 'Ask Zico checkout is not a valid Git repository.' }
    if ($dirty) { throw 'Ask Zico checkout has local changes; preserve or remove them before changing the pin.' }
}

git -C $checkoutPath remote set-url origin $pin.repository
git -C $checkoutPath fetch --tags origin $pin.tag
if ($LASTEXITCODE -ne 0) { throw 'Ask Zico tag fetch failed. Authenticate to the private organization repository and retry.' }

$tagCommit = (git -C $checkoutPath rev-list -n 1 $pin.tag).Trim()
if ($LASTEXITCODE -ne 0 -or $tagCommit -ne $pin.commit) {
    throw "Ask Zico tag/SHA mismatch. Expected $($pin.commit), received $tagCommit."
}

git -C $checkoutPath checkout --detach $pin.commit
if ($LASTEXITCODE -ne 0) { throw 'Ask Zico checkout failed.' }

$workerConfig = Join-Path $checkoutPath 'worker\wrangler.jsonc'
if (-not (Test-Path -LiteralPath $workerConfig)) {
    Copy-Item -LiteralPath (Join-Path $checkoutPath 'worker\wrangler.example.jsonc') -Destination $workerConfig
    Write-Host 'Created ignored worker/wrangler.jsonc from the example; replace resource IDs for real Worker development.'
}

if (-not $SkipInstall) {
    npm.cmd --prefix $checkoutPath ci
    if ($LASTEXITCODE -ne 0) { throw 'Ask Zico root dependency install failed.' }
    npm.cmd --prefix (Join-Path $checkoutPath 'worker') ci
    if ($LASTEXITCODE -ne 0) { throw 'Ask Zico Worker dependency install failed.' }
}

Write-Host "Ask Zico $($pin.tag) at $tagCommit is ready in $checkoutPath"
