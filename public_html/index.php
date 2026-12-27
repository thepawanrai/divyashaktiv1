<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/meta-pixel.php';

gow_start_session();
$attribution = gow_capture_attribution();
$csrfToken   = gow_csrf_token();
$curriculum        = gow_get_curriculum_groups();
$testimonials      = gow_get_testimonials();
$faqs              = gow_get_faqs();
$joinReasonOptions = gow_get_join_reason_options();
$vslEmbed          = gow_parse_vsl_embed(NITIKA_VSL_URL);

$pageTitle = COURSE_NAME . ' | ' . BRAND_NAME;
$pageDescription = 'Explore the Professional Nitika Wealth Ritual Course by Gyankul Occult World. Learn Nitika concepts, invocation rituals, sigils, mantras and spiritual practices. Enrol for ₹' . number_format(COURSE_PRICE) . '.';
$pageType = 'landing';
$isSubpage = false;
$hideFooter = false;

require __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION (PLUTUS-INSPIRED 7FR / 5FR LIGHT SPLIT + HERO VSL) -->
<section class="hero-section" id="hero">
  <div class="container">
    <div class="hero-split-grid">
      <div>
        <h1 class="hero-headline">
          Explore the World of
          <span class="hero-headline-accent">Nitika Wealth Rituals</span>
        </h1>
        <p class="hero-subheadline">
          Join the <?= gow_esc(COURSE_FULL_TITLE) ?> and explore the concepts, invocation rituals, practices and spiritual tools associated with Nitika.
        </p>

        <div class="hero-meta-inline tabular-nums">
          <span class="hero-meta-item">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <?= gow_esc(COURSE_START_DATE_DISPLAY) ?>
          </span>
          <span class="hero-meta-item">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            <?= gow_esc(COURSE_TIME) ?> (<?= gow_esc(COURSE_TIMEZONE) ?>)
          </span>
          <span class="hero-meta-item">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
            </svg>
            <?= gow_esc(TOTAL_CLASSES) ?> Classes · <?= gow_esc(COURSE_LANGUAGE) ?>
          </span>
        </div>
      </div>

      <!-- RIGHT: HERO VSL PLAYER (Dummy MP4 ready now, YouTube ready via NITIKA_VSL_URL) -->
      <div class="hero-vsl-card" id="course-video">
        <div class="vsl-player-shell">
          <button
            type="button"
            class="vsl-poster-btn"
            id="vsl-play-btn"
            data-embed-url="<?= gow_esc($vslEmbed['embed'] ?? '') ?>"
            data-provider="<?= gow_esc($vslEmbed['provider'] ?? 'mp4') ?>"
            data-video-id="<?= gow_esc($vslEmbed['video_id'] ?? '') ?>"
            data-mp4-src="<?= gow_esc(VSL_DUMMY_MP4) ?>"
            aria-label="Play Nitika Wealth Ritual Course Introduction Video"
          >
            <img
              src="<?= gow_esc(VSL_THUMBNAIL) ?>"
              alt="Before You Enrol, Watch This Course Introduction"
              class="vsl-poster-img"
              width="1280"
              height="720"
            >
            <span class="vsl-poster-overlay">
              <span class="vsl-play-circle" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                  <polygon points="7,4 20,12 7,20"/>
                </svg>
              </span>
              <span class="vsl-duration-meta"><?= gow_esc(VSL_DURATION_LABEL) ?></span>
            </span>
          </button>
          <div class="vsl-media-container" id="vsl-media-container" hidden></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- NEW DARK CONTRAST SECTION ("WHY ATTEND / COMMON CHALLENGES", INSPIRED BY PLUTUS) -->
