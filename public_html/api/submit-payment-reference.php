<?php
declare(strict_types=1);

/**
 * API: Submit Manual Payment Reference / Transaction ID
 * - Marks payment as 'pending' verification
 * - Validates and stores optional receipt screenshot in non-public directory
 * - NEVER fires Purchase event on manual submission (only after admin or webhook verification)
 */

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

gow_start_session();

$failRedirect = static function (string $message): void {
    $_SESSION['gow_payment_error'] = $message;
    header('Location: ../payment-confirmation.php');
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $failRedirect('Invalid request method.');
}

if (!gow_verify_csrf($_POST['csrf_token'] ?? null)) {
    $failRedirect('Security token expired. Please reload and submit again.');
}

if (!gow_check_rate_limit('payment_ref_submit', 8, 300)) {
    $failRedirect('Too many attempts. Please wait a few minutes before trying again.');
}

$fullName      = gow_clean_string($_POST['full_name'] ?? '', 150);
$mobile        = gow_normalize_indian_mobile((string) ($_POST['whatsapp_number'] ?? ''));
$email         = strtolower(gow_clean_string($_POST['email'] ?? '', 190));
$paymentMethod = gow_clean_string($_POST['payment_method'] ?? '', 20);
$transactionId = gow_clean_string($_POST['transaction_id'] ?? '', 120);

if (mb_strlen($fullName, 'UTF-8') < 2) {
    $failRedirect('Please enter your full name.');
}
if ($mobile === null) {
    $failRedirect('Please enter a valid 10-digit Indian WhatsApp number.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $failRedirect('Please enter a valid email address.');
}
if (!in_array($paymentMethod, ['razorpay', 'upi'], true)) {
    $failRedirect('Please select a valid payment method.');
}
if (mb_strlen($transactionId, 'UTF-8') < 6) {
    $failRedirect('Please enter a valid Transaction ID or UPI Reference Number.');
}

$receiptUpload = gow_store_payment_receipt($_FILES['payment_screenshot'] ?? []);
if (!$receiptUpload['ok']) {
    $failRedirect($receiptUpload['error'] ?? 'Invalid payment screenshot upload.');
}

try {
    $pdo = gow_db();

    // Check duplicate transaction ID
    $dupStmt = $pdo->prepare(
        'SELECT confirmation_ref, verification_status FROM payment_confirmations WHERE transaction_id = ? LIMIT 1'
    );
    $dupStmt->execute([$transactionId]);
    $existingTx = $dupStmt->fetch();

    if ($existingTx) {
        $_SESSION['gow_last_payment_ref'] = (string) $existingTx['confirmation_ref'];
        if ($existingTx['verification_status'] === 'verified') {
            header('Location: ../payment-success.php?ref=' . rawurlencode((string) $existingTx['confirmation_ref']));
            exit;
        }
        header('Location: ../payment-pending.php?ref=' . rawurlencode((string) $existingTx['confirmation_ref']));
        exit;
    }

    // Match lead by WhatsApp or Email if present
    $leadStmt = $pdo->prepare(
        'SELECT id FROM leads WHERE whatsapp_number = ? OR email = ? ORDER BY id DESC LIMIT 1'
    );
    $leadStmt->execute([$mobile, $email]);
    $leadRow = $leadStmt->fetch();
    $leadId = $leadRow ? (int) $leadRow['id'] : null;

    $confRef = gow_generate_ref('PAY');

    $ins = $pdo->prepare(
        'INSERT INTO payment_confirmations (
            lead_id, confirmation_ref, full_name, whatsapp_number, email,
            payment_method, transaction_id, amount_inr,
            receipt_filename, receipt_mime, verification_status, verification_source
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending", "manual_submission")'
    );
    $ins->execute([
        $leadId,
        $confRef,
        $fullName,
        $mobile,
        $email,
        $paymentMethod,
        $transactionId,
        COURSE_PRICE,
        $receiptUpload['filename'] ?? null,
        $receiptUpload['mime'] ?? null,
    ]);

    if ($leadId !== null) {
        $updLead = $pdo->prepare('UPDATE leads SET payment_status = "pending" WHERE id = ? AND payment_status = "unpaid"');
        $updLead->execute([$leadId]);
    }

    $_SESSION['gow_last_payment_ref'] = $confRef;
    header('Location: ../payment-pending.php?ref=' . rawurlencode($confRef));
    exit;
} catch (Throwable $e) {
    error_log('GOW submit-payment-reference error: ' . $e->getMessage());
    $failRedirect('Unable to record payment reference right now. Please try again or contact WhatsApp support.');
}
