<?php
declare(strict_types=1);

/**
 * Gyankul Occult World - Google Sheets API v4 Lead Sync
 *
 * Appends every new stored lead to a Google Sheet using the official
 * Google Sheets API v4 (OAuth2 Service Account JWT signed with OpenSSL RS256),
 * with zero Composer/vendor dependencies required on Hostinger shared hosting.
 * Falls back to Google Apps Script Webhook if GOOGLE_SHEET_WEBHOOK_URL is configured.
 */

function gow_base64url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

/**
 * Load Google Service Account credentials from inline constants or JSON key file.
 *
 * @return array{client_email:string, private_key:string}|null
 */
function gow_load_google_service_account(): ?array
{
    $clientEmail = defined('GOOGLE_CLIENT_EMAIL') ? trim((string) GOOGLE_CLIENT_EMAIL) : '';
    $privateKey  = defined('GOOGLE_PRIVATE_KEY') ? trim((string) GOOGLE_PRIVATE_KEY) : '';

    if ($clientEmail !== '' && $privateKey !== '') {
        return [
            'client_email' => $clientEmail,
            'private_key'  => str_replace('\n', "\n", $privateKey),
        ];
    }

    $jsonPath = defined('GOOGLE_SERVICE_ACCOUNT_JSON') ? (string) GOOGLE_SERVICE_ACCOUNT_JSON : '';
    if ($jsonPath !== '' && is_file($jsonPath) && is_readable($jsonPath)) {
        $raw = file_get_contents($jsonPath);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded) && !empty($decoded['client_email']) && !empty($decoded['private_key'])) {
            return [
                'client_email' => trim((string) $decoded['client_email']),
                'private_key'  => (string) $decoded['private_key'],
            ];
        }
    }

    return null;
}

/**
 * Obtain a short-lived Google OAuth2 access token using a Service Account JWT assertion.
 */
function gow_fetch_google_sheets_access_token(array $serviceAccount): ?string
{
    if (!function_exists('openssl_sign') || !function_exists('curl_init')) {
        error_log('GOW Google Sheets API requires PHP openssl and curl extensions.');
        return null;
    }

    $now = time();
    $header = gow_base64url_encode((string) json_encode([
        'alg' => 'RS256',
        'typ' => 'JWT',
    ]));
    $claims = gow_base64url_encode((string) json_encode([
        'iss'   => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/spreadsheets',
        'aud'   => 'https://oauth2.googleapis.com/token',
        'iat'   => $now,
        'exp'   => $now + 3600,
    ], JSON_UNESCAPED_SLASHES));

    $signingInput = $header . '.' . $claims;
    $signature = '';
    if (!openssl_sign($signingInput, $signature, $serviceAccount['private_key'], OPENSSL_ALGO_SHA256)) {
        error_log('GOW Google Sheets API JWT signing failed. Verify service account private_key.');
        return null;
    }

    $jwt = $signingInput . '.' . gow_base64url_encode($signature);

    $ch = curl_init('https://oauth2.googleapis.com/token');
    if ($ch === false) {
        return null;
    }

    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 2,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr !== '' || $httpCode < 200 || $httpCode >= 300 || !is_string($response)) {
        error_log('GOW Google OAuth token request failed (HTTP ' . $httpCode . '): ' . $curlErr);
        return null;
    }

    $decoded = json_decode($response, true);
    if (!is_array($decoded) || empty($decoded['access_token'])) {
        error_log('GOW Google OAuth response missing access_token.');
        return null;
    }

    return (string) $decoded['access_token'];
}

/**
 * Append a new lead row directly via Google Sheets API v4 (spreadsheets.values.append).
 */
