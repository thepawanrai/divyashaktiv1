<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$pageTitle = 'Privacy Policy | ' . BRAND_NAME;
$pageDescription = 'Privacy Policy for ' . BRAND_NAME . ' and the ' . COURSE_NAME . '.';
$pageType = 'legal';
$isSubpage = true;

require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card legal-prose">
      <span class="status-label status-label-info">Legal &amp; Compliance</span>
      <h1 class="section-title">Privacy Policy</h1>
      <p><strong>Effective Date:</strong> <?= date('F Y') ?> · <strong>Organization:</strong> <?= gow_esc(BRAND_NAME) ?></p>

      <h2>1. Information We Collect</h2>
      <p>
        When you register for the <?= gow_esc(COURSE_FULL_TITLE) ?> or submit payment verification details, we collect the information you voluntarily provide, including your full name, WhatsApp mobile number, email address, course learning preferences, and payment transaction reference.
      </p>

      <h2>2. How We Use Your Information</h2>
      <p>Your information is used strictly to:</p>
      <ul>
        <li>Process your course registration and verify your ₹<?= number_format(COURSE_PRICE) ?> fee payment.</li>
        <li>Deliver batch joining instructions, class schedules, recording access, PDF notes, and certificate updates via phone, WhatsApp, or email.</li>
        <li>Maintain internal enrolment records and measure advertising campaign attribution (including UTM parameters and Meta Pixel / Conversions API events).</li>
      </ul>

      <h2>3. Data Protection &amp; Storage</h2>
      <p>
        Submitted registration records and optional payment verification receipts are stored securely on our server and are accessible only to authorized administrators for enrolment verification and student support. We do not sell or rent your personal contact information to third parties.
      </p>

      <h2>4. Contact</h2>
      <p>
        For privacy inquiries or data correction requests, please contact <?= gow_esc(BRAND_NAME) ?> via WhatsApp at +91 <?= gow_esc(WHATSAPP_NUMBER) ?> or email <?= gow_esc(SUPPORT_EMAIL) ?>.
      </p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
