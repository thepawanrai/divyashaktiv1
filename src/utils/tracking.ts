import { PROGRAM_CONFIG } from '../config/programConfig';

declare global {
  interface Window {
    fbq?: (...args: unknown[]) => void;
    gtag?: (...args: unknown[]) => void;
  }
}

export interface AttributionData {
  utm_source?: string;
  utm_medium?: string;
  utm_campaign?: string;
  utm_content?: string;
  utm_term?: string;
  fbclid?: string;
}

const STORAGE_KEY = 'divyashakti_attribution';
const ATTRIBUTION_KEYS: (keyof AttributionData)[] = [
  'utm_source',
  'utm_medium',
  'utm_campaign',
  'utm_content',
  'utm_term',
  'fbclid',
];

export function captureAttribution(): AttributionData {
  if (typeof window === 'undefined') return {};
  let saved: AttributionData = {};
  try {
    const raw = window.sessionStorage.getItem(STORAGE_KEY);
    if (raw) saved = JSON.parse(raw) as AttributionData;
  } catch {
    saved = {};
  }

  const params = new URLSearchParams(window.location.search);
  ATTRIBUTION_KEYS.forEach((key) => {
    const value = params.get(key);
    if (value) saved[key] = value.slice(0, 250);
  });

  try {
    window.sessionStorage.setItem(STORAGE_KEY, JSON.stringify(saved));
  } catch {
    // Ignore storage quota errors
  }

  return saved;
}

export function generateEventId(prefix: string): string {
  const rand = Math.random().toString(36).slice(2, 10);
  return `${prefix}_${Date.now()}_${rand}`;
}

/**
 * Fires Meta Pixel & GA4 events when the official tracking scripts are loaded.
 * Never fires a Purchase event from a redirect or client-side form submission.
 */
export function trackLeadSubmission(source: string): string {
  const eventId = generateEventId('ds_lead');
  const payload = {
    content_name: PROGRAM_CONFIG.programTitle,
    content_category: 'Spiritual Learning Program',
    value: PROGRAM_CONFIG.pricing.earlyEnrollment,
    currency: PROGRAM_CONFIG.pricing.currencyCode,
    source,
  };

  if (typeof window !== 'undefined' && typeof window.fbq === 'function') {
    window.fbq('track', 'Lead', payload, { eventID: eventId });
  }
  if (typeof window !== 'undefined' && typeof window.gtag === 'function') {
    window.gtag('event', 'generate_lead', {
      currency: PROGRAM_CONFIG.pricing.currencyCode,
      value: PROGRAM_CONFIG.pricing.earlyEnrollment,
      item_name: PROGRAM_CONFIG.programTitle,
    });
  }
  return eventId;
}

export function trackInitiateCheckout(): void {
  const payload = {
    content_name: PROGRAM_CONFIG.programTitle,
    content_type: 'product',
    value: PROGRAM_CONFIG.pricing.earlyEnrollment,
    currency: PROGRAM_CONFIG.pricing.currencyCode,
  };

  if (typeof window !== 'undefined' && typeof window.fbq === 'function') {
    window.fbq('track', 'InitiateCheckout', payload, {
      eventID: generateEventId('ds_checkout'),
    });
  }
  if (typeof window !== 'undefined' && typeof window.gtag === 'function') {
    window.gtag('event', 'begin_checkout', {
      currency: PROGRAM_CONFIG.pricing.currencyCode,
      value: PROGRAM_CONFIG.pricing.earlyEnrollment,
      items: [{ item_name: PROGRAM_CONFIG.programTitle, price: PROGRAM_CONFIG.pricing.earlyEnrollment }],
    });
  }
}