function gow_append_row_via_sheets_api(array $leadData): bool
{
    $spreadsheetId = defined('GOOGLE_SHEET_ID') ? trim((string) GOOGLE_SHEET_ID) : '';
    if ($spreadsheetId === '') {
        return false;
    }

    $serviceAccount = gow_load_google_service_account();
    if ($serviceAccount === null) {
        return false;
    }

    $accessToken = gow_fetch_google_sheets_access_token($serviceAccount);
    if ($accessToken === null) {
        return false;
    }

    $range = defined('GOOGLE_SHEET_RANGE') && trim((string) GOOGLE_SHEET_RANGE) !== ''
        ? trim((string) GOOGLE_SHEET_RANGE)
        : 'Sheet1!A:Q';

    $sheetTab = explode('!', $range)[0] ?: 'Sheet1';
    $rowsToAppend = [];

    // Check if header row exists in row 1; if blank, insert headers automatically before the first lead row
    $headerCheckUrl = sprintf(
        'https://sheets.googleapis.com/v4/spreadsheets/%s/values/%s',
        rawurlencode($spreadsheetId),
        rawurlencode($sheetTab . '!A1:Q1')
    );

    $chGet = curl_init($headerCheckUrl);
    if ($chGet !== false) {
        curl_setopt_array($chGet, [
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,
            CURLOPT_CONNECTTIMEOUT => 2,
        ]);
        $getResp = curl_exec($chGet);
        $getCode = (int) curl_getinfo($chGet, CURLINFO_HTTP_CODE);
        curl_close($chGet);

        if ($getCode === 200 && is_string($getResp)) {
            $getJson = json_decode($getResp, true);
            if (empty($getJson['values'])) {
                $rowsToAppend[] = [
                    'Timestamp',
                    'Lead Ref',
                    'Full Name',
                    'WhatsApp Number',
                    'City',
                    'Email ID',
                    'Lead Source',
                    'Course',
                    'Course Fee (INR)',
                    'UTM Source',
                    'UTM Medium',
                    'UTM Campaign',
                    'UTM Content',
                    'UTM Term',
                    'fbclid',
                    'Landing URL',
                    'Join Reason',
                ];
            }
        }
    }

    $rowsToAppend[] = [
        date('Y-m-d H:i:s'),
        (string) ($leadData['lead_ref'] ?? ''),
        (string) ($leadData['full_name'] ?? ''),
        (string) ($leadData['whatsapp_number'] ?? ''),
        (string) ($leadData['city'] ?? ''),
        (string) ($leadData['email'] ?? ''),
        (string) ($leadData['lead_source'] ?? 'cta_modal'),
        COURSE_FULL_TITLE,
        (int) COURSE_PRICE,
        (string) ($leadData['utm_source'] ?? ''),
        (string) ($leadData['utm_medium'] ?? ''),
        (string) ($leadData['utm_campaign'] ?? ''),
        (string) ($leadData['utm_content'] ?? ''),
        (string) ($leadData['utm_term'] ?? ''),
        (string) ($leadData['fbclid'] ?? ''),
        (string) ($leadData['landing_url'] ?? ''),
        (string) ($leadData['join_reason'] ?? ''),
    ];

    $appendUrl = sprintf(
        'https://sheets.googleapis.com/v4/spreadsheets/%s/values/%s:append?valueInputOption=RAW&insertDataOption=INSERT_ROWS',
        rawurlencode($spreadsheetId),
        rawurlencode($range)
    );

    $body = json_encode([
        'majorDimension' => 'ROWS',
        'values'         => $rowsToAppend,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if ($body === false) {
        return false;
    }

    $chPost = curl_init($appendUrl);
    if ($chPost === false) {
        return false;
    }

    curl_setopt_array($chPost, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_CONNECTTIMEOUT => 2,
    ]);

    $response = curl_exec($chPost);
    $httpCode = (int) curl_getinfo($chPost, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($chPost);
    curl_close($chPost);

    if ($curlErr !== '' || $httpCode < 200 || $httpCode >= 300) {
        error_log('GOW Google Sheets API append failed (HTTP ' . $httpCode . '): ' . ($curlErr ?: (string) $response));
        return false;
    }

    return true;
}

/**
 * Fallback webhook sync via Google Apps Script Web App URL.
 */
function gow_sync_lead_via_webhook(array $leadData): bool
{
    if (!defined('GOOGLE_SHEET_WEBHOOK_URL') || GOOGLE_SHEET_WEBHOOK_URL === '') {
        return false;
    }

    $webhookUrl = trim((string) GOOGLE_SHEET_WEBHOOK_URL);
    if (!filter_var($webhookUrl, FILTER_VALIDATE_URL) || !str_starts_with(strtolower($webhookUrl), 'https://')) {
        return false;
    }

    if (!function_exists('curl_init')) {
        return false;
    }

    $payload = json_encode([
        'timestamp'       => date('Y-m-d H:i:s'),
        'lead_ref'        => (string) ($leadData['lead_ref'] ?? ''),
        'full_name'       => (string) ($leadData['full_name'] ?? ''),
        'whatsapp_number' => (string) ($leadData['whatsapp_number'] ?? ''),
        'city'            => (string) ($leadData['city'] ?? ''),
        'email'           => (string) ($leadData['email'] ?? ''),
        'lead_source'     => (string) ($leadData['lead_source'] ?? 'cta_modal'),
        'course_name'     => COURSE_FULL_TITLE,
        'amount_inr'      => COURSE_PRICE,
        'utm_source'      => (string) ($leadData['utm_source'] ?? ''),
        'utm_medium'      => (string) ($leadData['utm_medium'] ?? ''),
        'utm_campaign'    => (string) ($leadData['utm_campaign'] ?? ''),
        'utm_content'     => (string) ($leadData['utm_content'] ?? ''),
        'utm_term'        => (string) ($leadData['utm_term'] ?? ''),
        'fbclid'          => (string) ($leadData['fbclid'] ?? ''),
        'landing_url'     => (string) ($leadData['landing_url'] ?? ''),
        'join_reason'     => (string) ($leadData['join_reason'] ?? ''),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if ($payload === false) {
        return false;
    }

    $ch = curl_init($webhookUrl);
    if ($ch === false) {
        return false;
    }

    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 3,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 2,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr !== '' || $httpCode < 200 || $httpCode >= 400) {
        error_log('GOW Google Sheet webhook sync failed (HTTP ' . $httpCode . '): ' . $curlErr);
        return false;
    }

    $decoded = is_string($response) ? json_decode($response, true) : null;
    if (is_array($decoded) && isset($decoded['ok'])) {
        return (bool) $decoded['ok'];
    }

    return true;
}

/**
 * Sync lead data to Google Sheets (prefers official Google Sheets API v4, falls back to webhook).
 */
function gow_sync_lead_to_google_sheet(array $leadData): bool
{
    if (defined('GOOGLE_SHEET_ID') && trim((string) GOOGLE_SHEET_ID) !== '') {
        if (gow_append_row_via_sheets_api($leadData)) {
            return true;
        }
    }

    return gow_sync_lead_via_webhook($leadData);
}
