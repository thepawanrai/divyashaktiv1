<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

gow_require_admin();

$pdo = gow_db();

$totalLeads       = (int) $pdo->query('SELECT COUNT(*) FROM leads')->fetchColumn();
$exitPopupLeads   = (int) $pdo->query('SELECT COUNT(*) FROM leads WHERE lead_source = "exit_popup"')->fetchColumn();
$pendingPayments  = (int) $pdo->query('SELECT COUNT(*) FROM payment_confirmations WHERE verification_status = "pending"')->fetchColumn();
$verifiedPayments = (int) $pdo->query('SELECT COUNT(*) FROM payment_confirmations WHERE verification_status = "verified"')->fetchColumn();
$verifiedRevenue  = (float) $pdo->query('SELECT COALESCE(SUM(amount_inr), 0) FROM payment_confirmations WHERE verification_status = "verified"')->fetchColumn();

$recentLeads = $pdo->query(
    'SELECT id, lead_ref, full_name, whatsapp_number, city, email, lead_source, payment_status, utm_campaign, created_at
     FROM leads ORDER BY id DESC LIMIT 8'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title>Admin Dashboard | <?= gow_esc(BRAND_NAME) ?></title>
  <link rel="icon" type="image/jpeg" href="../<?= gow_esc(BRAND_LOGO) ?>">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/responsive.css">
  <style>
    .admin-bar { background: var(--bg-maroon); color: var(--ink-white); padding: 14px 0; border-bottom: 1px solid rgba(243, 238, 217, 0.2); }
    .admin-bar-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
    .admin-nav { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; font-size: 14px; font-weight: 600; }
    .admin-nav a:hover { color: var(--accent-amber); }
    .kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin: 28px 0 36px; }
    .kpi-box { background: var(--bg-white); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 22px; box-shadow: var(--shadow-card); }
    .kpi-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--ink-muted); }
    .kpi-num { display: block; margin-top: 6px; font-family: var(--font-body); font-variant-numeric: tabular-nums; font-size: 32px; font-weight: 800; color: var(--ink-maroon); }
    .admin-table-wrap { background: var(--bg-white); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); overflow-x: auto; box-shadow: var(--shadow-card); }
    .admin-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .admin-table th, .admin-table td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border-subtle); white-space: nowrap; }
    .admin-table th { background: var(--bg-alt); font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-muted); }
    @media (max-width: 900px) { .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 540px) { .kpi-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body class="gow-body">
  <header class="admin-bar">
    <div class="container admin-bar-inner">
      <div style="display: flex; align-items: center; gap: 10px;">
        <img src="../<?= gow_esc(BRAND_LOGO) ?>" alt="<?= gow_esc(BRAND_NAME) ?>" width="34" height="34" style="border-radius: 50%;">
        <strong><?= gow_esc(BRAND_NAME) ?> - Admin</strong>
      </div>
      <nav class="admin-nav">
        <a href="dashboard.php" style="color: var(--accent-amber);">Dashboard</a>
        <a href="leads.php">Leads &amp; Payments</a>
        <a href="export.php">Export CSV</a>
        <a href="../index.php" target="_blank" rel="noopener noreferrer">View Landing Page</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="section" style="padding-top: 36px;">
    <div class="container">
      <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px;">
        <div>
          <p class="section-kicker" style="margin-bottom: 4px;">Signed in as <?= gow_esc($_SESSION['gow_admin_name'] ?? 'Admin') ?></p>
          <h1 class="section-title" style="margin-bottom: 0;">Course Enrolment Overview</h1>
        </div>
        <a href="leads.php" class="btn btn-primary btn-sm">Manage Leads &amp; Verify Payments</a>
      </div>

      <div class="kpi-grid tabular-nums">
        <div class="kpi-box">
          <span class="kpi-label">Total Leads</span>
          <strong class="kpi-num"><?= $totalLeads ?></strong>
        </div>
        <div class="kpi-box">
          <span class="kpi-label">Exit Popup Leads</span>
          <strong class="kpi-num"><?= $exitPopupLeads ?></strong>
        </div>
        <div class="kpi-box">
          <span class="kpi-label">Pending Verifications</span>
          <strong class="kpi-num"><?= $pendingPayments ?></strong>
        </div>
        <div class="kpi-box">
          <span class="kpi-label">Verified Enrolments</span>
          <strong class="kpi-num"><?= $verifiedPayments ?> (₹<?= number_format($verifiedRevenue) ?>)</strong>
        </div>
      </div>

      <h2 style="font-family: var(--font-display); font-size: 24px; color: var(--ink-primary); margin: 0 0 14px;">Recent Registrations</h2>
      <div class="admin-table-wrap">
        <table class="admin-table tabular-nums">
          <thead>
            <tr>
              <th>Ref</th>
              <th>Name</th>
              <th>WhatsApp</th>
              <th>City</th>
              <th>Email</th>
              <th>Form Source</th>
              <th>Campaign</th>
              <th>Status</th>
              <th>Submitted</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$recentLeads): ?>
              <tr><td colspan="9" style="color: var(--ink-muted);">No registrations recorded yet.</td></tr>
            <?php else: ?>
              <?php foreach ($recentLeads as $lead): ?>
                <tr>
                  <td><?= gow_esc($lead['lead_ref']) ?></td>
                  <td><?= gow_esc($lead['full_name']) ?></td>
                  <td><?= gow_esc($lead['whatsapp_number']) ?></td>
                  <td><?= gow_esc($lead['city']) ?></td>
                  <td><?= gow_esc($lead['email']) ?></td>
                  <td><?= gow_esc($lead['lead_source'] === 'exit_popup' ? 'Exit Popup' : 'CTA Popup') ?></td>
                  <td><?= gow_esc($lead['utm_campaign'] ?: 'Direct') ?></td>
                  <td><strong><?= gow_esc(strtoupper((string) ($lead['payment_status'] ?? 'unpaid'))) ?></strong></td>
                  <td><?= gow_esc($lead['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