<section class="section section-dark" id="why-attend">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Why Structured Training Matters</span>
      <h2 class="section-title">Sound Familiar?</h2>
      <p class="section-lead">
        Many learners explore Nitika practices through scattered fragments, without understanding the complete sequence of sigils, mantras, and ritual tools.
      </p>
    </div>

    <div class="pain-grid">
      <article class="pain-card">
        <span class="pain-icon-box" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
        </span>
        <div>
          <h3 class="pain-title">Fragmented Information Online</h3>
          <p class="pain-desc">Incomplete posts about Nitika sigils and ENN mantras leave out historical background, symbolism, and step-by-step practice rules.</p>
        </div>
      </article>

      <article class="pain-card">
        <span class="pain-icon-box" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
          </svg>
        </span>
        <div>
          <h3 class="pain-title">Confusion Over Ritual Tools</h3>
          <p class="pain-desc">Uncertainty on how to prepare and empower the Nitika Cash Book, Nitika Jar, Nitika Oil, Spray, and Petition Paper properly.</p>
        </div>
      </article>

      <article class="pain-card">
        <span class="pain-icon-box" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
        </span>
        <div>
          <h3 class="pain-title">Missing Protection &amp; Sequence</h3>
          <p class="pain-desc">Attempting rituals without knowing the complete Wealth Altar setup, invocation prayer, aura protection prayer, and attunement process.</p>
        </div>
      </article>
    </div>

    <p class="pain-transition">Learn the complete, organized Nitika framework across 4 guided Hindi sessions.</p>

    <div class="section-cta-wrap" style="margin-top: 20px;">
      <button type="button" class="btn btn-primary btn-lg" data-open-enrol-modal="cta_modal">
        Reserve My Seat - ₹<?= number_format(COURSE_PRICE) ?>
      </button>
    </div>
  </div>
</section>

<!-- COURSE INTRODUCTION -->
<section class="section" id="course-intro">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Course Overview</span>
      <h2 class="section-title">What Is the Nitika Wealth Ritual Course?</h2>
    </div>

    <div class="intro-card">
      <div class="intro-prose">
        <p>
          The Professional Nitika Wealth Ritual Course is a structured masterclass designed by <?= gow_esc(BRAND_NAME) ?> for learners who wish to study Nitika-related spiritual concepts, ritual frameworks, and symbolic traditions in an organized manner.
        </p>
        <p>
          Across <?= gow_esc(TOTAL_CLASSES) ?> guided sessions in <?= gow_esc(COURSE_LANGUAGE) ?>, the course introduces the historical and cultural background of Nitika, explains the three Nitika sigils and the ENN mantra, and walks step by step through invocation prayers, altar setup, and traditional ritual tools including the Cash Book, Nitika Jar, Nitika Oil, and Spray.
        </p>
        <p>
          Whether you are beginning your study of occult sciences or expanding an existing practice, every session focuses on clarity of method, symbolism, and disciplined spiritual practice.
        </p>
      </div>

      <div class="intro-pillars">
        <div class="intro-pillar-item">
          <span class="intro-pillar-num">01</span>
          <span>Historical &amp; Cultural Context</span>
        </div>
        <div class="intro-pillar-item">
          <span class="intro-pillar-num">02</span>
          <span>Nitika Sigils, ENN Mantra &amp; Prayers</span>
        </div>
        <div class="intro-pillar-item">
          <span class="intro-pillar-num">03</span>
          <span>Wealth Altar &amp; Invocation Rituals</span>
        </div>
        <div class="intro-pillar-item">
          <span class="intro-pillar-num">04</span>
          <span>Cash Book, Jar, Oil &amp; Spray Preparation</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PLUTUS TIMELINE + COMPLETE 24-TOPIC CURRICULUM -->
