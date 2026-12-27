<?php
declare(strict_types=1);

/**
 * Security Helpers: Secure Sessions, CSRF Tokens, Input Validation, Safe Uploads
 */

require_once dirname(__DIR__) . '/config.php';

function gow_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['SERVER_PORT'] ?? '') === '443') ||
        (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_name('GOW_SESSID');
    session_start();
}

function gow_esc(mixed $value): string
{
    if ($value === null || is_array($value) || is_object($value)) {
        return '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function gow_csrf_token(): string
{
    gow_start_session();
    if (empty($_SESSION['gow_csrf_token'])) {
        $_SESSION['gow_csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['gow_csrf_token'];
}

function gow_verify_csrf(mixed $token): bool
{
    gow_start_session();
    if (empty($_SESSION['gow_csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals((string) $_SESSION['gow_csrf_token'], $token);
}

function gow_normalize_indian_mobile(string $input): ?string
{
    $digits = preg_replace('/\D+/', '', $input);
    if ($digits === null) {
        return null;
    }

    if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
        $digits = substr($digits, 2);
    } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
        $digits = substr($digits, 1);
    }

    if (!preg_match('/^[6-9]\d{9}$/', $digits)) {
        return null;
    }

    return $digits;
}

function gow_clean_string(mixed $input, int $maxLength = 255): string
{
    if ($input === null || is_array($input) || is_object($input)) {
        return '';
    }
    $str = trim((string) $input);
    $str = preg_replace('/[\x00-\x1F\x7F]/u', '', $str) ?? '';
    if (mb_strlen($str, 'UTF-8') > $maxLength) {
        $str = mb_substr($str, 0, $maxLength, 'UTF-8');
    }
    return $str;
}

function gow_client_ip(): string
{
    $candidates = [
        $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
        $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
        $_SERVER['REMOTE_ADDR'] ?? '',
    ];

    foreach ($candidates as $raw) {
        if ($raw === '') {
            continue;
        }
        $first = trim(explode(',', $raw)[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) {
            return $first;
        }
    }
    return '0.0.0.0';
}

function gow_ip_hash(): string
{
    return hash('sha256', gow_client_ip() . '|' . SITE_URL);
}

/**
 * Simple session-backed rate limiting for public forms and login attempts.
 */
function gow_check_rate_limit(string $bucket, int $maxAttempts = 8, int $windowSeconds = 300): bool
{
    gow_start_session();
    $now = time();
    $key = 'rate_' . $bucket;
    $attempts = $_SESSION[$key] ?? [];
    if (!is_array($attempts)) {
        $attempts = [];
    }
    $attempts = array_values(array_filter($attempts, static fn ($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds));
    if (count($attempts) >= $maxAttempts) {
        $_SESSION[$key] = $attempts;
        return false;
    }
    $attempts[] = $now;
    $_SESSION[$key] = $attempts;
    return true;
}

/**
 * Validate and securely store an uploaded payment receipt screenshot outside public web root.
 *
 * @return array{ok:bool, filename?:string, mime?:string, error?:string}
 */
function gow_store_payment_receipt(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Receipt upload failed. Please try again with a smaller file.'];
    }

    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > MAX_RECEIPT_BYTES) {
        return ['ok' => false, 'error' => 'Receipt file must be under 5 MB.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'Invalid file upload source.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($tmpPath);

    $allowed = [
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
        'application/pdf' => 'pdf',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, or PDF receipts are accepted.'];
    }

    $uploadDir = PRIVATE_UPLOAD_DIR;
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0750, true) && !is_dir($uploadDir)) {
        return ['ok' => false, 'error' => 'Server upload storage could not be initialized.'];
    }

    $safeName = 'rcpt_' . date('Ymd_His') . '_' . bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    $destPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'error' => 'Unable to save uploaded receipt securely.'];
    }

    @chmod($destPath, 0640);

    return [
        'ok'       => true,
        'filename' => $safeName,
        'mime'     => $mime,
    ];
}

function gow_is_admin_logged_in(): bool
{
    gow_start_session();
    return !empty($_SESSION['gow_admin_id']) && !empty($_SESSION['gow_admin_role']);
}

function gow_require_admin(): void
{
    if (!gow_is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
