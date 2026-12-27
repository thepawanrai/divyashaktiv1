<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$pageTitle = 'Terms & Conditions | ' . BRAND_NAME;
$pageDescription = 'Terms and Conditions for enrolling in the ' . COURSE_NAME . ' by ' . BRAND_NAME . '.';
$pageType = 'legal';
$isSubpage = true;

require __DIR__ . '/includes/header.php';
?>

<section class="subpage-section">
  <div class="container">
    <div class="subpage-card legal-prose">
      <span class="status-label status-label-info">Course Governance</span>
      <h1 class="section-title">Terms &amp; Conditions</h1>
      <p><strong>Organization:</strong> <?= gow_esc(BRAND_NAME) ?> · <strong>Course:</strong> <?= gow_esc(COURSE_FULL_TITLE) ?></p>

      <h2>1. Enrolment &amp; Seat Confirmation</h2>
      <p>
        Submitting the registration form on this website generates a registration reference only. Enrolment into the <?= gow_esc(COURSE_NAME) ?> is confirmed strictly after successful verification of the ₹<?= number_format(COURSE_PRICE) ?> course fee payment.
      </p>

      <h2>2. Course Access, Recordings &amp; Materials</h2>
      <p>
        Enrolled students receive access to <?= (int) TOTAL_CLASSES ?> classes in <?= gow_esc(COURSE_LANGUAGE) ?>, downloadable PDF notes, and <?= gow_esc(RECORDING_ACCESS) ?> recording access under the course access policy. Course materials, PDFs, and recordings are for individual personal study only and may not be redistributed, resold, or shared publicly.
      </p>

      <h2>3. Certification</h2>
      <p>
        A course completion certificate is issued by <?= gow_esc(BRAND_NAME) ?> subject to the course's stated completion conditions. This is a private course completion certificate and does not constitute government or external statutory accreditation.
      </p>

      <h2>4. Educational Nature</h2>
      <p>
        This course is an educational program exploring occult sciences, historical context, rituals, symbolism, and spiritual practices associated with Nitika. Participation does not guarantee specific financial or supernatural outcomes.
      </p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
