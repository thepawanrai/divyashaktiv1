<?php
/**
 * Copy this file to config.local.php on your Hostinger server and fill in your
 * real credentials. Keep config.local.php untracked and protected by .htaccess.
 */

define('GOW_SITE_URL', 'https://yourdomain.com');

// MySQL Credentials from Hostinger hPanel -> Databases
define('GOW_DB_HOST', 'localhost');
define('GOW_DB_NAME', 'u123456789_gyankul');
define('GOW_DB_USER', 'u123456789_admin');
define('GOW_DB_PASS', '');

// Meta Pixel & Conversions API (Server-side token is never printed in HTML/JS)
define('GOW_META_PIXEL_ID', '');
define('GOW_META_CAPI_TOKEN', '');
define('GOW_META_TEST_CODE', '');

// Razorpay Webhook Secret (from Razorpay Dashboard -> Webhooks)
define('GOW_RAZORPAY_WEBHOOK_SECRET', '');

// Google Sheets API v4 (Primary - Service Account JWT)
define('GOW_GOOGLE_SHEET_ID', ''); // Spreadsheet ID from docs.google.com/spreadsheets/d/<ID>/edit
define('GOW_GOOGLE_SHEET_RANGE', 'Sheet1!A:Q');
// Option 1: Upload service account JSON to private_uploads/google-service-account.json
// Option 2: Or paste client_email + private_key directly here:
define('GOW_GOOGLE_CLIENT_EMAIL', '');
define('GOW_GOOGLE_PRIVATE_KEY', '');

// Optional fallback: Google Apps Script Web App URL
define('GOW_GOOGLE_SHEET_WEBHOOK_URL', '');

// Course Video Sales Letter (YouTube or Vimeo URL)
define('GOW_VSL_URL', 'https://www.youtube.com/watch?v=kDsBkGtQUFo');

// Course Faculty Profiles (from official Nitika creative)
define('GOW_TRAINER_1_NAME', 'Ejoytti Arohra');
define('GOW_TRAINER_1_DESIGNATION', 'Numerology & Remedy Expert');
define('GOW_TRAINER_1_BIO', 'Course mentor guiding learners through Nitika concepts, sigils, ENN mantra, and structured wealth ritual practices.');
define('GOW_TRAINER_1_PHOTO', 'assets/images/trainer-ejoytti.jpg');

define('GOW_TRAINER_2_NAME', 'Tarunn Kalra');
define('GOW_TRAINER_2_DESIGNATION', 'Numerology, Astrology & Vastu Expert');
define('GOW_TRAINER_2_BIO', 'Course mentor specializing in invocation frameworks, altar symbolism, and empowerment of Nitika ritual tools.');
define('GOW_TRAINER_2_PHOTO', 'assets/images/trainer-tarunn.jpg');
