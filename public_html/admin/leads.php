<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/meta-pixel.php';

gow_require_admin();

$pdo       = gow_db();
$csrfToken = gow_csrf_token();
$flashMsg  = '';
$flashErr  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['verify_payment', 'reject_payment'], true)) {
    if (!gow_verify_csrf($_POST['csrf_token'] ?? null)) {
        $flashErr = 'Security token expired. Please try again.';
    } else {
        $paymentId = (int) ($_POST['payment_id'] ?? 0);
        $action    = (string) $_POST['action'];
        $adminId   = (int) ($_SESSION['gow_admin_id'] ?? 0);

        $pStmt = $pdo->prepare('SELECT * FROM payment_confirmations WHERE id = ? LIMIT 1');
        $pStmt->execute([$paymentId]);
        $payment = $pStmt->fetch();

        if (!$payment) {
            $flashErr = 'Payment record not found.';
        } elseif ($action === 'verify_payment') {
            $eventId = $payment['purchase_event_id'] ?: gow_generate_event_id('Purchase', (string) $payment['confirmation_ref']);
            $upd = $pdo->prepare(
                'UPDATE payment_confirmations
                 SET verification_status = "verified",
                     verification_source = "admin_panel",
                     verified_by_admin_id = ?,
                     verified_at = NOW(),
                     purchase_event_id = ?
                 WHERE id = ?'
            );
            $upd->execute([$adminId, $eventId, $paymentId]);

            if (!empty($payment['lead_id'])) {
                $updLead = $pdo->prepare(
                    'UPDATE leads SET payment_status = "verified", payment_verified_at = NOW(), verified_by_admin_id = ? WHERE id = ?'
                );
                $updLead->execute([$adminId, (int) $payment['lead_id']]);
            }

            if ((int) $payment['purchase_capi_sent'] === 0) {
                $leadMeta = [];
                if (!empty($payment['lead_id'])) {
                    $lm = $pdo->prepare('SELECT fbp, fbc, landing_url FROM leads WHERE id = ? LIMIT 1');
                    $lm->execute([(int) $payment['lead_id']]);
                    $leadMeta = $lm->fetch() ?: [];
                }

                $capiSent = gow_send_capi_event(
                    'Purchase',
                    $eventId,
                    [
                        'full_name'  => $payment['full_name'],
                        'phone'      => $payment['whatsapp_number'],
                        'email'      => $payment['email'],
                        'fbp'        => $leadMeta['fbp'] ?? '',
                        'fbc'        => $leadMeta['fbc'] ?? '',
                        'source_url' => $leadMeta['landing_url'] ?? CANONICAL_URL,
                    ],
                    [
                        'content_name' => COURSE_NAME,
                        'content_type' => 'product',
                        'value'        => (float) $payment['amount_inr'],
                        'currency'     => COURSE_CURRENCY,
                    ],
                    $payment['lead_id'] ? (int) $payment['lead_id'] : null,
                    $paymentId
                );

                if ($capiSent) {
                    $pdo->prepare('UPDATE payment_confirmations SET purchase_capi_sent = 1 WHERE id = ?')->execute([$paymentId]);
                }
            }

            $flashMsg = 'Payment ' . $payment['confirmation_ref'] . ' marked as VERIFIED.';
        } else {
            $upd = $pdo->prepare(
                'UPDATE payment_confirmations SET verification_status = "rejected", verified_by_admin_id = ?, verified_at = NOW() WHERE id = ?'
            );
            $upd->execute([$adminId, $paymentId]);

            if (!empty($payment['lead_id'])) {
                $pdo->prepare('UPDATE leads SET payment_status = "rejected" WHERE id = ?')->execute([(int) $payment['lead_id']]);
            }
            $flashMsg = 'Payment ' . $payment['confirmation_ref'] . ' marked as REJECTED.';
        }
    }
}

$search   = gow_clean_string($_GET['q'] ?? '', 100);
$dateFrom = gow_clean_string($_GET['date_from'] ?? '', 10);
$dateTo   = gow_clean_string($_GET['date_to'] ?? '', 10);
$status   = gow_clean_string($_GET['status'] ?? '', 20);

$where  = [];
$params = [];

if ($search !== '') {
    $where[]  = '(l.full_name LIKE ? OR l.whatsapp_number LIKE ? OR l.city LIKE ? OR l.email LIKE ? OR l.lead_ref LIKE ?)';
    $like     = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like, $like);
}
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $where[]  = 'DATE(l.created_at) >= ?';
    $params[] = $dateFrom;
}
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $where[]  = 'DATE(l.created_at) <= ?';
    $params[] = $dateTo;
}
if (in_array($status, ['unpaid', 'pending', 'verified', 'rejected'], true)) {
    $where[]  = 'l.payment_status = ?';
    $params[] = $status;
}

