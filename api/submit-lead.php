<?php
declare(strict_types=1);

/**
 * API: Submit Streamlined 4-Field Lead (Root /api/submit-lead.php)
 * Fields: Full Name, WhatsApp Mobile Number, City, Email ID
 *
 * Implements:
 * - CSRF verification, honeypot anti-spam trap & session rate limiting
 * - Strict input sanitization & Indian 10-digit mobile validation
 * - Parameterized PDO MySQL storage (insert & duplicate update)
 * - Automatic Google Sheets API v4 lead sync (with google_sheet_synced flag update)
 * - Meta Conversions API (CAPI) Lead event dispatch
 */

$baseDir = is_dir(dirname(__DIR__) . '/public_html')
    ? dirname(__DIR__) . '/public_html'
    : dirname(__DIR__);

require_once $baseDir . '/config.php';
require_once $baseDir . '/includes/database.php';
require_once $baseDir . '/includes/functions.php';
require_once $baseDir . '/includes/meta-pixel.php';
require_once $baseDir . '/includes/google-sheets.php';

gow_start_session();

/**
 * Automatically send newly stored lead data to a Google Sheet via the Google Sheets API
 * after successful PDO database storage, and mark the record synced in MySQL.
 */
function gow_send_new_lead_to_google_sheet(array $leadData, ?PDO $pdo = null, ?int $leadId = null): bool
{
    try {
        $synced = gow_sync_lead_to_google_sheet($leadData);
        if ($synced && $pdo instanceof PDO && $leadId !== null && $leadId > 0) {
            $stmt = $pdo->prepare('UPDATE leads SET google_sheet_synced = 1 WHERE id = ?');
            $stmt->execute([$leadId]);
        }
        return $synced;
    } catch (Throwable $e) {
        error_log('GOW Google Sheets API sync error: ' . $e->getMessage());
        return false;
    }
}

$wantsJson = (
    str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') ||
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
);

$isRootMount = ($baseDir !== dirname(__DIR__));
$redirectBasePrefix = $isRootMount ? '../public_html/' : '../';

$respond = static function (int $statusCode, array $payload) use ($wantsJson, $redirectBasePrefix): void {
    if ($wantsJson) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES);
        exit;
    }

    if (!empty($payload['success']) && !empty($payload['redirect_url'])) {
        $targetUrl = (string) $payload['redirect_url'];
        if ($targetUrl === PAYMENT_URL) {
            header('Location: ' . PAYMENT_URL);
            exit;
        }
        if (in_array($targetUrl, ['thank-you.php', 'index.php'], true)) {
            header('Location: ' . $redirectBasePrefix . $targetUrl);
            exit;
        }
    }

    $_SESSION['gow_reg_error'] = $payload['message'] ?? 'Unable to submit registration.';
    header('Location: ' . $redirectBasePrefix . 'index.php');
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $respond(405, ['success' => false, 'message' => 'Method not allowed.']);
}

if (!gow_verify_csrf($_POST['csrf_token'] ?? null)) {
    $respond(403, ['success' => false, 'message' => 'Security session expired. Please reload the page and try again.']);
}

// Honeypot check (bots filling hidden website_url)
if (!empty($_POST['website_url'])) {
    $respond(200, ['success' => true, 'redirect_url' => 'thank-you.php']);
}

if (!gow_check_rate_limit('lead_submit', 12, 300)) {
    $respond(429, ['success' => false, 'message' => 'Too many submission attempts. Please wait a few minutes and try again.']);
}

$fullName   = gow_clean_string($_POST['full_name'] ?? '', 150);
$mobile     = gow_normalize_indian_mobile((string) ($_POST['whatsapp_number'] ?? ''));
$city       = gow_clean_string($_POST['city'] ?? '', 120);
$email      = strtolower(gow_clean_string($_POST['email'] ?? '', 190));
$rawSource  = (string) ($_POST['lead_source'] ?? 'cta_modal');
$leadSource = in_array($rawSource, ['cta_modal', 'inline_form', 'exit_popup'], true) ? $rawSource : 'cta_modal';
$allowedJoinReasons = gow_get_join_reason_options();
$joinReason = gow_clean_string($_POST['join_reason'] ?? '', 255);

