<?php

$ftpHost = 'ftpupload.net';
$ftpUser = 'if0_42593360';
$ftpPass = 'LU5BQiPfTx';

echo "Connecting to $ftpHost...\n";
$conn = @ftp_connect($ftpHost, 21, 10);
if (!$conn) {
    echo "FAILED: Cannot connect to $ftpHost\n";
    exit(1);
}

echo "Logging in as $ftpUser...\n";
if (@ftp_login($conn, $ftpUser, $ftpPass)) {
    echo "SUCCESS: FTP Login successful!\n";
    ftp_pasv($conn, true);
    $nlist = ftp_nlist($conn, ".");
    echo "Root Directory List: " . implode(", ", (array)$nlist) . "\n";
} else {
    echo "FAILED: FTP Login failed.\n";
}

ftp_close($conn);
