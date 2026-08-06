$baseDir = "c:\Users\User\Herd\simak"
$pkgDir = Join-Path $baseDir "infinityfree_package"
$htdocsDir = Join-Path $pkgDir "htdocs"
$coreDir = Join-Path $pkgDir "laravel_core"

Write-Host "1. Cleaning old package directories..."
if (Test-Path $pkgDir) { Remove-Item $pkgDir -Force -Recurse -ErrorAction SilentlyContinue }
New-Item -ItemType Directory -Path $htdocsDir -Force | Out-Null
New-Item -ItemType Directory -Path $coreDir -Force | Out-Null

Write-Host "2. Running Vite build..."
Set-Location $baseDir
if (Test-Path "$baseDir\public\hot") { Remove-Item "$baseDir\public\hot" -Force }
npx vite build

Write-Host "3. Syncing htdocs..."
robocopy "$baseDir\public\build" "$htdocsDir\build" /E /NFL /NDL /NJH /NJS | Out-Null
robocopy "$baseDir\public\images" "$htdocsDir\images" /E /NFL /NDL /NJH /NJS | Out-Null
if (Test-Path "$baseDir\public\favicon.ico") { Copy-Item "$baseDir\public\favicon.ico" "$htdocsDir\favicon.ico" -Force }

# Clean InfinityFree .htaccess without forbidden Options directive
$htaccessContent = @'
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Handle X-XSRF-Token Header
    RewriteCond %{HTTP:x-xsrf-token} .
    RewriteRule .* - [E=HTTP_X_XSRF_TOKEN:%{HTTP:X-XSRF-Token}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
'@
Set-Content -Path "$htdocsDir\.htaccess" -Value $htaccessContent -Force

$indexPhp = @'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Auto-detect base path across all 3 deployment structures
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    $basePath = __DIR__;
} elseif (file_exists(__DIR__ . '/laravel_core/vendor/autoload.php')) {
    $basePath = __DIR__ . '/laravel_core';
} elseif (file_exists(__DIR__ . '/../laravel_core/vendor/autoload.php')) {
    $basePath = __DIR__ . '/../laravel_core';
} else {
    die("Error: Tidak dapat menemukan folder vendor/autoload.php. Pastikan file simak_laravel_core.zip sudah diekstrak.");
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
Set-Content -Path "$htdocsDir\index.php" -Value $indexPhp -Force

Write-Host "4. Syncing laravel_core with robocopy..."
$foldersToCopy = @("app", "bootstrap", "config", "database", "resources", "routes", "vendor")
foreach ($f in $foldersToCopy) {
    robocopy "$baseDir\$f" "$coreDir\$f" /E /NFL /NDL /NJH /NJS | Out-Null
}

$filesToCopy = @("artisan", "composer.json", "composer.lock", "package.json")
foreach ($f in $filesToCopy) {
    if (Test-Path "$baseDir\$f") { Copy-Item "$baseDir\$f" "$coreDir\$f" -Force }
}

# Override platform_check.php to disable PHP version check on hosting
$platformCheckPhp = @'
<?php

// platform_check.php disabled for PHP 8.2+ hosting compatibility
return;
'@
Set-Content -Path "$coreDir\vendor\composer\platform_check.php" -Value $platformCheckPhp -Force
Set-Content -Path "$baseDir\vendor\composer\platform_check.php" -Value $platformCheckPhp -Force

$dirs = @("storage\app\public", "storage\framework\views", "storage\framework\sessions", "storage\framework\cache", "storage\framework\testing", "storage\logs")
foreach ($d in $dirs) {
    $targetPath = Join-Path $coreDir $d
    if (-not (Test-Path $targetPath)) { New-Item -ItemType Directory -Path $targetPath -Force | Out-Null }
    Set-Content -Path "$targetPath\.gitignore" -Value "*`n!.gitignore" -Force
}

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
Set-Content -Path "$coreDir\.env" -Value $envContent -Force
Set-Content -Path "$coreDir\env.txt" -Value $envContent -Force

Write-Host "5. Exporting MySQL database dump..."
php "$baseDir\export_mysql_dump.php"

Write-Host "6. Creating zip archives with tar..."
$zip1 = "$baseDir\simak_htdocs.zip"
$zip2 = "$baseDir\simak_laravel_core.zip"

if (Test-Path $zip1) { Remove-Item $zip1 -Force }
if (Test-Path $zip2) { Remove-Item $zip2 -Force }

tar -caf $zip1 -C $htdocsDir .
tar -caf $zip2 -C $coreDir .

Write-Host "=========================================================="
Write-Host "SUCCESS: Clean packages created with InfinityFree .htaccess!"
Write-Host "=========================================================="
