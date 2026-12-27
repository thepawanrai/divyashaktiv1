<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();

$confRef = gow_clean_string($_GET['ref'] ?? ($_SESSION['gow_last_payment_ref'] ?? ''), 40);
$verifiedPayment = null;

if ($confRef !== '') {
    try {
        $pdo = gow_db();
        $stmt = $pdo->prepare(
            'SELECT id, confirmation_ref, full_name, email, whatsapp_number, amount_inr, transaction_id, verification_status, purchase_event_id, purchase_pixel_fired, verified_at
             FROM payment_confirmations
             WHERE confirmation_ref = ?
             LIMIT 1'
        );
        $stmt->execute([$confRef]);
        $row = $stmt->fetch();
        if ($row && $row['verification_status'] === 'verified') {
            $verifiedPayment = $row;
        }
    } catch (Throwable $e) {
        $verifiedPayment = null;
    }
}

// If not verified in database, never expose Purchase event or fake success state
if ($verifiedPayment === null) {
    header('Location: payment-pending.php' . ($confRef !== '' ? '?ref=' . rawurlencode($confRef) : ''));
    exit;
}

$extraPixelEvent = [];
if ((int) $verifiedPayment['purchase_pixel_fired'] === 0) {
    $eventId = $verifiedPayment['purchase_event_id'] ?: gow_generate_event_id('Purchase', (string) $verifiedPayment['confirmation_ref']);
    $extraPixelEvent = [
        'name'     => 'Purchase',
        'event_id' => $eventId,
        'params'   => [
            'content_name' => COURSE_NAME,
            'content_type' => 'product',
            'value'        => (float) $verifiedPayment['amount_inr'],
            'currency'     => COURSE_CURRENCY,
        ],
    ];

    try {
        $pdo = gow_db();
        $upd = $pdo->prepare('UPDATE payment_confirmations SET purchase_pixel_fired = 1, purchase_event_id = ? WHERE id = ?');
        $upd->execute([$eventId, (int) $verifiedPayment['id']]);
    } catch (Throwable $e) {
        // Ignore non-fatal flag update failure
    }
}

$pageTitle = 'Enrolment Confirmed | ' . BRAND_NAME;
$pageDescription = 'Your payment has been verified and your enrolment in the ' . COURSE_NAME . ' is confirmed.';
$pageType = 'payment_success';
$isSubpage = true;

require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card">
      <span class="status-label status-label-success">Payment Verified · Enrolment Confirmed</span>
      <h1 class="section-title">Welcome to the <?= gow_esc(COURSE_NAME) ?></h1>
      <p class="section-lead">
        Your payment of ₹<?= number_format((float) $verifiedPayment['amount_inr']) ?> has been verified. Your seat in the upcoming batch starting <?= gow_esc(COURSE_START_DATE_DISPLAY) ?> at <?= gow_esc(COURSE_TIME) ?> (<?= gow_esc(COURSE_TIMEZONE) ?>) is confirmed.
      </p>

      <div class="ref-box tabular-nums">
        <span><strong>Confirmation Ref:</strong> <?= gow_esc($verifiedPayment['confirmation_ref']) ?></span>
        <span><strong>Transaction ID:</strong> <?= gow_esc($verifiedPayment['transaction_id']) ?></span>
        <span><strong>Student:</strong> <?= gow_esc($verifiedPayment['full_name']) ?></span>
      </div>

      <p style="color: var(--ink-muted); margin-bottom: 24px;">
        Joining instructions, PDF study material access, and live session links will be delivered to your WhatsApp (+91 <?= gow_esc($verifiedPayment['whatsapp_number']) ?>) and email (<?= gow_esc($verifiedPayment['email']) ?>) ahead of the batch start date.
      </p>

      <div style="display: flex; flex-wrap: wrap; gap: 12px;">
        <a href="https://wa.me/91<?= gow_esc(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Contact Support on WhatsApp</a>
        <a href="index.php" class="btn btn-outline-dark">Back to Course Page</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
