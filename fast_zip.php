<?php

function zipFolder($source, $destination) {
    if (!extension_loaded('zip') || !file_exists($source)) {
        return false;
    }

    $zip = new ZipArchive();
    if (!$zip->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
        return false;
    }

    $source = realpath($source);
    if (is_dir($source)) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($files as $file) {
            $file = realpath($file);
            $relativePath = substr($file, strlen($source) + 1);
            $relativePath = str_replace('\\', '/', $relativePath);

            if (is_dir($file)) {
                $zip->addEmptyDir($relativePath);
            } else if (is_file($file)) {
                $zip->addFile($file, $relativePath);
            }
        }
    } else if (is_file($source)) {
        $zip->addFile($source, basename($source));
    }

    return $zip->close();
}

$baseDir = 'c:/Users/User/Herd/simak';
$htdocsDir = $baseDir . '/infinityfree_package/htdocs';
$coreDir = $baseDir . '/infinityfree_package/laravel_core';

echo "1. Creating simak_htdocs.zip with PHP ZipArchive...\n";
zipFolder($htdocsDir, $baseDir . '/simak_htdocs.zip');

echo "2. Creating simak_laravel_core.zip with PHP ZipArchive...\n";
zipFolder($coreDir, $baseDir . '/simak_laravel_core.zip');

echo "SUCCESS: Fast PHP ZipArchive completed successfully!\n";
