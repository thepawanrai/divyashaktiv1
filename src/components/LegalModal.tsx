import React, { useEffect } from 'react';
import { formatINR, PROGRAM_CONFIG } from '../config/programConfig';

export type LegalTab = 'privacy' | 'terms' | 'refund';

interface LegalModalProps {
  active: LegalTab | null;
  onClose: () => void;
}

export const LegalModal: React.FC<LegalModalProps> = ({ active, onClose }) => {
  useEffect(() => {
    if (!active) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') onClose();
    };
    document.addEventListener('keydown', onKey);
    return () => document.removeEventListener('keydown', onKey);
  }, [active, onClose]);

  useEffect(() => {
    if (active) document.body.classList.add('modal-open');
    else document.body.classList.remove('modal-open');
    return () => document.body.classList.remove('modal-open');
  }, [active]);

  const earlyPrice = formatINR(PROGRAM_CONFIG.pricing.earlyEnrollment);
  const supportEmail = PROGRAM_CONFIG.integrations.supportEmail || '[Official DivyaShakti Support Email]';

  return (
    <div
      className="enrol-modal-backdrop"
      id="legal-modal"
      role="dialog"
      aria-modal="true"
      aria-labelledby="legal-modal-title"
      hidden={!active}
      onClick={(e) => {
        if (e.target === e.currentTarget) onClose();
      }}
    >
      <div className="enrol-modal-dialog legal-prose" style={{ maxWidth: 620 }}>
        <button
          type="button"
          className="enrol-modal-close"
          aria-label="Close legal policy"
          onClick={onClose}
        >
          &times;
        </button>

        {active === 'privacy' && (
          <>
            <span className="status-label status-label-info">Legal &amp; Compliance</span>
            <h3
              className="pay-box-title"
              id="legal-modal-title"
              style={{ textAlign: 'left', paddingLeft: 0, fontSize: 24, whiteSpace: 'normal' }}
            >
              Privacy Policy
            </h3>
            <p>
              <strong>Organization:</strong> {PROGRAM_CONFIG.brandName}
            </p>
            <h2>1. Information We Collect</h2>
            <p>
              When you register for the {PROGRAM_CONFIG.programTitle}, we collect the information you voluntarily provide, including your full name, mobile/WhatsApp number, city, email ID, and learning background.
            </p>
            <h2>2. How We Use Your Information</h2>
            <p>
              Your details are used strictly to process your program enrollment, verify your {earlyPrice} fee payment once checkout is connected, and share official program instructions from {PROGRAM_CONFIG.brandName}. We do not sell or rent personal contact details to third parties.
            </p>
            <h2>3. Contact</h2>
            <p>For privacy inquiries or data requests, contact {supportEmail}.</p>
          </>
        )}

        {active === 'terms' && (
          <>
            <span className="status-label status-label-info">Program Governance</span>
            <h3
              className="pay-box-title"
              id="legal-modal-title"
              style={{ textAlign: 'left', paddingLeft: 0, fontSize: 24, whiteSpace: 'normal' }}
            >
              Terms and Conditions
            </h3>
            <p>
              <strong>Organization:</strong> {PROGRAM_CONFIG.brandName} · <strong>Program:</strong> {PROGRAM_CONFIG.programTitle}
            </p>
            <h2>1. Enrollment &amp; Confirmation</h2>
            <p>
              Submitting the registration form generates an enquiry reference only. Enrollment is confirmed strictly after verified payment of the applicable program fee ({earlyPrice} early enrollment; ₹2,555 regular enrollment).
            </p>
            <h2>2. Early Enrollment Bonus Condition</h2>
            <p>
              The complimentary {PROGRAM_CONFIG.earlyEnrollmentBonus.title} (standalone value {formatINR(PROGRAM_CONFIG.earlyEnrollmentBonus.standaloneValue)}) applies strictly to qualifying enrollments completed before {PROGRAM_CONFIG.earlyEnrollmentBonus.deadlineLabel}. Enrollments completed after this deadline do not automatically include this bonus.
            </p>
            <h2>3. Educational &amp; Spiritual Nature</h2>
            <p>
              Angel Reiki is presented as a spiritual learning and personal practice modality. It is educational in nature and does not replace medical, psychological, or legal advice, nor guarantee specific external outcomes.
            </p>
          </>
        )}

        {active === 'refund' && (
          <>
            <span className="status-label status-label-info">Enrollment Policy</span>
            <h3
              className="pay-box-title"
              id="legal-modal-title"
              style={{ textAlign: 'left', paddingLeft: 0, fontSize: 24, whiteSpace: 'normal' }}
            >
              Refund Policy
            </h3>
            <p>
              <strong>Organization:</strong> {PROGRAM_CONFIG.brandName} · <strong>Program:</strong> {PROGRAM_CONFIG.programTitle}
            </p>
            <h2>1. Official Policy Notice</h2>
            <p>
              [Insert official refund policy text confirmed by {PROGRAM_CONFIG.brandName} before live payment launch.]
            </p>
            <h2>2. Duplicate or Failed Transactions</h2>
            <p>
              If any payment is debited twice or remains pending after checkout is live, contact {supportEmail} with your transaction details for reconciliation.
            </p>
          </>
        )}
      </div>
    </div>
  );
};
