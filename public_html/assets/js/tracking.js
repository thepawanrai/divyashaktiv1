/**
 * Gyankul Occult World - Meta Pixel & Attribution Tracking (Vanilla JS)
 * Handles custom Video milestones, InitiateCheckout, Lead, and UTM retention.
 * Purchase events are NEVER fired from redirects - only from verified server states.
 */
(function () {
  'use strict';

  var ATTRIBUTION_KEYS = [
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_content',
    'utm_term',
    'fbclid'
  ];

  function getCookie(name) {
    var escaped = name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    var match = document.cookie.match(new RegExp('(?:^|; )' + escaped + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : '';
  }

  function persistAttributionFromUrl() {
    var params = new URLSearchParams(window.location.search);
    var saved = {};
    try {
      var raw = sessionStorage.getItem('gow_attribution');
      if (raw) saved = JSON.parse(raw) || {};
    } catch (e) {
      saved = {};
    }

    ATTRIBUTION_KEYS.forEach(function (key) {
      var val = params.get(key);
      if (val) {
        saved[key] = val.slice(0, 250);
      }
    });

    var fbp = getCookie('_fbp');
    var fbc = getCookie('_fbc');
    if (fbp) saved.fbp = fbp;
    if (fbc) saved.fbc = fbc;
    if (!saved.fbc && saved.fbclid) {
      saved.fbc = 'fb.1.' + Math.floor(Date.now() / 1000) + '.' + saved.fbclid;
    }

    try {
      sessionStorage.setItem('gow_attribution', JSON.stringify(saved));
    } catch (e) {
      // Ignore storage quota restrictions
    }
    return saved;
  }

  function generateEventId(prefix) {
    var rnd = Math.random().toString(36).slice(2, 10);
    return (prefix || 'evt') + '_' + Date.now() + '_' + rnd;
  }

  function trackStandard(eventName, params, eventId) {
    if (typeof window.fbq !== 'function') return;
    window.fbq('track', eventName, params || {}, {
      eventID: eventId || generateEventId(eventName.toLowerCase())
    });
  }

  function trackCustom(eventName, params) {
    if (typeof window.fbq !== 'function') return;
    window.fbq('trackCustom', eventName, params || {}, {
      eventID: generateEventId(eventName.toLowerCase())
    });
  }

  var attribution = persistAttributionFromUrl();

  // Wire Razorpay checkout buttons to fire InitiateCheckout cleanly
  document.addEventListener('DOMContentLoaded', function () {
    var checkoutLinks = document.querySelectorAll('[data-track-checkout="true"]');
    var cfg = window.GOW_TRACKING_CONFIG || {};

    checkoutLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        trackStandard('InitiateCheckout', {
          content_name: cfg.courseName || 'Nitika Wealth Ritual Course',
          content_type: 'product',
          value: Number(cfg.coursePrice || 1391),
          currency: cfg.currency || 'INR',
          payment_method: link.getAttribute('data-payment-method') || 'razorpay'
        });
      });
    });
  });

  window.GOWTracking = {
    getAttribution: function () {
      var latest = persistAttributionFromUrl();
      return Object.assign({}, attribution, latest);
    },
    trackStandard: trackStandard,
    trackCustom: trackCustom,
    generateEventId: generateEventId
  };
})();