$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$leadsStmt = $pdo->prepare(
    "SELECT l.*,
            pc.id AS payment_id,
            pc.confirmation_ref,
            pc.payment_method,
            pc.transaction_id,
            pc.receipt_filename,
            pc.verification_status AS tx_status
     FROM leads l
     LEFT JOIN payment_confirmations pc
       ON pc.id = (SELECT MAX(id) FROM payment_confirmations WHERE lead_id = l.id)
     $sqlWhere
     ORDER BY l.id DESC
     LIMIT 200"
);
$leadsStmt->execute($params);
$leads = $leadsStmt->fetchAll();

$unlinkedPayments = $pdo->query(
    'SELECT * FROM payment_confirmations WHERE lead_id IS NULL ORDER BY id DESC LIMIT 50'
)->fetchAll();

$exportQuery = http_build_query(array_filter([
    'q'         => $search,
    'date_from' => $dateFrom,
    'date_to'   => $dateTo,
    'status'    => $status,
]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title>Leads &amp; Payment Verification | <?= gow_esc(BRAND_NAME) ?></title>
  <link rel="icon" type="image/jpeg" href="../<?= gow_esc(BRAND_LOGO) ?>">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/responsive.css">
  <style>
    .admin-bar { background: var(--bg-maroon); color: var(--ink-white); padding: 14px 0; border-bottom: 1px solid rgba(243, 238, 217, 0.2); }
    .admin-bar-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
    .admin-nav { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; font-size: 14px; font-weight: 600; }
    .admin-nav a:hover { color: var(--accent-amber); }
    .filter-card { background: var(--bg-white); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 20px; margin: 20px 0 24px; box-shadow: var(--shadow-card); }
    .filter-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr auto; gap: 12px; align-items: end; }
    .admin-table-wrap { background: var(--bg-white); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); overflow-x: auto; margin-bottom: 36px; box-shadow: var(--shadow-card); }
    .admin-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .admin-table th, .admin-table td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border-subtle); vertical-align: top; }
    .admin-table th { background: var(--bg-alt); font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-muted); white-space: nowrap; }
    @media (max-width: 960px) { .filter-grid { grid-template-columns: 1fr; } }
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
        <a href="dashboard.php">Dashboard</a>
        <a href="leads.php" style="color: var(--accent-amber);">Leads &amp; Payments</a>
        <a href="export.php<?= $exportQuery !== '' ? '?' . gow_esc($exportQuery) : '' ?>">Export CSV</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="section" style="padding-top: 32px;">
    <div class="container">
      <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px;">
        <h1 class="section-title" style="margin-bottom: 0;">Leads &amp; Payment Verification</h1>
        <a href="export.php<?= $exportQuery !== '' ? '?' . gow_esc($exportQuery) : '' ?>" class="btn btn-mahogany btn-sm">Download CSV</a>
      </div>

      <?php if ($flashMsg !== ''): ?>
        <div class="form-alert form-alert-success" style="margin-top: 16px;"><?= gow_esc($flashMsg) ?></div>
      <?php endif; ?>
      <?php if ($flashErr !== ''): ?>
        <div class="form-alert form-alert-error" style="margin-top: 16px;"><?= gow_esc($flashErr) ?></div>
      <?php endif; ?>

      <form method="GET" action="leads.php" class="filter-card">
        <div class="filter-grid">
          <div class="form-field">
            <label for="f-search" class="form-label">Search Name / Mobile / City / Email</label>
            <input type="text" id="f-search" name="q" value="<?= gow_esc($search) ?>" class="form-input" placeholder="e.g. Mumbai or 9876543210">
          </div>
          <div class="form-field">
            <label for="f-from" class="form-label">Date From</label>
            <input type="date" id="f-from" name="date_from" value="<?= gow_esc($dateFrom) ?>" class="form-input">
          </div>
          <div class="form-field">
            <label for="f-to" class="form-label">Date To</label>
            <input type="date" id="f-to" name="date_to" value="<?= gow_esc($dateTo) ?>" class="form-input">
          </div>
          <div class="form-field">
            <label for="f-status" class="form-label">Payment Status</label>
            <select id="f-status" name="status" class="form-select">
              <option value="">All Statuses</option>
              <option value="unpaid" <?= $status === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
              <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending Verification</option>
              <option value="verified" <?= $status === 'verified' ? 'selected' : '' ?>>Verified</option>
              <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
          </div>
          <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="leads.php" class="btn btn-outline-dark btn-sm">Reset</a>
          </div>
        </div>
      </form>

      <div class="admin-table-wrap">
        <table class="admin-table tabular-nums">
          <thead>
            <tr>
              <th>Lead Ref &amp; Source</th>
              <th>Student Contact &amp; City</th>
              <th>Attribution (UTM / Meta)</th>
              <th>Payment &amp; Receipt</th>
              <th>Verification Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$leads): ?>
              <tr><td colspan="5" style="color: var(--ink-muted);">No matching leads found.</td></tr>
            <?php else: ?>
              <?php foreach ($leads as $row): ?>
                <tr>
                  <td>
                    <strong><?= gow_esc($row['lead_ref']) ?></strong><br>
                    <small style="color: var(--ink-muted);"><?= gow_esc($row['created_at']) ?></small><br>
                    <small>Via: <?= gow_esc($row['lead_source'] === 'exit_popup' ? 'Exit Popup' : 'CTA Popup') ?></small><br>
                    <small>Sheet: <?= !empty($row['google_sheet_synced']) ? 'Synced' : 'Pending' ?></small>
                  </td>
                  <td>
                    <strong><?= gow_esc($row['full_name']) ?></strong><br>
                    <span>+91 <?= gow_esc($row['whatsapp_number']) ?></span><br>
                    <span><?= gow_esc($row['city']) ?></span><br>
                    <small><?= gow_esc($row['email']) ?></small>
                    <?php if (!empty($row['join_reason'])): ?>
                      <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--border-subtle); font-size: 12px; color: var(--ink-secondary);">
                        <strong>Reason:</strong> <?= gow_esc((string) $row['join_reason']) ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td style="min-width: 180px;">
                    <div><strong>Source:</strong> <?= gow_esc($row['utm_source'] ?: '-') ?> / <?= gow_esc($row['utm_medium'] ?: '-') ?></div>
                    <div><strong>Campaign:</strong> <?= gow_esc($row['utm_campaign'] ?: '-') ?></div>
                    <div><strong>Ad/Term:</strong> <?= gow_esc($row['utm_content'] ?: '-') ?></div>
                    <?php if (!empty($row['fbclid'])): ?>
                      <div><small>fbclid captured</small></div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div><strong>Status:</strong> <?= gow_esc(strtoupper((string) ($row['payment_status'] ?? 'unpaid'))) ?></div>
                    <?php if (!empty($row['transaction_id'])): ?>
                      <div><strong>Tx ID:</strong> <?= gow_esc($row['transaction_id']) ?></div>
                      <div><strong>Method:</strong> <?= gow_esc(strtoupper((string) $row['payment_method'])) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($row['receipt_filename'])): ?>
                      <div><a href="view-receipt.php?file=<?= rawurlencode((string) $row['receipt_filename']) ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: underline; color: var(--accent-orange); font-weight: 600;">View Receipt</a></div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (!empty($row['payment_id']) && $row['tx_status'] !== 'verified'): ?>
                      <form method="POST" action="leads.php" style="display: grid; gap: 6px;">
                        <input type="hidden" name="csrf_token" value="<?= gow_esc($csrfToken) ?>">
                        <input type="hidden" name="payment_id" value="<?= (int) $row['payment_id'] ?>">
                        <button type="submit" name="action" value="verify_payment" class="btn btn-primary btn-sm">Mark Verified</button>
                        <button type="submit" name="action" value="reject_payment" class="btn btn-outline-dark btn-sm">Reject</button>
                      </form>
                    <?php elseif ($row['payment_status'] === 'verified'): ?>
                      <span style="color: #1A7F49; font-weight: 700;">Verified</span>
                    <?php else: ?>
                      <span style="color: var(--ink-muted);">Awaiting Payment</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($unlinkedPayments): ?>
        <h2 style="font-family: var(--font-display); font-size: 24px; color: var(--ink-primary); margin-bottom: 12px;">Direct Payment Submissions (Unlinked to Lead)</h2>
        <div class="admin-table-wrap">
          <table class="admin-table tabular-nums">
            <thead>
              <tr>
                <th>Ref</th>
                <th>Name / Contact</th>
                <th>Method / Tx ID</th>
                <th>Receipt</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($unlinkedPayments as $pay): ?>
                <tr>
                  <td><?= gow_esc($pay['confirmation_ref']) ?><br><small><?= gow_esc($pay['created_at']) ?></small></td>
                  <td><strong><?= gow_esc($pay['full_name']) ?></strong><br>+91 <?= gow_esc($pay['whatsapp_number']) ?><br><small><?= gow_esc($pay['email']) ?></small></td>
                  <td><?= gow_esc(strtoupper($pay['payment_method'])) ?><br><strong><?= gow_esc($pay['transaction_id']) ?></strong></td>
                  <td>
                    <?php if (!empty($pay['receipt_filename'])): ?>
                      <a href="view-receipt.php?file=<?= rawurlencode((string) $pay['receipt_filename']) ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: underline; color: var(--accent-orange); font-weight: 600;">View Receipt</a>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td><strong><?= gow_esc(strtoupper($pay['verification_status'])) ?></strong></td>
                  <td>
                    <?php if ($pay['verification_status'] !== 'verified'): ?>
                      <form method="POST" action="leads.php" style="display: flex; gap: 6px;">
                        <input type="hidden" name="csrf_token" value="<?= gow_esc($csrfToken) ?>">
                        <input type="hidden" name="payment_id" value="<?= (int) $pay['id'] ?>">
                        <button type="submit" name="action" value="verify_payment" class="btn btn-primary btn-sm">Verify</button>
                        <button type="submit" name="action" value="reject_payment" class="btn btn-outline-dark btn-sm">Reject</button>
                      </form>
                    <?php else: ?>
                      <span style="color: #1A7F49; font-weight: 700;">Verified</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
