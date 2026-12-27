<?php
declare(strict_types=1);

/**
 * Shared Footer Wrapper + Mobile Sticky Enrolment CTA
 * Note: On the main landing page ($hideFooter = true), no footer is rendered per user requirement.
 */

$isSubpage    = $isSubpage ?? false;
$hideFooter   = $hideFooter ?? false;
$anchorPrefix = $isSubpage ? 'index.php' : '';
?>
  </main>

  <?php if (!$hideFooter): ?>
  <footer class="site-footer" id="site-footer">
    <div class="container">
      <div class="footer-disclaimer-band">
        <p>
          This site is not part of and/or endorsed by Facebook&trade;. Facebook&trade; is a trademark of Facebook&trade;, Inc. Please be advised that results shown are not intended to serve as guarantees. We don&rsquo;t know you and, besides, your results in life are up to you. Agreed? We just want to help you by giving great content, direction and strategies that worked well for us and our students and that we believe can move you forward. We feel transparency is important and we hold ourselves (and you) to a high standard of integrity. Thanks for stopping by. We hope this training and content brings you a lot of value.
        </p>
      </div>
      <div class="footer-bottom">
        <nav class="footer-links-row" aria-label="Legal Pages">
          <a href="privacy-policy.php" class="footer-link">Privacy Policy</a>
          <span class="footer-link-sep" aria-hidden="true">&middot;</span>
          <a href="terms.php" class="footer-link">Terms and Conditions</a>
          <span class="footer-link-sep" aria-hidden="true">&middot;</span>
          <a href="refund-policy.php" class="footer-link">Refund Policy</a>
        </nav>
        <p class="footer-copyright">
          &copy; Copyright <?= date('Y') ?> <?= gow_esc(BRAND_NAME) ?>. All Rights Reserved. &middot; Developed by Astro Experts.
        </p>
      </div>
    </div>
  </footer>
  <?php endif; ?>

  <?php if (($pageType ?? 'landing') === 'landing'): ?>
  <?php $socialProofItems = function_exists('gow_get_social_proof_items') ? gow_get_social_proof_items() : []; ?>
  <!-- Bottom-Left Social Proof Pop-up (Rises from Footer) -->
  <?php if (!empty($socialProofItems)): ?>
  <aside
    class="social-proof-toast"
    id="social-proof-toast"
    data-items="<?= gow_esc(json_encode($socialProofItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]') ?>"
    aria-live="polite"
    aria-label="Recent Masterclass Enrolment"
    hidden
  >
    <div class="social-proof-avatar-wrap">
      <img
        src="<?= gow_esc($socialProofItems[0]['photo']) ?>"
        alt="<?= gow_esc($socialProofItems[0]['name']) ?>"
        class="social-proof-avatar"
        id="social-proof-avatar"
        width="44"
        height="44"
      >
      <span class="social-proof-dot" aria-hidden="true"></span>
    </div>
    <div class="social-proof-body">
      <p class="social-proof-name" id="social-proof-title">
        <?= gow_esc($socialProofItems[0]['name']) ?> from <?= gow_esc($socialProofItems[0]['city']) ?>
      </p>
      <p class="social-proof-action" id="social-proof-action"><?= gow_esc($socialProofItems[0]['action']) ?></p>
      <p class="social-proof-time" id="social-proof-time"><?= gow_esc($socialProofItems[0]['time']) ?></p>
    </div>
    <button type="button" class="social-proof-close" id="social-proof-close" aria-label="Dismiss notification">&times;</button>
  </aside>
  <?php endif; ?>

  <!-- Bottom-Right Circular WhatsApp Query CTA -->
  <a
    href="https://wa.me/91<?= gow_esc(WHATSAPP_QUERY_NUMBER) ?>?text=<?= rawurlencode('Hello Gyankul Occult World, I have a query regarding the Nitika Wealth Ritual Course.') ?>"
    target="_blank"
    rel="noopener noreferrer"
    class="whatsapp-float-btn"
    id="whatsapp-float-cta"
    aria-label="WhatsApp Query (+91 78911 29913)"
    title="WhatsApp Query: +91 78911 29913"
  >
    <svg width="28" height="28" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
      <path d="M16.004 2.667C8.64 2.667 2.671 8.636 2.671 16c0 2.347.614 4.642 1.779 6.662L2.667 29.333l6.835-1.751A13.27 13.27 0 0 0 16.004 29.333c7.363 0 13.33-5.969 13.33-13.333 0-7.364-5.967-13.333-13.33-13.333zm7.768 18.884c-.328.922-1.912 1.766-2.643 1.874-.675.1-1.529.142-2.469-.156-.569-.181-1.3-.423-2.238-.828-3.936-1.7-6.506-5.656-6.703-5.918-.196-.262-1.6-2.129-1.6-4.06 0-1.93 1.012-2.878 1.371-3.27.36-.393.784-.491 1.046-.491.262 0 .523.003.752.014.241.012.565-.092.884.674.328.786 1.113 2.716 1.211 2.912.098.196.163.425.033.687-.131.262-.196.425-.393.654-.196.229-.413.512-.589.687-.196.196-.4.409-.172.801.229.393 1.018 1.678 2.186 2.72 1.502 1.339 2.768 1.754 3.16 1.95.393.196.622.164.851-.098.229-.262.982-1.146 1.244-1.539.262-.393.523-.327.883-.196.36.131 2.29 1.08 2.683 1.276.393.196.654.294.752.458.098.164.098.949-.23 1.871z"/>
    </svg>
  </a>

  <!-- Compact Mobile Sticky Enrolment Bar (<=15% viewport height) -->
  <div class="mobile-sticky-cta" id="mobile-sticky-cta" aria-label="Quick Enrolment">
    <div class="mobile-sticky-inner">
      <div class="mobile-sticky-price">
        <span class="mobile-sticky-label"><?= gow_esc(COURSE_START_DATE_DISPLAY) ?> · <?= gow_esc(COURSE_TIME) ?></span>
        <strong class="mobile-sticky-amount tabular-nums">₹<?= number_format(COURSE_PRICE) ?> Only</strong>
      </div>
      <button type="button" class="btn btn-primary mobile-sticky-btn" data-open-enrol-modal="cta_modal">
        Reserve My Seat
      </button>
    </div>
  </div>
  <?php endif; ?>

  <script src="assets/js/tracking.js" defer></script>
  <script src="assets/js/main.js" defer></script>
  <script src="assets/js/form.js" defer></script>
</body>
</html>
