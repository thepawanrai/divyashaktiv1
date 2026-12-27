/**
 * Gyankul Occult World - Google Sheets Lead Sync (Google Apps Script)
 *
 * Setup (takes ~60 seconds):
 * 1. Open your Google Sheet -> Extensions -> Apps Script.
 * 2. Delete any placeholder code and paste this entire script.
 * 3. Click Deploy -> New deployment -> Select type: "Web app".
 *    - Execute as: "Me"
 *    - Who has access: "Anyone"
 * 4. Click Deploy, authorize once, and copy the Web App URL.
 * 5. Paste that URL into GOW_GOOGLE_SHEET_WEBHOOK_URL in public_html/config.local.php
 */

function doPost(e) {
  try {
    var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
    var raw = e && e.postData && e.postData.contents ? e.postData.contents : '{}';
    var data = JSON.parse(raw);

    var headers = [
      'Timestamp',
      'Lead Ref',
      'Full Name',
      'WhatsApp Number',
      'City',
      'Email ID',
      'Lead Source',
      'Course',
      'Course Fee (INR)',
      'UTM Source',
      'UTM Medium',
      'UTM Campaign',
      'UTM Content',
      'UTM Term',
      'fbclid',
      'Landing URL',
      'Join Reason'
    ];

    if (sheet.getLastRow() === 0) {
      sheet.appendRow(headers);
      sheet.getRange(1, 1, 1, headers.length).setFontWeight('bold');
    }

    sheet.appendRow([
      data.timestamp || new Date().toISOString(),
      data.lead_ref || '',
      data.full_name || '',
      data.whatsapp_number ? ("'" + String(data.whatsapp_number)) : '',
      data.city || '',
      data.email || '',
      data.lead_source || 'cta_modal',
      data.course_name || 'Nitika Wealth Ritual Course',
      data.amount_inr || 1391,
      data.utm_source || '',
      data.utm_medium || '',
      data.utm_campaign || '',
      data.utm_content || '',
      data.utm_term || '',
      data.fbclid || '',
      data.landing_url || '',
      data.join_reason || ''
    ]);

    return ContentService
      .createTextOutput(JSON.stringify({ ok: true }))
      .setMimeType(ContentService.MimeType.JSON);
  } catch (err) {
    return ContentService
      .createTextOutput(JSON.stringify({ ok: false, error: String(err) }))
      .setMimeType(ContentService.MimeType.JSON);
  }
}
