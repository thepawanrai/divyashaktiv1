# Gyankul Occult World - Hostinger Shared Hosting Deployment Guide

This package contains the standalone **PHP 8.1+ / MySQL PDO / HTML5 / CSS3 / Vanilla JavaScript** website inside `public_html/` (with zero Node.js, React, or Express required in production).

> **Note on Google AI Studio Preview vs. Live PHP Hosting:**
> Google AI Studio's cloud preview sandbox only runs Node.js/Vite and does not have a PHP or MySQL runtime installed. Because of that platform constraint, `src/` and `index.html` exist solely to power the live visual preview inside AI Studio. Your actual deployable production website is the pure **PHP + HTML + CSS + JS + MySQL** codebase inside `public_html/`, `database/`, `google-apps-script/`, and `private_uploads/`.

---

## 1. Hostinger Requirements Checklist

- **PHP Version:** PHP 8.1 or PHP 8.2 (configure in Hostinger hPanel -> *Advanced -> PHP Configuration*)
- **Database:** MySQL 8.0+ or MariaDB 10.4+
- **PHP Extensions:** `pdo_mysql`, `curl`, `fileinfo`, `mbstring` (enabled by default on Hostinger)
- **SSL Certificate:** Active HTTPS on your domain

---

## 2. Database Setup (Hostinger hPanel)

1. Log in to **Hostinger hPanel** -> **Databases** -> **Management**.
2. Create a new MySQL database and user (note down your Database Name, Username, and Password).
3. Open **phpMyAdmin** for the newly created database.
4. Click **Import**, upload `database/schema.sql`, and click **Go**.
   *(If Hostinger restricts `CREATE DATABASE` inside phpMyAdmin, select your database first and remove the top `CREATE DATABASE` / `USE` lines before importing.)*

---

## 3. Uploading Source Files

### Option A - Standard Upload (Recommended for Hostinger File Manager / SFTP)
1. Open Hostinger **File Manager** (or connect via SFTP/FTP).
2. Upload the contents of `public_html/` directly into your domain's `public_html/` folder (so `index.php` sits directly inside `public_html/`).
3. Upload `private_uploads/` **one level above `public_html/`** (in your home directory alongside `public_html/`) so payment receipt screenshots are never publicly reachable via HTTP.
   - Verify permissions on `private_uploads/receipts` are writable by PHP (`750` or `755`).

### Option B - GitHub / Full-Repository Deployment
If you connect the entire repository directly to Apache/Hostinger PHP hosting:
- The root `.htaccess` automatically blocks `src/`, `package.json`, `database/`, and `private_uploads/` from HTTP access and internally serves `public_html/index.php` directly at your domain root.
- Do **not** deploy this repository as a Node.js app on Hostinger - deploy it on standard **PHP / Apache** hosting.

---

## 4. Environment & Credentials Configuration

1. Inside `public_html/`, copy `config.local.example.php` to `config.local.php`.
2. Edit `public_html/config.local.php` and fill in:
   - `GOW_SITE_URL` (e.g., `https://gyankuloccultworld.com`)
   - `GOW_DB_HOST` (`localhost`), `GOW_DB_NAME`, `GOW_DB_USER`, `GOW_DB_PASS`
   - `GOW_META_PIXEL_ID` (your Meta Pixel ID)
   - `GOW_META_CAPI_TOKEN` (your Meta Conversions API system token - kept server-side only)
   - `GOW_RAZORPAY_WEBHOOK_SECRET` (secret created in Razorpay Dashboard -> Webhooks)
   - `GOW_GOOGLE_SHEET_ID` (your Google Sheet ID from `https://docs.google.com/spreadsheets/d/<ID>/edit`) and Service Account credentials (`private_uploads/google-service-account.json`, or `GOW_GOOGLE_CLIENT_EMAIL` + `GOW_GOOGLE_PRIVATE_KEY`)
   - *(Optional alternative)* `GOW_GOOGLE_SHEET_WEBHOOK_URL` (Google Apps Script Web App URL from `google-apps-script/Code.gs`)
   - `GOW_VSL_URL` (already defaults to `https://www.youtube.com/watch?v=kDsBkGtQUFo`)
   - `GOW_TRAINER_1_*` and `GOW_TRAINER_2_*` (verified trainer names, designations, bios, and photo paths in `assets/images/`)

### Setting Up Real-Time Google Sheets API v4 Lead Sync

1. In **Google Cloud Console**, enable the **Google Sheets API** and create a **Service Account** with a JSON key.
2. Upload the downloaded JSON file to `private_uploads/google-service-account.json` (or copy `client_email` and `private_key` into `GOW_GOOGLE_CLIENT_EMAIL` / `GOW_GOOGLE_PRIVATE_KEY` in `config.local.php`).
3. Open your target Google Sheet, click **Share**, and grant **Editor** access to the Service Account `client_email`.
4. Copy the Spreadsheet ID from the URL (`https://docs.google.com/spreadsheets/d/<ID>/edit`) into `GOW_GOOGLE_SHEET_ID` inside `config.local.php` (uses range `Sheet1!A:Q`).
*(Fallback option: if you prefer Google Apps Script instead of a Service Account, paste `google-apps-script/Code.gs` into Extensions -> Apps Script, deploy as a Web App, and set `GOW_GOOGLE_SHEET_WEBHOOK_URL`.)*

*(Direct browser access to `config.php` and `config.local.php` is blocked by `.htaccess`.)*

---

## 5. First-Time Admin Setup

1. Visit `https://yourdomain.com/admin/login.php`.
2. When no administrator exists yet, a one-time **Initial Admin Setup** screen appears.
3. Create your Super Admin username, email, and strong password (10+ characters).
4. Once created, the setup screen permanently locks and switches to standard login.

---

## 6. Razorpay Webhook & Meta Tracking Verification

1. In **Razorpay Dashboard -> Settings -> Webhooks**, add webhook URL:
   `https://yourdomain.com/api/payment-webhook.php`
2. Enable events: `payment.captured` and `order.paid`.
3. Copy the Webhook Secret into `GOW_RAZORPAY_WEBHOOK_SECRET` inside `config.local.php`.
4. Verify Meta Pixel firing using **Meta Pixel Helper** & **Events Manager -> Test Events**:
   - Landing page: `PageView` + `ViewContent`
   - Video player: `VideoStart`, `Video25`, `Video50`, `Video75`, `VideoComplete`
   - Form submission (`thank-you.php` + server CAPI): `Lead` (deduplicated via `eventID`)
   - Razorpay button click: `InitiateCheckout`
   - Verified payment only (`payment-success.php` + webhook/admin CAPI): `Purchase` (`value: 1391`, `currency: INR`)

---

## 7. Pre-Launch Content Verification

Confirm these items inside `public_html/config.php` or `config.local.php` before sending Meta Ads traffic:
- Batch date (`27 November 2026`), batch time (`09:03 PM` IST), and class count (`4` Classes)
- Trainer 1 & Trainer 2 verified names, designations, bios, and photographs
- Official Refund Policy text in `public_html/refund-policy.php`
- WhatsApp Query CTA (`+91 78911 29913`) & VSL YouTube URL (`GOW_VSL_URL`)
