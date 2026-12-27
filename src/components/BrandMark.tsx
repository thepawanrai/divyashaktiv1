import React, { useState } from 'react';
import { PROGRAM_CONFIG } from '../config/programConfig';

interface BrandMarkProps {
  variant?: 'header' | 'platform' | 'footer';
}

/**
 * Renders the exact official DivyaShakti Occult Sciences logos:
 * - Header & Footer: horizontal web logo (divyashakti-logo.png) at natural aspect ratio
 * - Platform Card: square social logo (divyashakti-social-logo.png) on seamless black
 * Never distorts, crops, or recolors the official logo artwork.
 */
export const BrandMark: React.FC<BrandMarkProps> = ({ variant = 'header' }) => {
  const [logoFailed, setLogoFailed] = useState(false);

  if (variant === 'platform') {
    if (!logoFailed) {
      return (
        <div className="ds-social-logo-frame">
          <img
            src={PROGRAM_CONFIG.assets.socialLogoUrl}
            alt={`${PROGRAM_CONFIG.brandName} Official Logo`}
            className="ds-social-logo-img"
            referrerPolicy="no-referrer"
            width={156}
            height={156}
            onError={() => setLogoFailed(true)}
          />
        </div>
      );
    }
    return (
      <span className="platform-logo-fallback" aria-label={PROGRAM_CONFIG.brandName}>
        DS
      </span>
    );
  }

  if (variant === 'footer') {
    if (!logoFailed) {
      return (
        <img
          src={PROGRAM_CONFIG.assets.logoUrl}
          alt={PROGRAM_CONFIG.brandName}
          className="ds-web-logo ds-web-logo-footer"
          referrerPolicy="no-referrer"
          onError={() => setLogoFailed(true)}
        />
      );
    }
    return <span className="brand-wordmark">{PROGRAM_CONFIG.brandName}</span>;
  }

  return (
    <span className="brand-lockup">
      {!logoFailed ? (
        <img
          src={PROGRAM_CONFIG.assets.logoUrl}
          alt={PROGRAM_CONFIG.brandName}
          className="ds-web-logo ds-web-logo-header"
          referrerPolicy="no-referrer"
          onError={() => setLogoFailed(true)}
        />
      ) : (
        <>
          <span className="brand-fallback-badge" aria-hidden="true">
            DS
          </span>
          <span className="brand-wordmark">DivyaShakti</span>
        </>
      )}
    </span>
  );
};
