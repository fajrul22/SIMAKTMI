$ftpHost = "ftp://ftpupload.net/htdocs/"
$user = "if0_42593360"
$pass = "LU5BQiPfTx"

$cred = New-Object System.Net.NetworkCredential($user, $pass)

# Function to upload file
function Upload-File ($localPath, $remoteName) {
    Write-Host "Uploading $remoteName to InfinityFree FTP..."
    $url = $ftpHost + $remoteName
    $webclient = New-Object System.Net.WebClient
    $webclient.Credentials = $cred
    try {
        $webclient.UploadFile($url, $localPath)
        Write-Host "SUCCESS: Uploaded $remoteName"
    } catch {
        Write-Host "ERROR: $_"
    }
}

Upload-File "c:\Users\User\Herd\simak\simak_htdocs.zip" "simak_htdocs.zip"
Upload-File "c:\Users\User\Herd\simak\simak_laravel_core.zip" "simak_laravel_core.zip"
