<#
.SYNOPSIS
  Run the FieldRoutes mock with PHP's built-in server. No php.ini edits needed:
  the SQLite/mbstring extensions are loaded with -d flags.

.EXAMPLE
  ./bin/serve.ps1                      # http://127.0.0.1:8080
  ./bin/serve.ps1 -Port 9000 -Listen 0.0.0.0
  $env:MOCK_SEARCH_LIMIT = 500; ./bin/serve.ps1
#>
param(
    [int]$Port = 8080,
    [string]$Listen = "127.0.0.1",
    [string]$Php = ""
)
$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot

if (-not $Php) {
    $cmd = Get-Command php -ErrorAction SilentlyContinue
    if (-not $cmd) {
        $env:Path = [Environment]::GetEnvironmentVariable('Path', 'Machine') + ';' + [Environment]::GetEnvironmentVariable('Path', 'User')
        $cmd = Get-Command php -ErrorAction SilentlyContinue
    }
    if (-not $cmd) { throw "php.exe not found on PATH. Install PHP 8.3 NTS or pass -Php C:\path\to\php.exe" }
    $Php = $cmd.Source
}

# Load each extension only if it isn't already enabled (loading twice prints a warning).
$loaded = & $Php -m
$flags = @()
foreach ($ext in @('pdo_sqlite', 'sqlite3', 'mbstring')) {
    if (-not ($loaded -contains $ext)) { $flags += @('-d', "extension=$ext") }
}

Write-Host "mockroutes -> http://${Listen}:${Port}  (admin: /_mock)" -ForegroundColor Green
& $Php @flags -d variables_order=EGPCS -S "${Listen}:${Port}" -t (Join-Path $root 'public') (Join-Path $root 'public/index.php')
