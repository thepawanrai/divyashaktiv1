<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$leadSession = $_SESSION['gow_last_lead'] ?? [];

$extraPixelEvent = [];
if (!empty($leadSession['lead_event_id']) && empty($leadSession['lead_pixel_fired'])) {
    $extraPixelEvent = [
        'name'     => 'Lead',
        'event_id' => $leadSession['lead_event_id'],
        'params'   => [
            'content_name' => COURSE_NAME,
            'value'        => COURSE_PRICE,
            'currency'     => COURSE_CURRENCY,
        ],
    ];
    $_SESSION['gow_last_lead']['lead_pixel_fired'] = true;
}

$pageTitle = 'Details Submitted - Complete Payment | ' . BRAND_NAME;
$pageDescription = 'Your registration details have been submitted. Complete your ₹' . number_format(COURSE_PRICE) . ' payment to confirm your enrolment in the ' . COURSE_NAME . '.';
$pageType = 'thank_you';
$isSubpage = true;

require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card">
      <span class="status-label status-label-info">Step 2 of 2 · Payment Pending</span>
      <h1 class="section-title">Thank You! Your Details Have Been Submitted.</h1>
      <p class="section-lead">
        Complete Your Payment to Confirm Your Enrolment. Please note that submitting your contact details reserves a registration reference only - your seat in the <?= gow_esc(COURSE_NAME) ?> is confirmed once payment of ₹<?= number_format(COURSE_PRICE) ?> is verified.
      </p>

      <?php if (!empty($leadSession['lead_ref'])): ?>
        <div class="ref-box tabular-nums">
          <span><strong>Registration Ref:</strong> <?= gow_esc($leadSession['lead_ref']) ?></span>
          <span><strong>Student:</strong> <?= gow_esc($leadSession['full_name'] ?? '') ?></span>
          <span><strong>Course Fee:</strong> ₹<?= number_format(COURSE_PRICE) ?></span>
        </div>
      <?php endif; ?>

      <div class="payment-options-stack">
        <div class="payment-option-card">
          <p class="payment-option-kicker">Option 1 · Online Gateway</p>
          <h2 class="payment-option-title">Pay Securely via Razorpay</h2>
          <p class="payment-option-text">
            Proceed to our official Razorpay payment page to complete your ₹<?= number_format(COURSE_PRICE) ?> course payment.
          </p>
          <a
            href="<?= gow_esc(PAYMENT_URL) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-primary btn-lg"
            data-track-checkout="true"
            data-payment-method="razorpay"
          >
            PAY ₹<?= number_format(COURSE_PRICE) ?> SECURELY
          </a>
        </div>

        <div class="payment-option-card">
          <p class="payment-option-kicker">Option 2 · UPI Transfer</p>
          <h2 class="payment-option-title">UPI - For Payment Only</h2>
          <div class="upi-copy-row">
            <div>
              <span class="upi-number-label">UPI Payment Number</span>
              <strong class="upi-number-value tabular-nums"><?= gow_esc(UPI_NUMBER) ?></strong>
              <span class="copy-feedback" id="upi-copy-status-ty" aria-live="polite"></span>
            </div>
            <button
              type="button"
              class="btn btn-outline-dark btn-sm"
              data-copy-value="<?= gow_esc(UPI_NUMBER) ?>"
              data-copy-target="upi-copy-status-ty"
            >
              Copy UPI Number
            </button>
          </div>
          <p class="payment-option-text" style="margin-bottom: 14px;">
            After paying ₹<?= number_format(COURSE_PRICE) ?> via Razorpay or UPI, submit your Transaction ID so our team can verify and confirm your enrolment.
          </p>
          <a href="payment-confirmation.php" class="btn btn-mahogany">SUBMIT PAYMENT REFERENCE</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
