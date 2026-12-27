<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$pageTitle = 'Refund & Enrolment Policy | ' . BRAND_NAME;
$pageDescription = 'Refund and enrolment policy information for ' . BRAND_NAME . '.';
$pageType = 'legal';
$isSubpage = true;

require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card legal-prose">
      <span class="status-label status-label-info">Enrolment Policy</span>
      <h1 class="section-title">Refund Policy</h1>
      <p><strong>Organization:</strong> <?= gow_esc(BRAND_NAME) ?> · <strong>Course:</strong> <?= gow_esc(COURSE_FULL_TITLE) ?></p>

      <h2>1. Official Policy Notice</h2>
      <p>
        [INSERT OFFICIAL REFUND POLICY TEXT CONFIRMED BY GYANKUL OCCULT WORLD BEFORE LAUNCH.]
      </p>

      <h2>2. Duplicate or Failed Transactions</h2>
      <p>
        If an amount of ₹<?= number_format(COURSE_PRICE) ?> was debited twice or if your payment status remains pending after completing a transfer, please submit your Transaction ID through the <a href="payment-confirmation.php" style="text-decoration: underline; color: var(--accent-orange); font-weight: 600;">Payment Confirmation page</a> or contact our official WhatsApp support at +91 <?= gow_esc(WHATSAPP_NUMBER) ?> with your payment receipt for reconciliation.
      </p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
