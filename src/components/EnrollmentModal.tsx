import React, { useEffect, useState } from 'react';
import { ArrowRight, Check, Mail, MapPin, Phone, User } from 'lucide-react';
import { BrandMark } from './BrandMark';
import { formatINR, PROGRAM_CONFIG } from '../config/programConfig';
import { captureAttribution, trackInitiateCheckout, trackLeadSubmission } from '../utils/tracking';

interface EnrollmentModalProps {
  open: boolean;
  source: string;
  onClose: () => void;
}

interface FormState {
  fullName: string;
  phone: string;
  city: string;
  email: string;
  background: string;
}

const INITIAL_FORM: FormState = {
  fullName: '',
  phone: '',
  city: '',
  email: '',
  background: '',
};

const BACKGROUND_OPTIONS = [
  'Complete Beginner exploring Angels & Angel Reiki',
  'Existing Healer / Reiki / Tarot / Astrology Practitioner',
  'Spiritual Seeker interested in meditation & awareness',
];

function validate(values: FormState): Partial<Record<keyof FormState, string>> {
  const errors: Partial<Record<keyof FormState, string>> = {};
  if (values.fullName.trim().length < 2) {
    errors.fullName = 'Please enter your name.';
  }
  const digits = values.phone.replace(/\D+/g, '');
  const normalized =
    digits.length === 12 && digits.startsWith('91')
      ? digits.slice(2)
      : digits.length === 11 && digits.startsWith('0')
        ? digits.slice(1)
        : digits;
  if (!/^[6-9]\d{9}$/.test(normalized)) {
    errors.phone = 'Enter a valid 10-digit Indian mobile number.';
  }
  const trimmedCity = values.city.trim();
  if (trimmedCity.length > 0 && trimmedCity.length < 2) {
    errors.city = 'Please enter a valid city or leave blank.';
  }
  const trimmedEmail = values.email.trim();
  if (trimmedEmail.length > 0 && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(trimmedEmail)) {
    errors.email = 'Please enter a valid email address or leave blank.';
  }
  if (!BACKGROUND_OPTIONS.includes(values.background)) {
    errors.background = 'Please select one option.';
  }
  return errors;
}

