<?php
declare(strict_types=1);

/**
 * API: Razorpay Server-Side Payment Webhook
 * - Verifies X-Razorpay-Signature using HMAC SHA-256 and RAZORPAY_WEBHOOK_SECRET
 * - Rejects unauthenticated/unsigned requests
 * - Marks payment verified ONLY when payment amount >= COURSE_PRICE INR and status is captured
 * - Fires server-side Meta Conversions API Purchase event with deduplication event_id
 */

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/meta-pixel.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (RAZORPAY_WEBHOOK_SECRET === '') {
    http_response_code(503);
    echo json_encode(['error' => 'Webhook secret not configured']);
    exit;
}

$rawPayload = (string) file_get_contents('php://input');
$signature  = (string) ($_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '');

if ($rawPayload === '' || $signature === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing payload or signature']);
    exit;
}

$expectedSignature = hash_hmac('sha256', $rawPayload, RAZORPAY_WEBHOOK_SECRET);
if (!hash_equals($expectedSignature, $signature)) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid webhook signature']);
    exit;
}

$data = json_decode($rawPayload, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Malformed JSON payload']);
    exit;
}

$eventType = (string) ($data['event'] ?? '');
if (!in_array($eventType, ['payment.captured', 'order.paid'], true)) {
    http_response_code(200);
    echo json_encode(['status' => 'ignored_event', 'event' => $eventType]);
    exit;
}

$paymentEntity = $data['payload']['payment']['entity'] ?? [];
$rzpPaymentId  = gow_clean_string((string) ($paymentEntity['id'] ?? ''), 120);
$amountPaise   = (int) ($paymentEntity['amount'] ?? 0);
$currency      = strtoupper((string) ($paymentEntity['currency'] ?? 'INR'));
$email         = strtolower(gow_clean_string((string) ($paymentEntity['email'] ?? ''), 190));
$contact       = gow_normalize_indian_mobile((string) ($paymentEntity['contact'] ?? '')) ?? '';
$amountInr     = gow_parse_razorpay_amount_inr($amountPaise);

if ($rzpPaymentId === '' || $currency !== COURSE_CURRENCY || $amountInr < (float) COURSE_PRICE) {
    http_response_code(422);
    echo json_encode(['error' => 'Payment details do not match expected course fee']);
    exit;
}

try {
    $pdo = gow_db();

    // Match existing lead by phone or email
    $lead = null;
    if ($contact !== '' || $email !== '') {
        $leadStmt = $pdo->prepare(
            'SELECT id, full_name, whatsapp_number, email, fbp, fbc, landing_url
             FROM leads
             WHERE (? <> "" AND whatsapp_number = ?) OR (? <> "" AND email = ?)
             ORDER BY id DESC LIMIT 1'
        );
        $leadStmt->execute([$contact, $contact, $email, $email]);
        $lead = $leadStmt->fetch() ?: null;
    }

    $leadId = $lead ? (int) $lead['id'] : null;

    // Idempotency check on transaction_id
    $txCheck = $pdo->prepare('SELECT id, verification_status, purchase_capi_sent, confirmation_ref, purchase_event_id FROM payment_confirmations WHERE transaction_id = ? LIMIT 1');
    $txCheck->execute([$rzpPaymentId]);
    $existingTx = $txCheck->fetch();

    if ($existingTx) {
        $paymentRowId = (int) $existingTx['id'];
        $confRef      = (string) $existingTx['confirmation_ref'];
        $eventId      = (string) ($existingTx['purchase_event_id'] ?: gow_generate_event_id('Purchase', $confRef));

        if ($existingTx['verification_status'] !== 'verified') {
            $upd = $pdo->prepare(
                'UPDATE payment_confirmations
                 SET verification_status = "verified",
                     verification_source = "razorpay_webhook",
                     verified_at = NOW(),
                     amount_inr = ?,
                     purchase_event_id = ?,
                     raw_webhook_payload = ?
                 WHERE id = ?'
            );
            $upd->execute([$amountInr, $eventId, $rawPayload, $paymentRowId]);
        }
    } else {
        $confRef = gow_generate_ref('PAY');
        $eventId = gow_generate_event_id('Purchase', $confRef);
        $ins = $pdo->prepare(
            'INSERT INTO payment_confirmations (
                lead_id, confirmation_ref, full_name, whatsapp_number, email,
                payment_method, transaction_id, amount_inr,
                verification_status, verification_source, verified_at,
                purchase_event_id, raw_webhook_payload
            ) VALUES (?, ?, ?, ?, ?, "razorpay", ?, ?, "verified", "razorpay_webhook", NOW(), ?, ?)'
        );
        $ins->execute([
            $leadId,
            $confRef,
            $lead['full_name'] ?? 'Razorpay Student',
            $contact !== '' ? $contact : ($lead['whatsapp_number'] ?? ''),
            $email !== '' ? $email : ($lead['email'] ?? ''),
            $rzpPaymentId,
            $amountInr,
            $eventId,
            $rawPayload,
        ]);
        $paymentRowId = (int) $pdo->lastInsertId();
    }

    if ($leadId !== null) {
        $updLead = $pdo->prepare('UPDATE leads SET payment_status = "verified", payment_verified_at = NOW() WHERE id = ?');
        $updLead->execute([$leadId]);
    }

    // Send server-side Meta Conversions API Purchase event once
    if (!$existingTx || (int) $existingTx['purchase_capi_sent'] === 0) {
        $capiSent = gow_send_capi_event(
            'Purchase',
            $eventId,
            [
                'full_name'  => $lead['full_name'] ?? '',
                'phone'      => $contact !== '' ? $contact : ($lead['whatsapp_number'] ?? ''),
                'email'      => $email !== '' ? $email : ($lead['email'] ?? ''),
                'fbp'        => $lead['fbp'] ?? '',
                'fbc'        => $lead['fbc'] ?? '',
                'source_url' => $lead['landing_url'] ?? CANONICAL_URL,
            ],
            [
                'content_name' => COURSE_NAME,
                'content_type' => 'product',
                'value'        => $amountInr,
                'currency'     => COURSE_CURRENCY,
            ],
            $leadId,
            $paymentRowId
        );

        if ($capiSent) {
            $flag = $pdo->prepare('UPDATE payment_confirmations SET purchase_capi_sent = 1 WHERE id = ?');
            $flag->execute([$paymentRowId]);
        }
    }

    http_response_code(200);
    echo json_encode(['status' => 'verified', 'confirmation_ref' => $confRef]);
} catch (Throwable $e) {
    error_log('GOW webhook error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}
