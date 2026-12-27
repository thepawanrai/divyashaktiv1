/**
 * Gyankul Occult World - Lead & Payment Form Validation (Vanilla JS)
 * Streamlined 4-field Lead Capture: Full Name, WhatsApp/Mobile Number, City, Email ID
 * Submits to MySQL + Google Sheets webhook, fires Meta Lead + InitiateCheckout,
 * and redirects straight to the Razorpay payment link.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    hydrateAttributionInputs();
    bindLeadForm('enrol-modal-form', 'enrol-global-error', 'enrol-global-success');
    initPaymentConfirmationForm();
  });

  function hydrateAttributionInputs() {
    if (!window.GOWTracking) return;
    var attr = window.GOWTracking.getAttribution();
    var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid', 'fbp', 'fbc'];
    keys.forEach(function (key) {
      var inputs = document.querySelectorAll('input[name="' + key + '"]');
      inputs.forEach(function (input) {
        if (attr[key] && !input.value) {
          input.value = attr[key];
        }
      });
    });
  }

  function normalizeIndianMobile(raw) {
    var digits = String(raw || '').replace(/\D+/g, '');
    if (digits.length === 12 && digits.indexOf('91') === 0) {
      digits = digits.slice(2);
    } else if (digits.length === 11 && digits.indexOf('0') === 0) {
      digits = digits.slice(1);
    }
    return /^[6-9]\d{9}$/.test(digits) ? digits : null;
  }

  function setFieldError(form, fieldName, message) {
    var input = form.querySelector('[name="' + fieldName + '"]');
    var errorEl = form.querySelector('[data-error-for="' + fieldName + '"]');
    if (input) {
      if (message) input.classList.add('is-invalid');
      else input.classList.remove('is-invalid');
    }
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  }

  function bindLeadForm(formId, globalErrorId, globalSuccessId) {
    var form = document.getElementById(formId);
    if (!form) return;

    var submitBtn = form.querySelector('button[type="submit"]');
    var defaultLabel = submitBtn ? submitBtn.textContent : 'PROCEED TO RAZORPAY - ₹1,391';
    var globalError = document.getElementById(globalErrorId);
    var globalSuccess = document.getElementById(globalSuccessId);
    var successPanel = document.getElementById('enrol-success-state');
    var refWrap = document.getElementById('enrol-ref-wrap');
    var refCode = document.getElementById('enrol-ref-code');
    var countdownEl = document.getElementById('enrol-countdown');
    var razorpayCta = document.getElementById('enrol-razorpay-cta');
    var editBtn = document.getElementById('enrol-edit-details');
    var modal = document.getElementById('enrol-modal');
    var isSubmitting = false;
    var redirectTimer = null;

    function clearRedirectTimer() {
      if (redirectTimer !== null) {
        clearInterval(redirectTimer);
        redirectTimer = null;
      }
    }

    function resetToForm() {
      clearRedirectTimer();
      isSubmitting = false;
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = defaultLabel;
      }
      if (successPanel) {
        successPanel.hidden = true;
      }
      if (globalSuccess) {
        globalSuccess.hidden = false;
      }
      form.hidden = false;
    }

    if (editBtn) {
      editBtn.addEventListener('click', function () {
        resetToForm();
        var firstInput = form.querySelector('input[name="full_name"]');
        if (firstInput && firstInput.focus) firstInput.focus();
      });
    }

    if (modal && typeof MutationObserver === 'function') {
      var observer = new MutationObserver(function () {
        if (modal.hidden) {
          resetToForm();
        }
      });
      observer.observe(modal, { attributes: true, attributeFilter: ['hidden'] });
    }

    if (form.join_reason) {
      form.join_reason.addEventListener('change', function () {
        setFieldError(form, 'join_reason', '');
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (isSubmitting) return;

      hydrateAttributionInputs();
      if (globalError) {
        globalError.hidden = true;
        globalError.textContent = '';
      }

      var valid = true;

      var fullName = (form.full_name.value || '').trim();
      if (fullName.length < 2) {
        setFieldError(form, 'full_name', 'Please enter your full name.');
        valid = false;
      } else {
        setFieldError(form, 'full_name', '');
      }

      var mobileNormalized = normalizeIndianMobile(form.whatsapp_number.value);
      if (!mobileNormalized) {
        setFieldError(form, 'whatsapp_number', 'Enter a valid 10-digit Indian mobile number.');
        valid = false;
      } else {
        form.whatsapp_number.value = mobileNormalized;
        setFieldError(form, 'whatsapp_number', '');
      }

      var city = (form.city.value || '').trim();
      if (city.length < 2) {
        setFieldError(form, 'city', 'Please enter your city.');
        valid = false;
      } else {
        setFieldError(form, 'city', '');
      }

      var email = (form.email.value || '').trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
        setFieldError(form, 'email', 'Please enter a valid email address.');
        valid = false;
      } else {
        setFieldError(form, 'email', '');
      }

      var joinReason = form.join_reason ? (form.join_reason.value || '').trim() : '';
      if (!joinReason) {
        setFieldError(form, 'join_reason', 'Please select one reason for joining.');
        valid = false;
      } else {
        setFieldError(form, 'join_reason', '');
      }

      if (!valid) {
        var firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid && firstInvalid.focus) firstInvalid.focus();
        return;
      }

      isSubmitting = true;
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'SUBMITTING...';
      }

      var formData = new FormData(form);
      fetch(form.getAttribute('action') || 'api/submit-lead.php', {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
      })
        .then(function (res) {
          return res.json().then(function (data) {
            return { ok: res.ok, data: data };
          });
        })
        .then(function (result) {
          if (result.ok && result.data && result.data.success) {
            try {
              sessionStorage.setItem('gow_lead_submitted', '1');
            } catch (err) {}

            var cfg = window.GOW_TRACKING_CONFIG || {};
            if (window.GOWTracking) {
              if (result.data.lead_event_id) {
                window.GOWTracking.trackStandard('Lead', {
                  content_name: cfg.courseName || 'Nitika Wealth Ritual Course',
                  value: Number(cfg.coursePrice || 1391),
                  currency: cfg.currency || 'INR'
                }, result.data.lead_event_id);
              }
              window.GOWTracking.trackStandard('InitiateCheckout', {
                content_name: cfg.courseName || 'Nitika Wealth Ritual Course',
                value: Number(cfg.coursePrice || 1391),
                currency: cfg.currency || 'INR',
                payment_method: 'razorpay'
              });
            }

            var targetUrl = result.data.redirect_url || cfg.paymentUrl || 'https://rzp.io/rzp/jZRo808O';
            if (razorpayCta) {
              razorpayCta.setAttribute('href', targetUrl);
            }
            if (refWrap && refCode) {
              if (result.data.lead_ref) {
                refCode.textContent = result.data.lead_ref;
                refWrap.hidden = false;
              } else {
                refWrap.hidden = true;
              }
            }

            form.hidden = true;
            if (successPanel) {
              successPanel.hidden = false;
            }
            if (globalSuccess) {
              globalSuccess.hidden = false;
            }

            clearRedirectTimer();
            var secondsLeft = 5;
            if (countdownEl) {
              countdownEl.textContent = '5 seconds';
            }

            redirectTimer = setInterval(function () {
              secondsLeft -= 1;
              if (secondsLeft <= 0) {
                clearRedirectTimer();
                if (countdownEl) {
                  countdownEl.textContent = '0 seconds';
                }
                window.location.href = targetUrl;
                return;
              }
              if (countdownEl) {
                countdownEl.textContent = secondsLeft + (secondsLeft === 1 ? ' second' : ' seconds');
              }
            }, 1000);
          } else {
            throw new Error((result.data && result.data.message) || 'Unable to submit details. Please verify your information.');
          }
        })
        .catch(function (err) {
          isSubmitting = false;
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = defaultLabel;
          }
          if (globalError) {
            globalError.textContent = err.message || 'An error occurred. Please try again.';
            globalError.hidden = false;
          }
        });
    });
  }

  function initPaymentConfirmationForm() {
    var form = document.getElementById('payment-confirmation-form');
    if (!form) return;

    var submitBtn = form.querySelector('button[type="submit"]');
    var isSubmitting = false;

    form.addEventListener('submit', function (e) {
      if (isSubmitting) {
        e.preventDefault();
        return;
      }

      var valid = true;
      var fullName = (form.full_name.value || '').trim();
      if (fullName.length < 2) {
        setFieldError(form, 'full_name', 'Please enter your full name.');
        valid = false;
      } else {
        setFieldError(form, 'full_name', '');
      }

      var mobileNormalized = normalizeIndianMobile(form.whatsapp_number.value);
      if (!mobileNormalized) {
        setFieldError(form, 'whatsapp_number', 'Enter a valid 10-digit Indian WhatsApp number.');
        valid = false;
      } else {
        form.whatsapp_number.value = mobileNormalized;
        setFieldError(form, 'whatsapp_number', '');
      }

      var email = (form.email.value || '').trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
        setFieldError(form, 'email', 'Enter a valid email address.');
        valid = false;
      } else {
        setFieldError(form, 'email', '');
      }

      var txId = (form.transaction_id.value || '').trim();
      if (txId.length < 6) {
        setFieldError(form, 'transaction_id', 'Enter a valid Transaction ID or UPI Reference Number.');
        valid = false;
      } else {
        setFieldError(form, 'transaction_id', '');
      }

      var fileInput = form.querySelector('input[type="file"]');
      if (fileInput && fileInput.files && fileInput.files[0]) {
        if (fileInput.files[0].size > 5 * 1024 * 1024) {
          setFieldError(form, 'payment_screenshot', 'Screenshot file must be smaller than 5 MB.');
          valid = false;
        } else {
          setFieldError(form, 'payment_screenshot', '');
        }
      }

      if (!valid) {
        e.preventDefault();
        return;
      }

      isSubmitting = true;
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'SUBMITTING FOR VERIFICATION...';
      }
    });
  }
})();
