<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$csrfToken   = gow_csrf_token();
$leadSession = $_SESSION['gow_last_lead'] ?? [];
$errorMsg    = $_SESSION['gow_payment_error'] ?? '';
unset($_SESSION['gow_payment_error']);

$pageTitle = 'Payment Confirmation | ' . BRAND_NAME;
$pageDescription = 'Submit your Transaction ID or UPI reference number for verification of your ' . COURSE_NAME . ' enrolment.';
$pageType = 'payment_confirmation';
$isSubpage = true;

require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card">
      <span class="status-label status-label-info">Payment Verification</span>
      <h1 class="section-title">Submit Your Payment Reference</h1>
      <p class="section-lead" style="margin-bottom: 24px;">
        Enter your Transaction ID or UPI Reference Number for ₹<?= number_format(COURSE_PRICE) ?>. Once our team verifies your payment, your seat and joining details will be confirmed on WhatsApp and email.
      </p>

      <?php if ($errorMsg !== ''): ?>
        <div class="form-alert form-alert-error" role="alert" style="margin-bottom: 20px;">
          <?= gow_esc($errorMsg) ?>
        </div>
      <?php endif; ?>

      <form id="payment-confirmation-form" action="api/submit-payment-reference.php" method="POST" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?= gow_esc($csrfToken) ?>">

        <div class="form-grid">
          <div class="form-field">
            <label for="pay-full-name" class="form-label">Full Name <span class="required-mark">*</span></label>
            <input type="text" id="pay-full-name" name="full_name" class="form-input" value="<?= gow_esc($leadSession['full_name'] ?? '') ?>" required maxlength="150">
            <span class="field-error" data-error-for="full_name"></span>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="pay-whatsapp" class="form-label">WhatsApp Number <span class="required-mark">*</span></label>
              <input type="tel" id="pay-whatsapp" name="whatsapp_number" class="form-input" value="<?= gow_esc($leadSession['whatsapp_number'] ?? '') ?>" required inputmode="numeric" maxlength="15">
              <span class="field-error" data-error-for="whatsapp_number"></span>
            </div>

            <div class="form-field">
              <label for="pay-email" class="form-label">Email Address <span class="required-mark">*</span></label>
              <input type="email" id="pay-email" name="email" class="form-input" value="<?= gow_esc($leadSession['email'] ?? '') ?>" required maxlength="190">
              <span class="field-error" data-error-for="email"></span>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="pay-method" class="form-label">Payment Method <span class="required-mark">*</span></label>
              <select id="pay-method" name="payment_method" class="form-select" required>
                <option value="razorpay">Razorpay Online Link</option>
                <option value="upi">UPI (<?= gow_esc(UPI_NUMBER) ?>)</option>
              </select>
              <span class="field-error" data-error-for="payment_method"></span>
            </div>

            <div class="form-field">
              <label for="pay-tx-id" class="form-label">Transaction ID / Payment Reference <span class="required-mark">*</span></label>
              <input type="text" id="pay-tx-id" name="transaction_id" class="form-input" placeholder="e.g. pay_... or 12-digit UPI Ref" required maxlength="120">
              <span class="field-error" data-error-for="transaction_id"></span>
            </div>
          </div>

          <div class="form-field">
            <label for="pay-screenshot" class="form-label">Payment Screenshot (Optional · JPG, PNG, WebP or PDF, max 5 MB)</label>
            <input type="file" id="pay-screenshot" name="payment_screenshot" class="form-input" accept=".jpg,.jpeg,.png,.webp,.pdf">
            <span class="field-error" data-error-for="payment_screenshot"></span>
          </div>

          <button type="submit" class="btn btn-primary btn-lg btn-block">SUBMIT PAYMENT DETAILS FOR VERIFICATION</button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
