<?php
declare(strict_types=1);

/**
 * Gyankul Occult World - Central Configuration File
 *
 * All course dates, pricing, trainer bios, tracking IDs, and payment endpoints
 * are managed from this single source of truth.
 *
 * For Hostinger deployment: copy config.local.example.php to config.local.php
 * (outside git / protected by .htaccess) to set your MySQL password, Meta CAPI
 * token, and Razorpay webhook secret without editing source code.
 */

if (defined('GOW_CONFIG_LOADED')) {
    return;
}
define('GOW_CONFIG_LOADED', true);

// Load optional untracked local overrides (database credentials, secrets)
$localConfigPath = __DIR__ . '/config.local.php';
if (is_file($localConfigPath)) {
    require_once $localConfigPath;
}

if (!function_exists('gow_env')) {
    function gow_env(string $key, string $default = ''): string
    {
        if (defined($key)) {
            return (string) constant($key);
        }
        $val = getenv($key);
        return ($val !== false && $val !== '') ? (string) $val : $default;
    }
}

// ============================================================================
// 1. BRAND & SITE IDENTITY
// ============================================================================
define('BRAND_NAME', 'Gyankul Occult World');
define('COURSE_NAME', 'Nitika Wealth Ritual Course');
define('COURSE_FULL_TITLE', 'Professional Nitika Wealth Ritual Course');
define('COURSE_CATEGORY', 'Professional Occult Science Masterclass');
define('SITE_URL', rtrim(gow_env('GOW_SITE_URL', 'https://yourdomain.com'), '/'));
define('CANONICAL_URL', SITE_URL . '/');
define('BRAND_LOGO', 'assets/images/logo.jpg');
define('SOCIAL_SHARE_IMAGE', 'assets/images/course-banner.svg');

// ============================================================================
// 2. COURSE SCHEDULE, PRICING & OFFER DETAILS (CONFIGURABLE)
// ============================================================================
define('COURSE_PRICE', 1391);
define('COURSE_CURRENCY', 'INR');
define('COURSE_START_DATE', '2026-11-27'); // ISO YYYY-MM-DD
define('COURSE_START_DATE_DISPLAY', '27 November 2026');
define('TOTAL_CLASSES', 4);
define('COURSE_DURATION_NOTE', 'Structured across ' . TOTAL_CLASSES . ' live interactive sessions'); // Configurable until full schedule confirmed
define('COURSE_TIME', '09:03 PM'); // Confirm timing before publishing
define('COURSE_TIMEZONE', 'IST');
define('COURSE_LANGUAGE', 'Hindi');
define('RECORDING_ACCESS', '3 Years');
define('PDF_NOTES', true);
define('CERTIFICATE', true);

// ============================================================================
// 3. PAYMENT & CONTACT ENDPOINTS
// ============================================================================
define('UPI_NUMBER', '7837312919');
define('UPI_VPA', gow_env('GOW_UPI_VPA', '')); // Optional: set verified UPI VPA e.g. '7837312919@okaxis' only when confirmed
define('PAYMENT_URL', 'https://rzp.io/rzp/jZRo808O');
define('WHATSAPP_NUMBER', '7837751931');
define('WHATSAPP_QUERY_NUMBER', gow_env('GOW_WHATSAPP_QUERY_NUMBER', '7891129913'));
define('SUPPORT_EMAIL', gow_env('GOW_SUPPORT_EMAIL', 'support@gyankuloccultworld.com'));

// ============================================================================
// 4. VIDEO SALES LETTER (VSL) CONFIGURATION
// ============================================================================
// Set GOW_VSL_URL to your YouTube or Vimeo URL (configured to official Nitika VSL on YouTube)
define('NITIKA_VSL_URL', gow_env('GOW_VSL_URL', 'https://www.youtube.com/watch?v=kDsBkGtQUFo'));
define('VSL_URL', NITIKA_VSL_URL);
define('VSL_DUMMY_MP4', 'assets/media/nitika-vsl-dummy.mp4');
define('VSL_DURATION_LABEL', 'Watch Course Overview');
define('VSL_THUMBNAIL', 'assets/images/vsl-banner.png');

// ============================================================================
// 5. TRAINER PROFILES (FROM OFFICIAL NITIKA CREATIVE)
// ============================================================================
define('TRAINER_PHOTOS', [
    'trainer_1' => gow_env('GOW_TRAINER_1_PHOTO', 'assets/images/trainer-ejoytti.jpg'),
    'trainer_2' => gow_env('GOW_TRAINER_2_PHOTO', 'assets/images/trainer-tarunn.jpg'),
]);

