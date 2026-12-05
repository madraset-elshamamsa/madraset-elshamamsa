<#
.SYNOPSIS
  One-time (or refresh) setup of the local preview database in Laragon's MySQL.

.DESCRIPTION
  Creates database shamamsa_local and a user 'preview' that can only reach it,
  then imports a content-only copy of the production dump (no user accounts,
  grades or applications). Never touches the production database.

  Start MySQL in Laragon before running this.

.EXAMPLE
  .\scripts\local-preview\setup-db.ps1
  .\scripts\local-preview\setup-db.ps1 -Dump .\2169291_shamamsa.anonymized.sql
#>
param(
    [string]$Dump,
    [string]$Database = 'shamamsa_local',
    [string]$RootUser = 'root',
    [string]$RootPass = ''
)
$ErrorActionPreference = 'Stop'
$repo = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path

# Prefer Laragon's client (matches its server), then any mysql on PATH.
$mysql = Get-ChildItem 'C:\laragon\bin\mysql\*\bin\mysql.exe' -ErrorAction SilentlyContinue |
    Sort-Object FullName -Descending | Select-Object -First 1 -ExpandProperty FullName
if (-not $mysql) { $mysql = (Get-Command mysql -ErrorAction SilentlyContinue).Source }
if (-not $mysql) { throw 'mysql.exe not found. Install Laragon or add MySQL to PATH.' }

# Default: build a fresh content-only dump from the latest full export.
# The full export is gitignored, so in a worktree (.worktrees\<name>) it only
# exists in the main checkout: look there too. The content-only copy is always
# written to this checkout, never next to the original.
if (-not $Dump) {
    $searchRoots = @($repo)
    $commonDir = & git -C $repo rev-parse --path-format=absolute --git-common-dir 2>$null
    if ($LASTEXITCODE -eq 0 -and $commonDir) {
        $mainRoot = Split-Path -Parent $commonDir.Trim()
        if ($mainRoot -and ($mainRoot -ne $repo)) { $searchRoots += $mainRoot }
    }
    $full = $searchRoots | ForEach-Object { Join-Path $_ '2169291_shamamsa.sql' } |
        Where-Object { Test-Path $_ } | Select-Object -First 1
    $Dump = Join-Path $repo '2169291_shamamsa.anonymized.sql'
    if ($full) {
        $python = (Get-Command python -ErrorAction SilentlyContinue).Source
        if ($python) {
            Write-Host "Making a content-only copy of $full ..."
            # The anonymizer refuses to overwrite, so replace the previous copy.
            if (Test-Path $Dump) { Remove-Item $Dump -Force }
            & $python (Join-Path $repo 'scripts\anonymize_sql_dump.py') --input $full --output $Dump
            if ($LASTEXITCODE -ne 0) { throw 'Anonymizing the dump failed.' }
        } elseif (-not (Test-Path $Dump)) {
            throw 'Python not found to anonymize the dump. Pass -Dump with a content-only dump.'
        }
    } elseif (-not (Test-Path $Dump)) {
        throw "2169291_shamamsa.sql not found in $($searchRoots -join ' or '). Pass -Dump with a content-only dump."
    }
}
if (-not (Test-Path $Dump)) { throw "Dump not found: $Dump" }

$auth = @('-h', '127.0.0.1', '-u', $RootUser)
if ($RootPass) { $auth += "-p$RootPass" }

$sql = @"
DROP DATABASE IF EXISTS ``$Database``;
CREATE DATABASE ``$Database`` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'preview'@'localhost' IDENTIFIED BY 'preview';
CREATE USER IF NOT EXISTS 'preview'@'127.0.0.1' IDENTIFIED BY 'preview';
GRANT ALL PRIVILEGES ON ``$Database``.* TO 'preview'@'localhost';
GRANT ALL PRIVILEGES ON ``$Database``.* TO 'preview'@'127.0.0.1';
FLUSH PRIVILEGES;
"@
$sql | & $mysql @auth
if ($LASTEXITCODE -ne 0) { throw "Could not create $Database. Is MySQL running in Laragon, and is the root password right (-RootPass)?" }
Write-Host "Importing $Dump into $Database ..."
# SOURCE reads the file directly, so PowerShell never re-encodes the Arabic text.
$dumpPath = (Resolve-Path $Dump).Path -replace '\\', '/'
& $mysql @auth --default-character-set=utf8mb4 $Database -e "SOURCE $dumpPath"
if ($LASTEXITCODE -ne 0) { throw 'Import failed.' }

# Safety net: the preview must not hold real accounts.
$accounts = & $mysql @auth -N -B $Database -e 'SELECT COUNT(*) FROM BasicInfo'
if ($LASTEXITCODE -eq 0 -and "$accounts".Trim() -ne '0') {
    Write-Warning "BasicInfo has $("$accounts".Trim()) rows: the dump still contains user accounts. Use a content-only dump."
}
Write-Host "Done. Run .\scripts\local-preview\start.ps1" -ForegroundColor Green
