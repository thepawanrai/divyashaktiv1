<?php
declare(strict_types=1);

/**
 * Meta Pixel & Server-Side Conversions API (CAPI) Integration
 *
 * - Never exposes META_CAPI_ACCESS_TOKEN to client-side HTML/JS.
 * - Supports event_id deduplication between browser Pixel and server CAPI.
 * - Purchase event is ONLY emitted after verified payment status in MySQL.
 */

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';

function gow_generate_event_id(string $eventName, string $seed = ''): string
{
    return strtolower($eventName) . '_' . ($seed !== '' ? preg_replace('/[^a-zA-Z0-9_-]/', '', $seed) : bin2hex(random_bytes(8)));
}

function gow_render_meta_pixel_head(string $pageType = 'landing', array $extraEvent = []): void
{
    $pixelId = preg_replace('/[^0-9]/', '', META_PIXEL_ID);
    $pageViewEventId = gow_generate_event_id('PageView');

    $configPayload = [
        'pixelId'        => $pixelId,
        'courseName'     => COURSE_NAME,
        'coursePrice'    => COURSE_PRICE,
        'currency'       => COURSE_CURRENCY,
        'pageType'       => $pageType,
        'pageViewId'     => $pageViewEventId,
        'extraEvent'     => $extraEvent,
    ];
    ?>
    <script>
      window.GOW_TRACKING_CONFIG = <?= json_encode($configPayload, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <?php if ($pixelId !== ''): ?>
    <!-- Meta Pixel Code -->
    <script>
      !function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '<?= gow_esc($pixelId) ?>');
      fbq('track', 'PageView', {}, { eventID: '<?= gow_esc($pageViewEventId) ?>' });
      <?php if ($pageType === 'landing'): ?>
      fbq('track', 'ViewContent', {
        content_name: <?= json_encode(COURSE_NAME) ?>,
        content_category: <?= json_encode(COURSE_CATEGORY) ?>,
        content_type: 'product',
        value: <?= (int) COURSE_PRICE ?>,
        currency: <?= json_encode(COURSE_CURRENCY) ?>
      }, { eventID: <?= json_encode(gow_generate_event_id('ViewContent')) ?> });
      <?php endif; ?>
      <?php if (!empty($extraEvent['name'])): ?>
      fbq('track', <?= json_encode($extraEvent['name']) ?>, <?= json_encode($extraEvent['params'] ?? [], JSON_UNESCAPED_SLASHES) ?>, {
        eventID: <?= json_encode($extraEvent['event_id'] ?? gow_generate_event_id((string) $extraEvent['name'])) ?>
      });
      <?php endif; ?>
    </script>
    <noscript>
      <img height="1" width="1" style="display:none"
           src="https://www.facebook.com/tr?id=<?= gow_esc($pixelId) ?>&ev=PageView&noscript=1" alt="" />
    </noscript>
    <!-- End Meta Pixel Code -->
    <?php endif;
}

/**
 * Send a server-side Meta Conversions API event with SHA-256 hashed user data.
 * Logs outcome to tracking_audit_log without exposing access token.
 */
function gow_send_capi_event(
    string $eventName,
    string $eventId,
    array $userData = [],
    array $customData = [],
    ?int $leadId = null,
    ?int $paymentId = null
): bool {
    $pixelId = preg_replace('/[^0-9]/', '', META_PIXEL_ID);
    $accessToken = trim(META_CAPI_ACCESS_TOKEN);

    $logStatus = static function (string $status, ?int $httpCode = null, ?string $excerpt = null) use ($eventName, $eventId, $leadId, $paymentId): void {
        try {
            $pdo = gow_db();
            $stmt = $pdo->prepare(
                'INSERT INTO tracking_audit_log (event_name, event_id, lead_id, payment_id, status, http_code, response_excerpt)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $eventName,
                $eventId,
                $leadId,
                $paymentId,
                $status,
                $httpCode,
                $excerpt !== null ? mb_substr($excerpt, 0, 480) : null,
            ]);
        } catch (Throwable $e) {
            // Do not break user flow if audit logging fails
        }
    };

    if ($pixelId === '' || $accessToken === '') {
        $logStatus('skipped_no_token', null, 'Pixel ID or CAPI token not yet configured.');
        return false;
    }

    $hashedUser = [];
    if (!empty($userData['email'])) {
        $hashedUser['em'] = [hash('sha256', strtolower(trim((string) $userData['email'])))];
    }
    if (!empty($userData['phone'])) {
        $digits = preg_replace('/\D+/', '', (string) $userData['phone']);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }
        $hashedUser['ph'] = [hash('sha256', $digits)];
    }
    if (!empty($userData['full_name'])) {
        $parts = preg_split('/\s+/', strtolower(trim((string) $userData['full_name'])));
        if (!empty($parts[0])) {
            $hashedUser['fn'] = [hash('sha256', $parts[0])];
        }
        if (count($parts) > 1) {
            $hashedUser['ln'] = [hash('sha256', (string) end($parts))];
        }
    }
    if (!empty($userData['fbp'])) {
        $hashedUser['fbp'] = (string) $userData['fbp'];
    }
    if (!empty($userData['fbc'])) {
        $hashedUser['fbc'] = (string) $userData['fbc'];
    }
    if (!empty($_SERVER['HTTP_USER_AGENT'])) {
        $hashedUser['client_user_agent'] = (string) $_SERVER['HTTP_USER_AGENT'];
    }
    $ip = gow_client_ip();
    if ($ip !== '0.0.0.0') {
        $hashedUser['client_ip_address'] = $ip;
    }

    $payload = [
        'data' => [
            [
                'event_name'       => $eventName,
                'event_time'       => time(),
                'event_id'         => $eventId,
                'action_source'    => 'website',
                'event_source_url' => $userData['source_url'] ?? CANONICAL_URL,
                'user_data'        => $hashedUser,
                'custom_data'      => $customData,
            ],
        ],
    ];

    if (META_CAPI_TEST_EVENT_CODE !== '') {
        $payload['test_event_code'] = META_CAPI_TEST_EVENT_CODE;
    }

    if (!function_exists('curl_init')) {
        $logStatus('failed', null, 'PHP cURL extension unavailable.');
        return false;
    }

    $endpoint = sprintf(
        'https://graph.facebook.com/%s/%s/events?access_token=%s',
        META_API_VERSION,
        $pixelId,
        rawurlencode($accessToken)
    );

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT        => 6,
        CURLOPT_CONNECTTIMEOUT => 3,
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        $logStatus('failed', $httpCode ?: null, $curlErr ?: (string) $response);
        return false;
    }

    $logStatus('sent', $httpCode, (string) $response);
    return true;
}
