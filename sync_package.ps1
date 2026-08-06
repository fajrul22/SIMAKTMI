$baseDir = "c:\Users\User\Herd\simak"
$pkgDir = Join-Path $baseDir "infinityfree_package"
$htdocsDir = Join-Path $pkgDir "htdocs"
$coreDir = Join-Path $pkgDir "laravel_core"

Write-Host "1. Running Vite build for production assets..."
Set-Location $baseDir
npx vite build

Write-Host "2. Syncing htdocs files..."
if (-not (Test-Path $htdocsDir)) { New-Item -ItemType Directory -Path $htdocsDir -Force }

# Remove old hot file if any
if (Test-Path "$baseDir\public\hot") { Remove-Item "$baseDir\public\hot" -Force }

# Copy public assets to htdocs
Copy-Item -Path "$baseDir\public\build" -Destination "$htdocsDir\build" -Recurse -Force
Copy-Item -Path "$baseDir\public\images" -Destination "$htdocsDir\images" -Recurse -Force
if (Test-Path "$baseDir\public\favicon.ico") { Copy-Item -Path "$baseDir\public\favicon.ico" -Destination "$htdocsDir\favicon.ico" -Force }
if (Test-Path "$baseDir\public\.htaccess") { Copy-Item -Path "$baseDir\public\.htaccess" -Destination "$htdocsDir\.htaccess" -Force }

# Ensure index.php in htdocs has flexible path handling
$indexPhpContent = @'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Flexible path detection: check parent directory OR inside htdocs
if (file_exists(__DIR__ . '/../laravel_core/vendor/autoload.php')) {
    $basePath = __DIR__ . '/../laravel_core';
} elseif (file_exists(__DIR__ . '/laravel_core/vendor/autoload.php')) {
    $basePath = __DIR__ . '/laravel_core';
} else {
    die("Error: Folder laravel_core tidak ditemukan di parent directory maupun di dalam htdocs.");
}

if (file_exists($maintenance = $basePath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $basePath . '/vendor/autoload.php';

$app = require_once $basePath . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
'@
Set-Content -Path (Join-Path $htdocsDir "index.php") -Value $indexPhpContent -Force

Write-Host "3. Syncing laravel_core files..."
if (-not (Test-Path $coreDir)) { New-Item -ItemType Directory -Path $coreDir -Force }

$foldersToCopy = @("app", "bootstrap", "config", "database", "resources", "routes", "vendor")
foreach ($folder in $foldersToCopy) {
    $src = Join-Path $baseDir $folder
    $dst = Join-Path $coreDir $folder
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination $dst -Recurse -Force
    }
}

$filesToCopy = @("artisan", "composer.json", "composer.lock", "package.json")
foreach ($file in $filesToCopy) {
    $src = Join-Path $baseDir $file
    $dst = Join-Path $coreDir $file
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination $dst -Force
    }
}

# Ensure storage directories exist in laravel_core
$dirs = @(
    "storage\app\public",
    "storage\framework\views",
    "storage\framework\sessions",
    "storage\framework\cache",
    "storage\framework\testing",
    "storage\logs"
)
foreach ($d in $dirs) {
    $targetPath = Join-Path $coreDir $d
    if (-not (Test-Path $targetPath)) {
        New-Item -ItemType Directory -Path $targetPath -Force | Out-Null
    }
    Set-Content -Path (Join-Path $targetPath ".gitignore") -Value "*`n!.gitignore" -Force
}

# Configure .env and env.txt with InfinityFree database credentials
$envContent = @'
APP_NAME="SIMAK TMI"
APP_ENV=production
APP_KEY=base64:gYbVHXKA5SPhGrbdCzgOhz4BNYwybnc/jEa02C2pJk0=
APP_DEBUG=true
APP_URL=http://simaktmi.wuaze.com

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=sql210.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_42593360_simak
DB_USERNAME=if0_42593360
DB_PASSWORD=LU5BQiPfTx

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false

CACHE_STORE=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=local
'@

Set-Content -Path (Join-Path $coreDir ".env") -Value $envContent -Force
Set-Content -Path (Join-Path $coreDir "env.txt") -Value $envContent -Force

Write-Host "4. Exporting clean MySQL database dump..."
php "$baseDir\export_mysql_dump.php"

Write-Host "5. Compressing zip archives..."
$zip1 = Join-Path $baseDir "simak_htdocs.zip"
$zip2 = Join-Path $baseDir "simak_laravel_core.zip"

if (Test-Path $zip1) { Remove-Item $zip1 -Force -ErrorAction SilentlyContinue }
if (Test-Path $zip2) { Remove-Item $zip2 -Force -ErrorAction SilentlyContinue }

Compress-Archive -Path "$htdocsDir\*" -DestinationPath $zip1 -Force
Compress-Archive -Path "$coreDir\*" -DestinationPath $zip2 -Force

Write-Host "=========================================================="
Write-Host "SUCCESS: Fresh Zip Packages & SQL Dump Created!"
Write-Host "1. $zip1"
Write-Host "2. $zip2"
Write-Host "3. $baseDir\deploy_infinityfree.sql"
Write-Host "=========================================================="
