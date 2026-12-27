<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

gow_require_admin();

$pdo = gow_db();

$search   = gow_clean_string($_GET['q'] ?? '', 100);
$dateFrom = gow_clean_string($_GET['date_from'] ?? '', 10);
$dateTo   = gow_clean_string($_GET['date_to'] ?? '', 10);
$status   = gow_clean_string($_GET['status'] ?? '', 20);

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = '(l.full_name LIKE ? OR l.whatsapp_number LIKE ? OR l.city LIKE ? OR l.email LIKE ? OR l.lead_ref LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like, $like);
}
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $where[] = 'DATE(l.created_at) >= ?';
    $params[] = $dateFrom;
}
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $where[] = 'DATE(l.created_at) <= ?';
    $params[] = $dateTo;
}
if (in_array($status, ['unpaid', 'pending', 'verified', 'rejected'], true)) {
    $where[] = 'l.payment_status = ?';
    $params[] = $status;
}

$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$hasJoinReason = false;
try {
    $colCheck = $pdo->query("SHOW COLUMNS FROM leads LIKE 'join_reason'");
    $hasJoinReason = (bool) $colCheck->fetch();
} catch (Throwable $e) {
    $hasJoinReason = false;
}

$joinReasonSelect = $hasJoinReason ? 'l.join_reason,' : "'' AS join_reason,";

$stmt = $pdo->prepare(
    "SELECT l.lead_ref, l.created_at, l.full_name, l.whatsapp_number, l.city, l.email,
            $joinReasonSelect
            l.lead_source, l.google_sheet_synced, l.payment_status, l.course_fee_inr,
            pc.payment_method, pc.transaction_id,
            l.utm_source, l.utm_medium, l.utm_campaign, l.utm_content, l.utm_term, l.fbclid
     FROM leads l
     LEFT JOIN payment_confirmations pc
       ON pc.id = (SELECT MAX(id) FROM payment_confirmations WHERE lead_id = l.id)
     $sqlWhere
     ORDER BY l.id DESC"
);
$stmt->execute($params);

$filename = 'gyankul_nitika_leads_' . date('Y-m-d_His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('X-Content-Type-Options: nosniff');

$out = fopen('php://output', 'wb');
fwrite($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'Lead Ref',
    'Submitted At',
    'Full Name',
    'WhatsApp Number',
    'City',
    'Email',
    'Join Reason',
    'Form Source',
    'Google Sheet Synced',
    'Payment Status',
    'Course Fee (INR)',
    'Payment Method',
    'Transaction ID',
    'UTM Source',
    'UTM Medium',
    'UTM Campaign',
    'UTM Content',
    'UTM Term',
    'fbclid',
]);

while ($row = $stmt->fetch()) {
    fputcsv($out, [
        gow_csv_safe($row['lead_ref']),
        gow_csv_safe($row['created_at']),
        gow_csv_safe($row['full_name']),
        gow_csv_safe($row['whatsapp_number']),
        gow_csv_safe($row['city']),
        gow_csv_safe($row['email']),
        gow_csv_safe($row['join_reason'] ?? ''),
        gow_csv_safe($row['lead_source']),
        !empty($row['google_sheet_synced']) ? 'Yes' : 'No',
        gow_csv_safe($row['payment_status']),
        gow_csv_safe($row['course_fee_inr']),
        gow_csv_safe($row['payment_method']),
        gow_csv_safe($row['transaction_id']),
        gow_csv_safe($row['utm_source']),
        gow_csv_safe($row['utm_medium']),
        gow_csv_safe($row['utm_campaign']),
        gow_csv_safe($row['utm_content']),
        gow_csv_safe($row['utm_term']),
        gow_csv_safe($row['fbclid']),
    ]);
}

fclose($out);
exit;
