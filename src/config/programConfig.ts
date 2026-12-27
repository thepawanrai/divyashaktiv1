export interface ProgramConfig {
  brandName: string;
  tagline: string;
  programTitle: string;
  programShortTitle: string;
  mentorName: string;
  mentorRoles: string;
  duration: string;
  format: string;
  pricing: {
    earlyEnrollment: number;
    regularEnrollment: number;
    marketReference: number;
    currencySymbol: string;
    currencyCode: string;
  };
  earlyEnrollmentBonus: {
    title: string;
    standaloneValue: number;
    deadlineLabel: string;
    cutoffIso: string;
  };
  /**
   * Editable asset paths - upload the exact official DivyaShakti logo and
   * Kkomal Gupta portrait into /public/assets/images/ without altering artwork.
   */
  assets: {
    logoUrl: string;
    faviconUrl: string;
    socialLogoUrl: string;
    mentorPhotoUrl: string;
    heroAngelArt: string;
    introAngelicArt: string;
    archangelMichaelArt: string;
    offerWingsArt: string;
    finalCtaSanctuaryArt: string;
  };
  /**
   * Editable integration endpoints - leave empty until official DivyaShakti
   * payment link, WhatsApp number, and tracking IDs are confirmed.
   * No Gyankul/Nitika links or fabricated account details are stored here.
   */
  integrations: {
    paymentGatewayUrl: string;
    whatsappNumber: string;
    supportEmail: string;
    metaPixelId: string;
    gaMeasurementId: string;
  };
}

export const PROGRAM_CONFIG: ProgramConfig = {
  brandName: 'DivyaShakti Occult Sciences',
  tagline: 'Discover the Divine Power.',
  programTitle: 'Angel Reiki Healing Program',
  programShortTitle: 'Angel Reiki',
  mentorName: 'Kkomal Gupta',
  mentorRoles: 'Astrologer | Numerologist | Tarot Reader | Healer | 100+ Occult Modalities Coach',
  duration: '3 Days',
  format: 'Live Online Group Learning Program',
  pricing: {
    earlyEnrollment: 1555,
    regularEnrollment: 2555,
    marketReference: 3555,
    currencySymbol: '₹',
    currencyCode: 'INR',
  },
  earlyEnrollmentBonus: {
    title: 'Angel Nitika Masterclass',
    standaloneValue: 888,
    deadlineLabel: '29 December 2026',
    cutoffIso: '2026-12-29T23:59:59+05:30',
  },
  assets: {
    logoUrl: import.meta.env.VITE_DIVYASHAKTI_LOGO_URL || '/assets/images/divyashakti-logo.png',
    faviconUrl: '/assets/images/divyashakti-favicon.png',
    socialLogoUrl: '/assets/images/divyashakti-social-logo.png',
    mentorPhotoUrl: import.meta.env.VITE_MENTOR_PHOTO_URL || '/assets/images/mentor-kkomal-gupta.jpg',
    heroAngelArt: '/src/assets/images/hero_three_angels_1798342683781.jpg',
    introAngelicArt: '/src/assets/images/intro_angelic_light_1798339625257.jpg',
    archangelMichaelArt: '/src/assets/images/bonus_archangel_michael_1798339629037.jpg',
    offerWingsArt: '/src/assets/images/offer_celestial_gold_1798339627661.jpg',
    finalCtaSanctuaryArt: '/src/assets/images/final_cta_sanctuary_1798339627700.jpg',
  },
  integrations: {
    paymentGatewayUrl: import.meta.env.VITE_PAYMENT_GATEWAY_URL || '',
    whatsappNumber: import.meta.env.VITE_WHATSAPP_NUMBER || '',
    supportEmail: import.meta.env.VITE_SUPPORT_EMAIL || '',
    metaPixelId: import.meta.env.VITE_META_PIXEL_ID || '',
    gaMeasurementId: import.meta.env.VITE_GA_MEASUREMENT_ID || '',
  },
};

export function formatINR(amount: number): string {
  return `${PROGRAM_CONFIG.pricing.currencySymbol}${amount.toLocaleString('en-IN')}`;
}

export function getWhatsAppEnquiryUrl(): string | null {
  const digits = PROGRAM_CONFIG.integrations.whatsappNumber.replace(/\D+/g, '');
  if (digits.length < 10) return null;
  const fullNumber = digits.length === 10 ? `91${digits}` : digits;
  const message = encodeURIComponent(
    `Hello ${PROGRAM_CONFIG.brandName}, I have an enquiry regarding the ${PROGRAM_CONFIG.programTitle} mentored by ${PROGRAM_CONFIG.mentorName}.`,
  );
  return `https://wa.me/${fullNumber}?text=${message}`;
}
