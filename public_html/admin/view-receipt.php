<?php
declare(strict_types=1);

/**
 * Admin-Only Protected Receipt Viewer
 * Enforces admin authentication + strict directory confinement before streaming file.
 */

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

gow_require_admin();

$filename = basename((string) ($_GET['file'] ?? ''));
if ($filename === '' || !preg_match('/^rcpt_[0-9_]+_[a-f0-9]+\.(jpg|png|webp|pdf)$/i', $filename)) {
    http_response_code(404);
    exit('Receipt not found.');
}

$baseDir = realpath(PRIVATE_UPLOAD_DIR);
if ($baseDir === false) {
    http_response_code(404);
    exit('Storage directory unavailable.');
}

$targetPath = realpath($baseDir . DIRECTORY_SEPARATOR . $filename);
if ($targetPath === false || !str_starts_with($targetPath, $baseDir . DIRECTORY_SEPARATOR) || !is_file($targetPath)) {
    http_response_code(404);
    exit('Receipt file not found.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime  = (string) $finfo->file($targetPath);

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . (string) filesize($targetPath));

readfile($targetPath);
exit;