export const EnrollmentModal: React.FC<EnrollmentModalProps> = ({ open, source, onClose }) => {
  const [form, setForm] = useState<FormState>(INITIAL_FORM);
  const [errors, setErrors] = useState<Partial<Record<keyof FormState, string>>>({});
  const [submittedRef, setSubmittedRef] = useState<string | null>(null);
  const [redirectSeconds, setRedirectSeconds] = useState(5);

  const hasGateway = Boolean(PROGRAM_CONFIG.integrations.paymentGatewayUrl.trim());
  const earlyPrice = formatINR(PROGRAM_CONFIG.pricing.earlyEnrollment);

  useEffect(() => {
    if (!open) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') onClose();
    };
    document.addEventListener('keydown', onKey);
    return () => document.removeEventListener('keydown', onKey);
  }, [open, onClose]);

  useEffect(() => {
    if (open) document.body.classList.add('modal-open');
    else document.body.classList.remove('modal-open');
    return () => document.body.classList.remove('modal-open');
  }, [open]);

  useEffect(() => {
    if (!submittedRef || !open || !hasGateway) return;
    if (redirectSeconds <= 0) {
      try {
        window.location.assign(PROGRAM_CONFIG.integrations.paymentGatewayUrl);
      } catch {
        // Direct link inside dialog remains clickable
      }
      return;
    }
    const timer = window.setTimeout(() => {
      setRedirectSeconds((prev) => Math.max(0, prev - 1));
    }, 1000);
    return () => window.clearTimeout(timer);
  }, [submittedRef, open, hasGateway, redirectSeconds]);

  const handleClose = () => {
    setSubmittedRef(null);
    setRedirectSeconds(5);
    setErrors({});
    onClose();
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const errs = validate(form);
    setErrors(errs);
    if (Object.keys(errs).length > 0) return;

    const attribution = captureAttribution();
    const eventId = trackLeadSubmission(source);
    const refCode = `DS-AR-${new Date().toISOString().slice(2, 10).replace(/-/g, '')}-${Math.floor(1000 + Math.random() * 9000)}`;

    try {
      window.sessionStorage.setItem(
        'divyashakti_enrollment_draft',
        JSON.stringify({
          refCode,
          eventId,
          source,
          fullName: form.fullName.trim(),
          phone: form.phone.replace(/\D+/g, '').slice(-10),
          city: form.city.trim(),
          email: form.email.trim(),
          background: form.background,
          program: PROGRAM_CONFIG.programTitle,
          fee: PROGRAM_CONFIG.pricing.earlyEnrollment,
          attribution,
          recordedAt: new Date().toISOString(),
        }),
      );
    } catch {
      // Ignore storage quota errors
    }

    if (hasGateway) {
      trackInitiateCheckout();
    }
    setRedirectSeconds(5);
    setSubmittedRef(refCode);
  };

  return (
    <div
      className="enrol-modal-backdrop"
      id="enrol-modal"
      role="dialog"
      aria-modal="true"
      aria-labelledby="enrol-modal-title"
      hidden={!open}
      onClick={(e) => {
        if (e.target === e.currentTarget) handleClose();
      }}
    >
      <div className="enrol-modal-dialog split-modal-dialog">
        <div className="split-modal-media" aria-hidden="true">
          <img
            src={PROGRAM_CONFIG.assets.heroAngelArt}
            alt="Three serene luminous angels representing Angel Reiki Healing"
            className="split-modal-img"
            referrerPolicy="no-referrer"
          />
        </div>

        <div className="split-modal-content">
          <button
            type="button"
            className="enrol-modal-close"
            aria-label="Close enrollment form"
            onClick={handleClose}
          >
            &times;
          </button>

          <div className="modal-logo-wrap">
            <BrandMark variant="header" />
          </div>
          <h3 className="split-modal-title" id="enrol-modal-title">
            Secure Your Enrollment
          </h3>
          <p className="split-modal-sub">
            {PROGRAM_CONFIG.programTitle} · {PROGRAM_CONFIG.duration} Live Online · Early Offer {earlyPrice}
          </p>

          {submittedRef ? (
            <div className="form-grid">
              <div className="form-alert form-alert-success" role="status">
                Learner details recorded (Ref: <strong>{submittedRef}</strong>).{' '}
                {hasGateway ? (
                  <>
                    Redirecting to the official payment gateway in{' '}
                    <strong className="tabular-nums">
                      {redirectSeconds} {redirectSeconds === 1 ? 'second' : 'seconds'}
                    </strong>
                    ...
                  </>
                ) : (
                  <>
                    No payment has been charged and no transaction has been created yet. Connect the official DivyaShakti {earlyPrice} payment gateway URL in <code>src/config/programConfig.ts</code> (or <code>VITE_PAYMENT_GATEWAY_URL</code>) to activate live checkout.
                  </>
                )}
              </div>

              {hasGateway && (
                <a
                  href={PROGRAM_CONFIG.integrations.paymentGatewayUrl}
                  target="_top"
                  rel="noopener noreferrer"
                  onClick={() => trackInitiateCheckout()}
                  className="btn btn-primary btn-lg btn-block split-modal-cta"
                >
                  PROCEED TO PAYMENT - {earlyPrice}
                  <ArrowRight size={17} strokeWidth={2.3} aria-hidden="true" />
                </a>
              )}

              <button
                type="button"
                className="btn btn-outline-dark btn-sm"
                onClick={() => {
                  setSubmittedRef(null);
                  setRedirectSeconds(5);
                }}
              >
                Edit Details
              </button>
            </div>
          ) : (
            <form onSubmit={handleSubmit} noValidate>
              <div className="split-form-stack">
                <div className="form-field">
                  <div className={`split-input-wrap${errors.fullName ? ' is-invalid' : ''}`}>
                    <User size={17} strokeWidth={1.9} className="split-input-icon" aria-hidden="true" />
                    <input
                      type="text"
                      id="enrol-full-name"
                      aria-label="Name"
                      className="split-input"
                      placeholder="Name"
                      value={form.fullName}
                      onChange={(e) => {
                        setForm({ ...form, fullName: e.target.value });
                        if (errors.fullName) setErrors({ ...errors, fullName: undefined });
                      }}
                    />
                  </div>
                  {errors.fullName && <span className="field-error">{errors.fullName}</span>}
                </div>

                <div className="form-field">
                  <div className={`split-input-wrap split-phone-wrap${errors.phone ? ' is-invalid' : ''}`}>
                    <span className="split-phone-prefix">
                      <Phone size={16} strokeWidth={1.9} aria-hidden="true" />
                      <span>+91</span>
                    </span>
                    <input
                      type="tel"
                      id="enrol-whatsapp"
                      aria-label="Mobile / WhatsApp Number"
                      className="split-input"
                      placeholder="Mobile / WhatsApp Number"
                      value={form.phone}
                      onChange={(e) => {
                        setForm({ ...form, phone: e.target.value });
                        if (errors.phone) setErrors({ ...errors, phone: undefined });
                      }}
                    />
                  </div>
                  {errors.phone && <span className="field-error">{errors.phone}</span>}
                </div>

                <div className="form-field">
                  <div className={`split-input-wrap${errors.email ? ' is-invalid' : ''}`}>
                    <Mail size={17} strokeWidth={1.9} className="split-input-icon" aria-hidden="true" />
                    <input
                      type="email"
                      id="enrol-email"
                      aria-label="Email ID (optional)"
                      className="split-input"
                      placeholder="Email ID (optional)"
                      value={form.email}
                      onChange={(e) => {
                        setForm({ ...form, email: e.target.value });
                        if (errors.email) setErrors({ ...errors, email: undefined });
                      }}
                    />
                  </div>
                  {errors.email && <span className="field-error">{errors.email}</span>}
                </div>

                <div className="form-field">
                  <div className={`split-input-wrap${errors.city ? ' is-invalid' : ''}`}>
                    <MapPin size={17} strokeWidth={1.9} className="split-input-icon" aria-hidden="true" />
                    <input
                      type="text"
                      id="enrol-city"
                      aria-label="City (optional)"
                      className="split-input"
                      placeholder="City (optional)"
                      value={form.city}
                      onChange={(e) => {
                        setForm({ ...form, city: e.target.value });
                        if (errors.city) setErrors({ ...errors, city: undefined });
                      }}
                    />
                  </div>
                  {errors.city && <span className="field-error">{errors.city}</span>}
                </div>

                <div className="form-field">
                  <select
                    id="enrol-background"
                    aria-label="What best describes you?"
                    className={`form-select split-select${errors.background ? ' is-invalid' : ''}`}
                    value={form.background}
                    onChange={(e) => {
                      setForm({ ...form, background: e.target.value });
                      if (errors.background) setErrors({ ...errors, background: undefined });
                    }}
                  >
                    <option value="">What best describes you?</option>
                    {BACKGROUND_OPTIONS.map((opt) => (
                      <option key={opt} value={opt}>
                        {opt}
                      </option>
                    ))}
                  </select>
                  {errors.background && <span className="field-error">{errors.background}</span>}
                </div>

                <button type="submit" className="btn btn-primary btn-lg btn-block split-modal-cta">
                  {hasGateway
                    ? `Proceed to Payment - ${earlyPrice}`
                    : `Submit Enrollment Request - ${earlyPrice}`}
                  <ArrowRight size={17} strokeWidth={2.3} aria-hidden="true" />
                </button>
              </div>
            </form>
          )}

          <ul className="split-trust-list">
            <li>
              <span className="split-trust-check" aria-hidden="true">
                <Check size={12} strokeWidth={3} />
              </span>
              <span>3-Day Live Program · Early Offer {earlyPrice}</span>
            </li>
            <li>
              <span className="split-trust-check" aria-hidden="true">
                <Check size={12} strokeWidth={3} />
              </span>
              <span>Teaching Occult Sciences since 2026 (100+ Modalities)</span>
            </li>
          </ul>

          <button type="button" className="split-dismiss-link" onClick={handleClose}>
            Not now? Close this, you can fill it anytime later.
          </button>
        </div>
      </div>
    </div>
  );
};