<section class="section section-alt" id="curriculum">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Complete 24-Topic Syllabus</span>
      <h2 class="section-title">What Will You Learn in This Course?</h2>
      <p class="section-lead">Follow a structured 5-phase progression covering all 24 topics in the Nitika Wealth Ritual Course.</p>
    </div>

    <!-- Plutus-Inspired Vertical Numbered Timeline Summary -->
    <div class="timeline-list">
      <div class="timeline-step">
        <span class="timeline-node tabular-nums">01</span>
        <div class="timeline-body">
          <h3 class="timeline-title">Phase 1: Foundations of Nitika</h3>
          <p class="timeline-desc">Introduction to Nitika, historical and cultural background, and the role and significance of Nitika in traditional study.</p>
        </div>
      </div>
      <div class="timeline-step">
        <span class="timeline-node tabular-nums">02</span>
        <div class="timeline-body">
          <h3 class="timeline-title">Phase 2: Sigils, ENN Mantra &amp; Talisman Concepts</h3>
          <p class="timeline-desc">Understanding the 3 Nitika Sigils, ENN Mantra, Money Ritual Process, Nitika Talisman, and structured ritual practices.</p>
        </div>
      </div>
      <div class="timeline-step">
        <span class="timeline-node tabular-nums">03</span>
        <div class="timeline-body">
          <h3 class="timeline-title">Phase 3: Wealth Altar &amp; Invocation Rituals</h3>
          <p class="timeline-desc">Creating a Wealth Altar, performing the Nitika Invocation Ritual, daily practices, ritual symbolism, and Invocation Prayer.</p>
        </div>
      </div>
      <div class="timeline-step">
        <span class="timeline-node tabular-nums">04</span>
        <div class="timeline-body">
          <h3 class="timeline-title">Phase 4: Cash Book &amp; Ritual Tool Preparation</h3>
          <p class="timeline-desc">Creating and empowering the Nitika Cash Book, Daily Cash Book Ritual, Nitika Jar, Nitika Oil, Nitika Spray, and Petition Paper.</p>
        </div>
      </div>
      <div class="timeline-step">
        <span class="timeline-node tabular-nums">05</span>
        <div class="timeline-body">
          <h3 class="timeline-title">Phase 5: Protection Prayer &amp; Attunement</h3>
          <p class="timeline-desc">Concluding with the Aura Protection Prayer, Attunement, and essential guidance for continued disciplined practice.</p>
        </div>
      </div>
    </div>

    <!-- Exact 24 Curriculum Topics Across Modules 1-5 -->
    <div class="curriculum-grid">
      <?php foreach ($curriculum as $group): ?>
        <article class="curriculum-card">
          <header class="curriculum-card-head">
            <span class="curriculum-badge tabular-nums"><?= gow_esc($group['code']) ?></span>
            <h3 class="curriculum-card-title"><?= gow_esc($group['title']) ?></h3>
          </header>
          <ol class="curriculum-list">
            <?php foreach ($group['items'] as $item): ?>
              <li class="curriculum-item">
                <span class="curriculum-num tabular-nums"><?= str_pad((string) $item['num'], 2, '0', STR_PAD_LEFT) ?>.</span>
                <span class="curriculum-name"><?= gow_esc($item['name']) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="section-cta-wrap">
      <button type="button" class="btn btn-primary btn-lg" data-open-enrol-modal="cta_modal">
        Reserve My Seat - ₹<?= number_format(COURSE_PRICE) ?>
      </button>
    </div>
  </div>
</section>

<!-- WARM AMBER INCLUSIONS ("BOOSTER PACK" SECTION STYLE FROM PLUTUS) -->
<section class="section section-booster" id="benefits">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Included With Enrolment</span>
      <h2 class="section-title">Everything You Receive for ₹<?= number_format(COURSE_PRICE) ?></h2>
      <p class="section-lead">Complete course access with structured sessions, study material, 3-year recordings, and completion certificate.</p>
    </div>

    <div class="booster-grid">
      <article class="booster-card">
        <div class="booster-head">
          <span class="booster-num tabular-nums">01</span>
          <h3 class="booster-title">Structured Course Learning</h3>
        </div>
        <p class="booster-desc">Access all <?= gow_esc(TOTAL_CLASSES) ?> guided sessions in <?= gow_esc(COURSE_LANGUAGE) ?> covering the full 24-topic Nitika curriculum.</p>
      </article>

      <article class="booster-card">
        <div class="booster-head">
          <span class="booster-num tabular-nums">02</span>
          <h3 class="booster-title"><?= gow_esc(RECORDING_ACCESS) ?> Recording Access</h3>
        </div>
        <p class="booster-desc">Revisit the available session recordings anytime for up to <?= strtolower(RECORDING_ACCESS) ?>, according to the course access policy.</p>
      </article>

      <article class="booster-card">
        <div class="booster-head">
          <span class="booster-num tabular-nums">03</span>
          <h3 class="booster-title">Downloadable PDF Notes</h3>
        </div>
        <p class="booster-desc">Get downloadable PDF study notes covering concepts, prayers, sigil details, and ritual tool steps.</p>
      </article>

      <article class="booster-card">
        <div class="booster-head">
          <span class="booster-num tabular-nums">04</span>
          <h3 class="booster-title">Course Completion Certificate</h3>
        </div>
        <p class="booster-desc">Receive a Gyankul Occult World completion certificate under the course's stated completion conditions.</p>
      </article>
    </div>

    <div class="section-cta-wrap">
      <button type="button" class="btn btn-primary btn-lg" data-open-enrol-modal="cta_modal">
        Reserve My Seat - ₹<?= number_format(COURSE_PRICE) ?>
      </button>
    </div>
  </div>
</section>

