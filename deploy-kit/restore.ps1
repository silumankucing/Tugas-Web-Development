<#
.SYNOPSIS
    Memulihkan database dan gambar dari paket deploy ke instalasi Laravel tujuan.

.DESCRIPTION
    1. Menyalin database.sqlite ke <tujuan>/database/ (file lama dicadangkan).
    2. Mengekstrak media-public.zip ke <tujuan>/storage/app/public/.
    3. Membuat symlink public/storage bila belum ada (php artisan storage:link).
    Skrip tidak pernah menghapus data proyek; penimpaan hanya bila memakai -Force.

.PARAMETER Target
    Folder akar proyek Laravel di perangkat baru. Default: folder induk paket ini.

.PARAMETER Force
    Timpa database.sqlite yang sudah ada (file lama tetap dicadangkan menjadi .bak).

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File .\deploy-kit\restore.ps1 -Target . -Force
#>
[CmdletBinding()]
param(
    [string]$Target = (Join-Path $PSScriptRoot '..'),
    [switch]$Force
)

$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'

$kit = $PSScriptRoot

if (-not (Test-Path -LiteralPath $Target)) {
    throw "Folder tujuan tidak ditemukan: $Target"
}

$root = (Resolve-Path -LiteralPath $Target).Path

if (-not (Test-Path -LiteralPath (Join-Path $root 'artisan'))) {
    throw "Folder tujuan bukan proyek Laravel (artisan tidak ditemukan): $root"
}

Write-Host "Proyek tujuan : $root" -ForegroundColor Cyan
Write-Host "Paket deploy  : $kit" -ForegroundColor Cyan
Write-Host ''

# 1. Database SQLite
$dbSource = Join-Path $kit 'database.sqlite'
$dbDir = Join-Path $root 'database'
$dbTarget = Join-Path $dbDir 'database.sqlite'

if (Test-Path -LiteralPath $dbSource) {
    New-Item -ItemType Directory -Force -Path $dbDir | Out-Null

    if ((Test-Path -LiteralPath $dbTarget) -and -not $Force) {
        Write-Warning 'database.sqlite sudah ada di tujuan — dilewati. Gunakan -Force untuk menimpa.'
    }
    else {
        if (Test-Path -LiteralPath $dbTarget) {
            Copy-Item -LiteralPath $dbTarget -Destination ($dbTarget + '.bak') -Force
            Write-Host "Database lama dicadangkan: $dbTarget.bak" -ForegroundColor DarkYellow
        }

        Copy-Item -LiteralPath $dbSource -Destination $dbTarget -Force
        Write-Host 'Database SQLite dipulihkan.' -ForegroundColor Green
    }
}
else {
    Write-Warning 'database.sqlite tidak ada di paket — impor personal_branding.sql secara manual.'
}

# 2. Media (gambar portofolio & sampul blog)
$mediaZip = Join-Path $kit 'media-public.zip'
$mediaTarget = Join-Path $root 'storage\app\public'

if (Test-Path -LiteralPath $mediaZip) {
    New-Item -ItemType Directory -Force -Path $mediaTarget | Out-Null
    Expand-Archive -LiteralPath $mediaZip -DestinationPath $mediaTarget -Force

    $jumlah = (Get-ChildItem -LiteralPath $mediaTarget -Recurse -File).Count
    Write-Host "Gambar diekstrak ke storage/app/public ($jumlah berkas)." -ForegroundColor Green
}
else {
    Write-Warning 'media-public.zip tidak ditemukan — gambar tidak dipulihkan.'
}

# 3. Symlink public/storage
$link = Join-Path $root 'public\storage'

if (Test-Path -LiteralPath $link) {
    Write-Host 'public/storage sudah tersedia.' -ForegroundColor Green
}
else {
    $php = $null

    try { $php = (Get-Command php -ErrorAction Stop).Source } catch { }

    if (-not $php -and (Test-Path -LiteralPath 'C:\Server\php\php.exe')) {
        $php = 'C:\Server\php\php.exe'
    }

    if ($php) {
        Push-Location -LiteralPath $root

        try { & $php artisan storage:link } finally { Pop-Location }
    }
    else {
        Write-Warning 'PHP tidak ditemukan di PATH. Jalankan manual: php artisan storage:link'
    }
}

Write-Host ''
Write-Host 'Langkah berikutnya:' -ForegroundColor Cyan
Write-Host '  1. composer install --no-dev --optimize-autoloader'
Write-Host '  2. Copy-Item .env.example .env ; php artisan key:generate'
Write-Host '     (atau salin .env dari perangkat lama agar APP_KEY sama)'
Write-Host '  3. php artisan optimize:clear'
Write-Host '  4. php artisan serve   ->  http://127.0.0.1:8000'
