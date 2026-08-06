$baseDir = "c:\Users\User\Herd\simak"
$pkgDir = Join-Path $baseDir "infinityfree_package"
$htdocsDir = Join-Path $pkgDir "htdocs"
$coreDir = Join-Path $pkgDir "laravel_core"

# Ensure storage directories exist with placeholder .gitignore files
$dirs = @(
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

$zip1 = Join-Path $baseDir "simak_htdocs.zip"
$zip2 = Join-Path $baseDir "simak_laravel_core.zip"

if (Test-Path $zip1) { Remove-Item $zip1 -Force -ErrorAction SilentlyContinue }
if (Test-Path $zip2) { Remove-Item $zip2 -Force -ErrorAction SilentlyContinue }

Write-Host "Creating simak_htdocs.zip..."
Compress-Archive -Path "$htdocsDir\*" -DestinationPath $zip1 -Force

Write-Host "Creating simak_laravel_core.zip..."
Compress-Archive -Path "$coreDir\*" -DestinationPath $zip2 -Force

Write-Host "SUCCESS: Zip packages created successfully!"