<!-- BATCH SCHEDULE & ENROLMENT OFFER -->
<section class="section" id="schedule">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Upcoming Batch Schedule</span>
      <h2 class="section-title">Batch Details &amp; Registration</h2>
    </div>

    <div class="schedule-grid">
      <div class="schedule-box">
        <span class="schedule-label">Starting Date</span>
        <strong class="schedule-value"><?= gow_esc(COURSE_START_DATE_DISPLAY) ?></strong>
      </div>
      <div class="schedule-box">
        <span class="schedule-label">Class Timing</span>
        <strong class="schedule-value tabular-nums"><?= gow_esc(COURSE_TIME) ?> (<?= gow_esc(COURSE_TIMEZONE) ?>)</strong>
      </div>
      <div class="schedule-box">
        <span class="schedule-label">Total Classes</span>
        <strong class="schedule-value tabular-nums"><?= gow_esc(TOTAL_CLASSES) ?> Classes</strong>
      </div>
      <div class="schedule-box">
        <span class="schedule-label">Language &amp; Fee</span>
        <strong class="schedule-value schedule-value-highlight tabular-nums"><?= gow_esc(COURSE_LANGUAGE) ?> · ₹<?= number_format(COURSE_PRICE) ?></strong>
      </div>
    </div>

    <div class="enrol-summary-banner">
      <div>
        <span class="section-kicker" style="margin-bottom: 4px;">Direct Enrolment</span>
        <div class="enrol-summary-price tabular-nums">₹<?= number_format(COURSE_PRICE) ?> Only</div>
        <p class="enrol-summary-note">
          Submit your 4 registration details to proceed to Razorpay checkout. You can also pay via UPI (<?= gow_esc(UPI_NUMBER) ?>) and confirm via our payment verification page.
        </p>
      </div>

      <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px;">
        <div class="upi-inline-box">
          <span>UPI: <strong class="tabular-nums"><?= gow_esc(UPI_NUMBER) ?></strong></span>
          <span class="copy-feedback" id="upi-copy-status-schedule" aria-live="polite"></span>
          <button
            type="button"
            class="btn btn-outline-dark btn-sm"
            data-copy-value="<?= gow_esc(UPI_NUMBER) ?>"
            data-copy-target="upi-copy-status-schedule"
          >
            Copy UPI
          </button>
        </div>

        <button type="button" class="btn btn-primary btn-lg" data-open-enrol-modal="cta_modal">
          Enrol Now - ₹<?= number_format(COURSE_PRICE) ?>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- TRAINERS & PLATFORM (PLUTUS SECTION 11 STYLE) -->
