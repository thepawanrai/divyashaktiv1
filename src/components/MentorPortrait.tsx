import React, { useState } from 'react';
import { PROGRAM_CONFIG } from '../config/programConfig';

/**
 * Displays the authentic mentor photograph once placed at
 * /public/assets/images/mentor-kkomal-gupta.jpg.
 * Uses the original trainer-photo-placeholder monogram styling when the
 * authentic photo is not yet uploaded - never uses a fake AI-generated face.
 */
export const MentorPortrait: React.FC = () => {
  const [imageFailed, setImageFailed] = useState(false);

  return (
    <div className="trainer-photo-wrap">
      {!imageFailed ? (
        <img
          src={PROGRAM_CONFIG.assets.mentorPhotoUrl}
          alt={`${PROGRAM_CONFIG.mentorName} - Mentor at ${PROGRAM_CONFIG.brandName}`}
          className="trainer-photo-img"
          referrerPolicy="no-referrer"
          width={156}
          height={184}
          onError={() => setImageFailed(true)}
        />
      ) : (
        <div className="trainer-photo-placeholder">
          <span className="trainer-photo-monogram">KG</span>
          <span>Official Photo</span>
        </div>
      )}
    </div>
  );
};
