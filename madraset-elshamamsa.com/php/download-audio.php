<?php
// Prevent any output before headers
ob_start();

if (isset($_GET['file']) && isset($_GET['rename'])) {
    
    // Basic security: prevent directory traversal
    $file = basename($_GET['file']);
    
    // Sanitize rename string to prevent header injection
    $rename = str_replace(array("\r", "\n", "..", "/"), '', $_GET['rename']);
    
    // Define folder: default to al7an for backward compatibility
    $folder = isset($_GET['folder']) ? basename($_GET['folder']) : 'al7an';
    
    // Define the remote URL
    $remoteFile = 'https://assets.madraset-elshamamsa.com/audio/' . $folder . '/' . $file;
    
    // Set headers to force download
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header("Content-Disposition: attachment; filename=\"$rename\"");
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    
    // Clear buffer
    ob_end_clean();
    flush();
    
    // Read the file from the remote server and output it
    if ($fp = fopen($remoteFile, 'rb')) {
        while (!feof($fp)) {
            print fread($fp, 1024 * 8); // 8KB chunks
            flush();
        }
        fclose($fp);
    }
    
    exit;
}
?>