<section class="section section-alt" id="trainers">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Course Faculty</span>
      <h2 class="section-title">Learn From Experienced Practitioners</h2>
    </div>

    <div class="trainers-grid">
      <?php foreach ($GOW_TRAINERS as $idx => $trainer): ?>
        <article class="trainer-card">
          <div class="trainer-photo-wrap">
            <?php if (!empty($trainer['photo'])): ?>
              <img
                src="<?= gow_esc($trainer['photo']) ?>"
                alt="<?= gow_esc($trainer['name']) ?>"
                class="trainer-photo-img"
                width="112"
                height="112"
              >
            <?php else: ?>
              <div class="trainer-photo-placeholder">
                <span class="trainer-photo-monogram">T<?= $idx + 1 ?></span>
                <span>[INSERT PHOTO]</span>
              </div>
            <?php endif; ?>
          </div>
          <div>
            <h3 class="trainer-name"><?= gow_esc($trainer['name']) ?></h3>
            <p class="trainer-designation"><?= gow_esc($trainer['designation']) ?></p>
            <p class="trainer-bio"><?= gow_esc($trainer['biography']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="platform-card" id="about-platform">
      <div>
        <img src="<?= gow_esc(BRAND_LOGO) ?>" alt="<?= gow_esc(BRAND_NAME) ?> Official Emblem" class="platform-logo-img" width="104" height="104">
      </div>
      <div>
        <span class="section-kicker">About The Platform</span>
        <h2 class="section-title" style="text-align: left; font-size: 24px; margin-bottom: 8px;">
          <?= gow_esc(BRAND_NAME) ?>
        </h2>
        <p class="section-lead" style="margin: 0; font-size: 15px;">
          <?= gow_esc(BRAND_NAME) ?> is an advanced occult learning platform built to provide structured knowledge and a focused learning experience. Each course organizes conceptual foundations, step-by-step ritual frameworks, downloadable reference notes, and guided session recordings for continued study.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- LEARNER TESTIMONIALS (NITIKA ANGEL MASTERCLASS BY GYANKUL OCCULT WORLD) -->
<section class="section" id="testimonials">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Student Experiences</span>
      <h2 class="section-title">What Learners Say About the Nitika Angel Masterclass</h2>
      <p class="section-lead">
        Reflections from past participants of Gyankul Occult World&apos;s Nitika Angel Masterclass on curriculum clarity, guidance, and practical structure.
      </p>
    </div>

    <div class="testimonials-grid">
      <?php foreach ($testimonials as $item): ?>
        <article class="testimonial-card">
          <div class="testimonial-top">
            <div class="testimonial-stars" aria-label="5 out of 5 stars">
              <?php for ($s = 0; $s < 5; $s++): ?>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
              <?php endfor; ?>
            </div>
            <p class="testimonial-quote">&ldquo;<?= gow_esc($item['quote']) ?>&rdquo;</p>
          </div>
          <div class="testimonial-author">
            <span class="testimonial-avatar">
              <?php if (!empty($item['photo'])): ?>
                <img
                  src="<?= gow_esc($item['photo']) ?>"
                  alt="<?= gow_esc($item['name']) ?>"
                  class="testimonial-avatar-img"
                  width="52"
                  height="52"
                  loading="lazy"
                >
              <?php else: ?>
                <?= gow_esc($item['initials']) ?>
              <?php endif; ?>
            </span>
            <div>
              <h3 class="testimonial-name"><?= gow_esc($item['name']) ?></h3>
              <p class="testimonial-meta"><?= gow_esc($item['city']) ?> · <?= gow_esc($item['course']) ?></p>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ SECTION (PLUTUS SECTION 13 STYLE) -->
<section class="section section-alt" id="faq">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Course Questions</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
    </div>

    <div class="faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="faq-item">
          <button
            type="button"
            class="faq-question"
            aria-expanded="false"
            aria-controls="faq-panel-<?= $idx ?>"
          >
            <span><?= gow_esc($faq['q']) ?></span>
            <span class="faq-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </span>
          </button>
          <div class="faq-answer" id="faq-panel-<?= $idx ?>" hidden>
            <p><?= gow_esc($faq['a']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FINAL DARK CONVERSION BANNER (NO FOOTER ON LANDING PAGE) -->
<section class="final-cta-section" id="final-cta">
  <div class="container">
    <div class="final-cta-inner">
      <span class="section-kicker" style="color: var(--accent-amber);"><?= gow_esc(BRAND_NAME) ?></span>
      <h2 class="section-title">Ready to Join the Nitika Wealth Ritual Masterclass?</h2>
      <p class="section-lead">
        Click below to fill in your 4 registration details and proceed directly to secure ₹<?= number_format(COURSE_PRICE) ?> payment via Razorpay.
      </p>

      <div class="final-cta-meta tabular-nums">
        <span>Starts <?= gow_esc(COURSE_START_DATE_DISPLAY) ?></span>
        <span aria-hidden="true">·</span>
        <span><?= gow_esc(COURSE_TIME) ?> <?= gow_esc(COURSE_TIMEZONE) ?></span>
        <span aria-hidden="true">·</span>
        <span><?= gow_esc(TOTAL_CLASSES) ?> Classes in <?= gow_esc(COURSE_LANGUAGE) ?></span>
      </div>

      <button type="button" class="btn btn-primary btn-lg" data-open-enrol-modal="cta_modal">
        Reserve My Seat - ₹<?= number_format(COURSE_PRICE) ?>
      </button>
    </div>
  </div>
</section>

<!-- UNIFIED CTA & EXIT-INTENT REGISTRATION MODAL (4 FIELDS -> GOOGLE SHEETS -> RAZORPAY) -->
<div
  class="enrol-modal-backdrop"
  id="enrol-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="enrol-modal-title"
  hidden
>
  <div class="enrol-modal-dialog">
    <button type="button" class="enrol-modal-close" data-close-modal="true" aria-label="Close registration form">&times;</button>

    <span class="section-kicker" style="display: block; text-align: center; margin-bottom: 4px;"><?= gow_esc(BRAND_NAME) ?></span>
    <h3 class="pay-box-title" id="enrol-modal-title">Reserve Your Seat in the Masterclass</h3>
    <p class="pay-box-sub">
      Enter your details below. You will be redirected directly to Razorpay to complete your ₹<?= number_format(COURSE_PRICE) ?> enrolment.
    </p>

    <form id="enrol-modal-form" action="api/submit-lead.php" method="POST" novalidate>
      <input type="hidden" name="csrf_token" value="<?= gow_esc($csrfToken) ?>">
      <input type="hidden" name="lead_source" value="cta_modal">
      <input type="hidden" name="utm_source" value="<?= gow_esc($attribution['utm_source'] ?? '') ?>">
      <input type="hidden" name="utm_medium" value="<?= gow_esc($attribution['utm_medium'] ?? '') ?>">
      <input type="hidden" name="utm_campaign" value="<?= gow_esc($attribution['utm_campaign'] ?? '') ?>">
      <input type="hidden" name="utm_content" value="<?= gow_esc($attribution['utm_content'] ?? '') ?>">
      <input type="hidden" name="utm_term" value="<?= gow_esc($attribution['utm_term'] ?? '') ?>">
      <input type="hidden" name="fbclid" value="<?= gow_esc($attribution['fbclid'] ?? '') ?>">
      <input type="hidden" name="fbp" value="<?= gow_esc($attribution['fbp'] ?? '') ?>">
      <input type="hidden" name="fbc" value="<?= gow_esc($attribution['fbc'] ?? '') ?>">

      <div class="hp-field" aria-hidden="true">
        <label for="enrol-website">Website</label>
        <input type="text" id="enrol-website" name="website_url" tabindex="-1" autocomplete="off">
      </div>

      <div class="form-grid">
        <div class="form-field">
          <label for="enrol-full-name" class="form-label">Full Name <span class="required-mark">*</span></label>
          <input
            type="text"
            id="enrol-full-name"
            name="full_name"
            class="form-input"
            placeholder="Enter your full name"
            required
            autocomplete="name"
            maxlength="150"
          >
          <span class="field-error" data-error-for="full_name"></span>
        </div>

        <div class="form-field">
          <label for="enrol-whatsapp" class="form-label">Mobile / WhatsApp Number <span class="required-mark">*</span></label>
          <div class="phone-box">
            <span class="phone-prefix">+91</span>
            <input
              type="tel"
              id="enrol-whatsapp"
              name="whatsapp_number"
              class="form-input"
              placeholder="10-digit mobile number"
              required
              inputmode="numeric"
              autocomplete="tel-national"
              maxlength="15"
            >
          </div>
          <span class="field-error" data-error-for="whatsapp_number"></span>
        </div>

        <div class="form-field">
          <label for="enrol-city" class="form-label">City <span class="required-mark">*</span></label>
          <input
            type="text"
            id="enrol-city"
            name="city"
            class="form-input"
            placeholder="Enter your city"
            required
            autocomplete="address-level2"
            maxlength="120"
          >
          <span class="field-error" data-error-for="city"></span>
        </div>

        <div class="form-field">
          <label for="enrol-email" class="form-label">Email ID <span class="required-mark">*</span></label>
          <input
            type="email"
            id="enrol-email"
            name="email"
            class="form-input"
            placeholder="you@example.com"
            required
            autocomplete="email"
            maxlength="190"
          >
          <span class="field-error" data-error-for="email"></span>
        </div>

        <div class="form-field">
          <label for="enrol-join-reason" class="form-label">Why do you want to join this Nitika Angel Masterclass? <span class="required-mark">*</span></label>
          <select id="enrol-join-reason" name="join_reason" class="form-select" required>
            <option value="">Select an option...</option>
            <?php foreach ($joinReasonOptions as $optLabel): ?>
              <option value="<?= gow_esc($optLabel) ?>"><?= gow_esc($optLabel) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="field-error" data-error-for="join_reason"></span>
        </div>

        <div id="enrol-global-error" class="form-alert form-alert-error" role="alert" hidden></div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">
          PROCEED TO RAZORPAY - ₹<?= number_format(COURSE_PRICE) ?>
        </button>
      </div>
    </form>

    <div id="enrol-success-state" class="form-grid" hidden>
      <div id="enrol-global-success" class="form-alert form-alert-success" role="status">
        Thank you for submitting your details. <span id="enrol-ref-wrap" hidden>(Ref: <strong id="enrol-ref-code"></strong>). </span>Redirecting to the payment link in <strong id="enrol-countdown" class="tabular-nums">5 seconds</strong>...
      </div>
      <a
        id="enrol-razorpay-cta"
        href="<?= gow_esc(PAYMENT_URL) ?>"
        class="btn btn-primary btn-lg btn-block"
      >
        PROCEED TO RAZORPAY - ₹<?= number_format(COURSE_PRICE) ?>
      </a>
      <button type="button" id="enrol-edit-details" class="btn btn-outline-dark btn-sm">
        Edit Details
      </button>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
