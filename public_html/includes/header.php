<?php
declare(strict_types=1);

/**
 * Shared Header & HTML Head (SEO, Open Graph, Favicon, Meta Pixel, Batch Strip & 3-Zone Top Bar)
 */

if (!isset($pageTitle)) {
    $pageTitle = COURSE_NAME . ' | ' . BRAND_NAME;
}
if (!isset($pageDescription)) {
    $pageDescription = 'Explore the Professional Nitika Wealth Ritual Course by Gyankul Occult World. Learn Nitika concepts, invocation rituals, sigils, mantras and spiritual practices. Enrol for ₹' . number_format(COURSE_PRICE) . '.';
}
if (!isset($pageType)) {
    $pageType = 'landing';
}
if (!isset($extraPixelEvent)) {
    $extraPixelEvent = [];
}
if (!isset($isSubpage)) {
    $isSubpage = false;
}

$anchorPrefix = $isSubpage ? 'index.php' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= gow_esc($pageTitle) ?></title>
  <meta name="description" content="<?= gow_esc($pageDescription) ?>">
  <link rel="canonical" href="<?= gow_esc($canonicalUrl ?? CANONICAL_URL) ?>">

  <!-- Favicon using Official Brand Logo -->
  <link rel="icon" type="image/jpeg" href="<?= gow_esc(BRAND_LOGO) ?>">
  <link rel="apple-touch-icon" href="<?= gow_esc(BRAND_LOGO) ?>">

  <!-- Open Graph & Social Sharing -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= gow_esc(BRAND_NAME) ?>">
  <meta property="og:title" content="<?= gow_esc($pageTitle) ?>">
  <meta property="og:description" content="<?= gow_esc($pageDescription) ?>">
  <meta property="og:url" content="<?= gow_esc($canonicalUrl ?? CANONICAL_URL) ?>">
  <meta property="og:image" content="<?= gow_esc(SITE_URL . '/' . SOCIAL_SHARE_IMAGE) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= gow_esc($pageTitle) ?>">
  <meta name="twitter:description" content="<?= gow_esc($pageDescription) ?>">
  <meta name="twitter:image" content="<?= gow_esc(SITE_URL . '/' . SOCIAL_SHARE_IMAGE) ?>">

  <!-- Typography: Playfair Display (Headings) + Inter (Body & UI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">

  <?php gow_render_meta_pixel_head($pageType, $extraPixelEvent); ?>
</head>
<body class="gow-body" data-page-type="<?= gow_esc($pageType) ?>">
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <!-- Continuous Live Moving Batch Announcement Ticker -->
  <div class="date-strip" role="region" aria-label="Upcoming Batch Schedule">
    <div class="date-marquee-track tabular-nums">
      <div class="date-marquee-group">
        <span class="date-marquee-item">
          <span class="date-live-dot" aria-hidden="true"></span>
          Registration Open - Limited Seats
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
        <span class="date-marquee-item">
          Upcoming Batch: <?= gow_esc(COURSE_START_DATE_DISPLAY) ?> - <?= gow_esc(COURSE_TIME) ?> <?= gow_esc(COURSE_TIMEZONE) ?>
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
        <span class="date-marquee-item">
          <?= gow_esc(TOTAL_CLASSES) ?> Classes in <?= gow_esc(COURSE_LANGUAGE) ?> · Fee: ₹<?= number_format(COURSE_PRICE) ?> Only
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
        <span class="date-marquee-item">
          <?= gow_esc(RECORDING_ACCESS) ?> Recording Access &amp; PDF Notes Included
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
      </div>
      <div class="date-marquee-group" aria-hidden="true">
        <span class="date-marquee-item">
          <span class="date-live-dot" aria-hidden="true"></span>
          Registration Open - Limited Seats
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
        <span class="date-marquee-item">
          Upcoming Batch: <?= gow_esc(COURSE_START_DATE_DISPLAY) ?> - <?= gow_esc(COURSE_TIME) ?> <?= gow_esc(COURSE_TIMEZONE) ?>
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
        <span class="date-marquee-item">
          <?= gow_esc(TOTAL_CLASSES) ?> Classes in <?= gow_esc(COURSE_LANGUAGE) ?> · Fee: ₹<?= number_format(COURSE_PRICE) ?> Only
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
        <span class="date-marquee-item">
          <?= gow_esc(RECORDING_ACCESS) ?> Recording Access &amp; PDF Notes Included
        </span>
        <span class="date-strip-sep" aria-hidden="true">·</span>
      </div>
    </div>
  </div>

  <!-- Clean 3-Zone Top Navigation Bar -->
  <header class="site-header" id="site-header">
    <div class="container header-inner">
      <!-- Zone 1: Brand Lockup (Single-Line Wordmark + Official Emblem) -->
      <a href="index.php" class="brand-lockup" aria-label="<?= gow_esc(BRAND_NAME) ?> Home">
        <img src="<?= gow_esc(BRAND_LOGO) ?>" alt="<?= gow_esc(BRAND_NAME) ?> Logo" class="brand-logo" width="40" height="40">
        <span class="brand-wordmark"><?= gow_esc(BRAND_NAME) ?></span>
      </a>

      <!-- Zone 2: Concise Single-Line Navigation Links -->
      <nav class="main-nav" aria-label="Primary Navigation">
        <a href="<?= gow_esc($anchorPrefix) ?>#why-attend" class="nav-link">Why Attend</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#curriculum" class="nav-link">Curriculum</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#benefits" class="nav-link">Benefits</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#trainers" class="nav-link">Trainers</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#faq" class="nav-link">FAQ</a>
      </nav>

      <!-- Zone 3: Single Primary Action + Mobile Menu Toggle -->
      <div class="header-actions">
        <?php if ($isSubpage): ?>
          <a href="index.php" class="btn btn-primary btn-sm header-cta">Reserve My Seat</a>
        <?php else: ?>
          <button type="button" class="btn btn-primary btn-sm header-cta" data-open-enrol-modal="cta_modal">
            Reserve My Seat
          </button>
        <?php endif; ?>
        <button type="button" class="mobile-menu-btn" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-nav-drawer" aria-label="Toggle menu">
          <span class="menu-line"></span>
          <span class="menu-line"></span>
        </button>
      </div>
    </div>

    <!-- Compact Mobile Navigation Drawer -->
    <div class="mobile-nav-drawer" id="mobile-nav-drawer" hidden>
      <nav class="container mobile-nav-links" aria-label="Mobile Navigation">
        <a href="<?= gow_esc($anchorPrefix) ?>#why-attend" class="mobile-nav-link">Why Attend</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#curriculum" class="mobile-nav-link">Curriculum</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#benefits" class="mobile-nav-link">Benefits</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#trainers" class="mobile-nav-link">Trainers</a>
        <a href="<?= gow_esc($anchorPrefix) ?>#faq" class="mobile-nav-link">FAQ</a>
        <?php if ($isSubpage): ?>
          <a href="index.php" class="btn btn-primary btn-block">Reserve My Seat - ₹<?= number_format(COURSE_PRICE) ?></a>
        <?php else: ?>
          <button type="button" class="btn btn-primary btn-block" data-open-enrol-modal="cta_modal">
            Reserve My Seat - ₹<?= number_format(COURSE_PRICE) ?>
          </button>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main id="main-content">