$GOW_TRAINERS = [
    [
        'id'          => 'trainer-1',
        'name'        => gow_env('GOW_TRAINER_1_NAME', 'Ejoytti Arohra'),
        'designation' => gow_env('GOW_TRAINER_1_DESIGNATION', 'Numerology & Remedy Expert'),
        'biography'   => gow_env('GOW_TRAINER_1_BIO', 'Course mentor guiding learners through Nitika concepts, sigils, ENN mantra, and structured wealth ritual practices.'),
        'photo'       => TRAINER_PHOTOS['trainer_1'],
    ],
    [
        'id'          => 'trainer-2',
        'name'        => gow_env('GOW_TRAINER_2_NAME', 'Tarunn Kalra'),
        'designation' => gow_env('GOW_TRAINER_2_DESIGNATION', 'Numerology, Astrology & Vastu Expert'),
        'biography'   => gow_env('GOW_TRAINER_2_BIO', 'Course mentor specializing in invocation frameworks, altar symbolism, and empowerment of Nitika ritual tools.'),
        'photo'       => TRAINER_PHOTOS['trainer_2'],
    ],
];

// ============================================================================
// 6. META PIXEL & CONVERSIONS API CONFIGURATION
// ============================================================================
define('META_PIXEL_ID', gow_env('GOW_META_PIXEL_ID', '')); // e.g. '123456789012345'
define('META_CAPI_ACCESS_TOKEN', gow_env('GOW_META_CAPI_TOKEN', '')); // Server-only. Never expose to JS!
define('META_CAPI_TEST_EVENT_CODE', gow_env('GOW_META_TEST_CODE', '')); // Optional for Meta Events Manager testing
define('META_API_VERSION', 'v21.0');

// ============================================================================
// 7. RAZORPAY WEBHOOK & PAYMENT VERIFICATION SECRETS
// ============================================================================
define('RAZORPAY_WEBHOOK_SECRET', gow_env('GOW_RAZORPAY_WEBHOOK_SECRET', ''));

// ============================================================================
// 7B. GOOGLE SHEETS API v4 & WEBHOOK LEAD SYNC (SERVER-SIDE ONLY)
// ============================================================================
define('GOOGLE_SHEET_ID', gow_env('GOW_GOOGLE_SHEET_ID', ''));
define('GOOGLE_SHEET_RANGE', gow_env('GOW_GOOGLE_SHEET_RANGE', 'Sheet1!A:Q'));
define('GOOGLE_CLIENT_EMAIL', gow_env('GOW_GOOGLE_CLIENT_EMAIL', ''));
define('GOOGLE_PRIVATE_KEY', gow_env('GOW_GOOGLE_PRIVATE_KEY', ''));
define('GOOGLE_SHEET_WEBHOOK_URL', gow_env('GOW_GOOGLE_SHEET_WEBHOOK_URL', ''));

// ============================================================================
// 8. MYSQL DATABASE CONFIGURATION (SERVER-SIDE ONLY)
// ============================================================================
define('DB_HOST', gow_env('GOW_DB_HOST', 'localhost'));
define('DB_PORT', gow_env('GOW_DB_PORT', '3306'));
define('DB_NAME', gow_env('GOW_DB_NAME', 'gyankul_nitika'));
define('DB_USER', gow_env('GOW_DB_USER', ''));
define('DB_PASS', gow_env('GOW_DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

// ============================================================================
// 9. FILE UPLOAD & SECURITY SETTINGS
// ============================================================================
// Store uploaded payment screenshots and service account keys outside public_html when possible
$defaultPrivateRoot = dirname(__DIR__) . '/private_uploads';
if (!is_dir($defaultPrivateRoot)) {
    $defaultPrivateRoot = __DIR__ . '/private_uploads';
}
$defaultPrivateDir = $defaultPrivateRoot . '/receipts';
define('PRIVATE_UPLOAD_DIR', gow_env('GOW_UPLOAD_DIR', $defaultPrivateDir));
define('GOOGLE_SERVICE_ACCOUNT_JSON', gow_env('GOW_GOOGLE_SERVICE_ACCOUNT_JSON', $defaultPrivateRoot . '/google-service-account.json'));
define('MAX_RECEIPT_BYTES', 5 * 1024 * 1024); // 5 MB
define('APP_TIMEZONE', 'Asia/Kolkata');

date_default_timezone_set(APP_TIMEZONE);
