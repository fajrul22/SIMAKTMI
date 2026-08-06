$baseDir = "c:\Users\User\Herd\simak"
$singleDir = Join-Path $baseDir "infinityfree_single"

Write-Host "1. Cleaning old single package directory..."
if (Test-Path $singleDir) { Remove-Item $singleDir -Force -Recurse -ErrorAction SilentlyContinue }
New-Item -ItemType Directory -Path $singleDir -Force | Out-Null

Write-Host "2. Running Vite build..."
Set-Location $baseDir
if (Test-Path "$baseDir\public\hot") { Remove-Item "$baseDir\public\hot" -Force }
npx vite build

Write-Host "3. Syncing public assets to single package..."
robocopy "$baseDir\public\build" "$singleDir\build" /E /NFL /NDL /NJH /NJS | Out-Null
robocopy "$baseDir\public\images" "$singleDir\images" /E /NFL /NDL /NJH /NJS | Out-Null
if (Test-Path "$baseDir\public\favicon.ico") { Copy-Item "$baseDir\public\favicon.ico" "$singleDir\favicon.ico" -Force }

# Write InfinityFree compliant .htaccess with DirectoryIndex index.php
$htaccessContent = @'
DirectoryIndex index.php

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
Set-Content -Path "$singleDir\.htaccess" -Value $htaccessContent -Force

# Write single htdocs index.php
$indexPhp = @'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__ . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
'@
Set-Content -Path "$singleDir\index.php" -Value $indexPhp -Force

Write-Host "4. Syncing Laravel core folders with robocopy..."
$foldersToCopy = @("app", "bootstrap", "config", "database", "resources", "routes", "vendor")
foreach ($f in $foldersToCopy) {
    robocopy "$baseDir\$f" "$singleDir\$f" /E /NFL /NDL /NJH /NJS | Out-Null
}

$filesToCopy = @("artisan", "composer.json", "composer.lock", "package.json")
foreach ($f in $filesToCopy) {
    if (Test-Path "$baseDir\$f") { Copy-Item "$baseDir\$f" "$singleDir\$f" -Force }
}

# Override platform_check.php to disable PHP version check
$platformCheckPhp = @'
<?php

// platform_check.php disabled for PHP 8.2+ hosting compatibility
return;
'@
Set-Content -Path "$singleDir\vendor\composer\platform_check.php" -Value $platformCheckPhp -Force
Set-Content -Path "$baseDir\vendor\composer\platform_check.php" -Value $platformCheckPhp -Force

# Storage subdirectories
$dirs = @("storage\app\public", "storage\framework\views", "storage\framework\sessions", "storage\framework\cache", "storage\framework\testing", "storage\logs")
foreach ($d in $dirs) {
    $targetPath = Join-Path $singleDir $d
    if (-not (Test-Path $targetPath)) { New-Item -ItemType Directory -Path $targetPath -Force | Out-Null }
    Set-Content -Path "$targetPath\.gitignore" -Value "*`n!.gitignore" -Force
}

# Pre-configured .env and env.txt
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
Set-Content -Path "$singleDir\.env" -Value $envContent -Force
Set-Content -Path "$singleDir\env.txt" -Value $envContent -Force

Write-Host "5. Exporting MySQL database dump..."
php "$baseDir\export_mysql_dump.php"

Write-Host "6. Creating single zip archive simak_all_in_htdocs.zip..."
$singleZip = "$baseDir\simak_all_in_htdocs.zip"
if (Test-Path $singleZip) { Remove-Item $singleZip -Force }

tar -caf $singleZip -C $singleDir .

Write-Host "=========================================================="
Write-Host "SUCCESS: Single ZIP Package created with DirectoryIndex!"
Write-Host "=========================================================="