if (mb_strlen($fullName, 'UTF-8') < 2) {
    $respond(422, ['success' => false, 'message' => 'Please enter your full name.']);
}
if ($mobile === null) {
    $respond(422, ['success' => false, 'message' => 'Please enter a valid 10-digit Indian mobile number.']);
}
if (mb_strlen($city, 'UTF-8') < 2) {
    $respond(422, ['success' => false, 'message' => 'Please enter your city.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $respond(422, ['success' => false, 'message' => 'Please enter a valid email address.']);
}
if (!in_array($joinReason, $allowedJoinReasons, true)) {
    $respond(422, ['success' => false, 'message' => 'Please select one answer for why you want to join this course.']);
}

$sessionAttr = gow_capture_attribution();
$utmSource   = gow_clean_string($_POST['utm_source'] ?? ($sessionAttr['utm_source'] ?? ''), 120);
$utmMedium   = gow_clean_string($_POST['utm_medium'] ?? ($sessionAttr['utm_medium'] ?? ''), 120);
$utmCampaign = gow_clean_string($_POST['utm_campaign'] ?? ($sessionAttr['utm_campaign'] ?? ''), 160);
$utmContent  = gow_clean_string($_POST['utm_content'] ?? ($sessionAttr['utm_content'] ?? ''), 160);
$utmTerm     = gow_clean_string($_POST['utm_term'] ?? ($sessionAttr['utm_term'] ?? ''), 160);
$fbclid      = gow_clean_string($_POST['fbclid'] ?? ($sessionAttr['fbclid'] ?? ''), 255);
$fbp         = gow_clean_string($_POST['fbp'] ?? ($sessionAttr['fbp'] ?? ''), 255);
$fbc         = gow_clean_string($_POST['fbc'] ?? ($sessionAttr['fbc'] ?? ''), 255);
$landingUrl  = gow_clean_string($sessionAttr['landing_url'] ?? CANONICAL_URL, 500);
$userAgent   = gow_clean_string($_SERVER['HTTP_USER_AGENT'] ?? '', 500);
$ipHash      = gow_ip_hash();

try {
    if (DB_USER === '' || DB_NAME === '') {
        $leadRef = gow_generate_ref('GOW');
        $leadEventId = gow_generate_event_id('Lead', $leadRef);

        $_SESSION['gow_last_lead'] = [
            'lead_id'          => 0,
            'lead_ref'         => $leadRef,
            'full_name'        => $fullName,
            'whatsapp_number'  => $mobile,
            'city'             => $city,
            'email'            => $email,
            'join_reason'      => $joinReason,
            'lead_event_id'    => $leadEventId,
            'lead_pixel_fired' => false,
        ];

        $fallbackDir = dirname(PRIVATE_UPLOAD_DIR);
        if (!is_dir($fallbackDir)) {
            @mkdir($fallbackDir, 0750, true);
        }
        $fallbackFile = rtrim($fallbackDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'leads-fallback.jsonl';
        @file_put_contents(
            $fallbackFile,
            json_encode([
                'timestamp'       => date('Y-m-d H:i:s'),
                'lead_ref'        => $leadRef,
                'full_name'       => $fullName,
                'whatsapp_number' => $mobile,
                'city'            => $city,
                'email'           => $email,
                'join_reason'     => $joinReason,
                'lead_source'     => $leadSource,
                'utm_source'      => $utmSource,
                'utm_medium'      => $utmMedium,
                'utm_campaign'    => $utmCampaign,
                'utm_content'     => $utmContent,
                'utm_term'        => $utmTerm,
                'fbclid'          => $fbclid,
                'landing_url'     => $landingUrl,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        $sheetSynced = gow_sync_lead_to_google_sheet([
            'lead_ref'        => $leadRef,
            'full_name'       => $fullName,
            'whatsapp_number' => $mobile,
            'city'            => $city,
            'email'           => $email,
            'join_reason'     => $joinReason,
            'lead_source'     => $leadSource,
            'utm_source'      => $utmSource,
            'utm_medium'      => $utmMedium,
            'utm_campaign'    => $utmCampaign,
            'utm_content'     => $utmContent,
            'utm_term'        => $utmTerm,
            'fbclid'          => $fbclid,
            'landing_url'     => $landingUrl,
        ]);

        $respond(200, [
            'success'             => true,
            'lead_ref'            => $leadRef,
            'lead_event_id'       => $leadEventId,
            'google_sheet_synced' => $sheetSynced,
            'redirect_url'        => PAYMENT_URL,
        ]);
    }

    $pdo = gow_db();

    $hasJoinReasonCol = (bool) $pdo->query("SHOW COLUMNS FROM leads LIKE 'join_reason'")->fetch();
    if (!$hasJoinReasonCol) {
        try {
            $pdo->exec('ALTER TABLE leads ADD COLUMN join_reason VARCHAR(255) NULL DEFAULT NULL AFTER lead_source');
            $hasJoinReasonCol = true;
        } catch (Throwable $alterErr) {
            error_log('GOW optional join_reason alter skipped: ' . $alterErr->getMessage());
        }
    }

    $dupStmt = $pdo->prepare(
        'SELECT id, lead_ref, payment_status, google_sheet_synced FROM leads
         WHERE (whatsapp_number = ? OR email = ?)
         ORDER BY id DESC LIMIT 1'
    );
    $dupStmt->execute([$mobile, $email]);
    $existing = $dupStmt->fetch();

    $isDuplicate = false;
    $alreadySheetSynced = false;
    if ($existing) {
        $isDuplicate = true;
        $leadId  = (int) $existing['id'];
        $leadRef = (string) $existing['lead_ref'];
        $alreadySheetSynced = ((int) ($existing['google_sheet_synced'] ?? 0) === 1);

        if ($hasJoinReasonCol) {
            $upd = $pdo->prepare(
                'UPDATE leads
                 SET full_name = ?,
                     whatsapp_number = ?,
                     city = ?,
                     email = ?,
                     join_reason = ?,
                     utm_source = COALESCE(NULLIF(?, ""), utm_source),
                     utm_medium = COALESCE(NULLIF(?, ""), utm_medium),
                     utm_campaign = COALESCE(NULLIF(?, ""), utm_campaign),
                     utm_content = COALESCE(NULLIF(?, ""), utm_content),
                     utm_term = COALESCE(NULLIF(?, ""), utm_term),
                     fbclid = COALESCE(NULLIF(?, ""), fbclid),
                     fbp = COALESCE(NULLIF(?, ""), fbp),
                     fbc = COALESCE(NULLIF(?, ""), fbc),
                     submission_count = submission_count + 1
                 WHERE id = ?'
            );
            $upd->execute([
                $fullName,
                $mobile,
                $city,
                $email,
                $joinReason,
                $utmSource,
                $utmMedium,
                $utmCampaign,
                $utmContent,
                $utmTerm,
                $fbclid,
                $fbp,
                $fbc,
                $leadId,
            ]);
        } else {
            $upd = $pdo->prepare(
                'UPDATE leads
                 SET full_name = ?,
                     whatsapp_number = ?,
                     city = ?,
                     email = ?,
                     utm_source = COALESCE(NULLIF(?, ""), utm_source),
                     utm_medium = COALESCE(NULLIF(?, ""), utm_medium),
                     utm_campaign = COALESCE(NULLIF(?, ""), utm_campaign),
                     utm_content = COALESCE(NULLIF(?, ""), utm_content),
                     utm_term = COALESCE(NULLIF(?, ""), utm_term),
                     fbclid = COALESCE(NULLIF(?, ""), fbclid),
                     fbp = COALESCE(NULLIF(?, ""), fbp),
                     fbc = COALESCE(NULLIF(?, ""), fbc),
                     submission_count = submission_count + 1
                 WHERE id = ?'
            );
            $upd->execute([
                $fullName,
                $mobile,
                $city,
                $email,
                $utmSource,
                $utmMedium,
                $utmCampaign,
                $utmContent,
                $utmTerm,
                $fbclid,
                $fbp,
                $fbc,
                $leadId,
            ]);
        }
    } else {
        $leadRef = gow_generate_ref('GOW');
        if ($hasJoinReasonCol) {
            $ins = $pdo->prepare(
                'INSERT INTO leads (
                    lead_ref, full_name, whatsapp_number, city, email, lead_source, join_reason,
                    course_name, course_fee_inr, payment_status,
                    utm_source, utm_medium, utm_campaign, utm_content, utm_term,
                    fbclid, fbp, fbc, landing_url, ip_hash, user_agent
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "unpaid", ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([
                $leadRef,
                $fullName,
                $mobile,
                $city,
                $email,
                $leadSource,
                $joinReason,
                COURSE_FULL_TITLE,
                COURSE_PRICE,
                $utmSource ?: null,
                $utmMedium ?: null,
                $utmCampaign ?: null,
                $utmContent ?: null,
                $utmTerm ?: null,
                $fbclid ?: null,
                $fbp ?: null,
                $fbc ?: null,
                $landingUrl ?: null,
                $ipHash,
                $userAgent ?: null,
            ]);
        } else {
            $ins = $pdo->prepare(
                'INSERT INTO leads (
                    lead_ref, full_name, whatsapp_number, city, email, lead_source,
                    course_name, course_fee_inr, payment_status,
                    utm_source, utm_medium, utm_campaign, utm_content, utm_term,
                    fbclid, fbp, fbc, landing_url, ip_hash, user_agent
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, "unpaid", ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([
                $leadRef,
                $fullName,
                $mobile,
                $city,
                $email,
                $leadSource,
                COURSE_FULL_TITLE,
                COURSE_PRICE,
                $utmSource ?: null,
                $utmMedium ?: null,
                $utmCampaign ?: null,
                $utmContent ?: null,
                $utmTerm ?: null,
                $fbclid ?: null,
                $fbp ?: null,
                $fbc ?: null,
                $landingUrl ?: null,
                $ipHash,
                $userAgent ?: null,
            ]);
        }
        $leadId = (int) $pdo->lastInsertId();
    }

    $leadEventId = gow_generate_event_id('Lead', $leadRef);

    $_SESSION['gow_last_lead'] = [
        'lead_id'          => $leadId,
        'lead_ref'         => $leadRef,
        'full_name'        => $fullName,
        'whatsapp_number'  => $mobile,
        'city'             => $city,
        'email'            => $email,
        'join_reason'      => $joinReason,
        'lead_event_id'    => $leadEventId,
        'lead_pixel_fired' => false,
    ];

    if (!$isDuplicate) {
        gow_send_capi_event(
            'Lead',
            $leadEventId,
            [
                'full_name'  => $fullName,
                'phone'      => $mobile,
                'email'      => $email,
                'fbp'        => $fbp,
                'fbc'        => $fbc,
                'source_url' => $landingUrl ?: CANONICAL_URL,
            ],
            [
                'content_name' => COURSE_NAME,
                'value'        => COURSE_PRICE,
                'currency'     => COURSE_CURRENCY,
            ],
            $leadId,
            null
        );
    }

    $sheetSynced = $alreadySheetSynced;
    if (!$isDuplicate || !$alreadySheetSynced) {
        $sheetSynced = gow_send_new_lead_to_google_sheet([
            'lead_ref'        => $leadRef,
            'full_name'       => $fullName,
            'whatsapp_number' => $mobile,
            'city'            => $city,
            'email'           => $email,
            'join_reason'     => $joinReason,
            'lead_source'     => $leadSource,
            'utm_source'      => $utmSource,
            'utm_medium'      => $utmMedium,
            'utm_campaign'    => $utmCampaign,
            'utm_content'     => $utmContent,
            'utm_term'        => $utmTerm,
            'fbclid'          => $fbclid,
            'landing_url'     => $landingUrl,
        ], $pdo, $leadId);
    }

    $respond(200, [
        'success'             => true,
        'lead_ref'            => $leadRef,
        'lead_event_id'       => $leadEventId,
        'google_sheet_synced' => $sheetSynced,
        'redirect_url'        => PAYMENT_URL,
    ]);
} catch (Throwable $e) {
    error_log('GOW submit-lead error: ' . $e->getMessage());
    $respond(500, [
        'success' => false,
        'message' => 'We could not save your registration right now. Please try again or contact WhatsApp support.',
    ]);
}
