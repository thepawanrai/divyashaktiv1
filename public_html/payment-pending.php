<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$confRef = gow_clean_string($_GET['ref'] ?? ($_SESSION['gow_last_payment_ref'] ?? ''), 40);

$pageTitle = 'Payment Verification Pending | ' . BRAND_NAME;
$pageDescription = 'Your payment reference has been received and is pending verification.';
$pageType = 'payment_pending';
$isSubpage = true;

// IMPORTANT: Purchase event is NEVER fired on payment-pending.php.
require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card">
      <span class="status-label status-label-pending">Status: Pending Verification</span>
      <h1 class="section-title">Payment Reference Received</h1>
      <p class="section-lead">
        Thank you for submitting your payment details for the <?= gow_esc(COURSE_FULL_TITLE) ?>. Our verification team is checking your transaction against our bank/Razorpay records.
      </p>

      <?php if ($confRef !== ''): ?>
        <div class="ref-box tabular-nums">
          <span><strong>Confirmation Reference:</strong> <?= gow_esc($confRef) ?></span>
          <span><strong>Course Fee:</strong> ₹<?= number_format(COURSE_PRICE) ?></span>
        </div>
      <?php endif; ?>

      <p style="color: var(--ink-muted); margin-bottom: 24px;">
        Your enrolment will be confirmed only after successful verification of your ₹<?= number_format(COURSE_PRICE) ?> payment. Once verified, you will receive your batch joining details on WhatsApp and email. For assistance, message our official WhatsApp support at <strong>+91 <?= gow_esc(WHATSAPP_NUMBER) ?></strong> with your reference ID.
      </p>

      <div style="display: flex; flex-wrap: wrap; gap: 12px;">
        <a href="https://wa.me/91<?= gow_esc(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">WhatsApp Support</a>
        <a href="index.php" class="btn btn-outline-dark">Return to Course Page</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
