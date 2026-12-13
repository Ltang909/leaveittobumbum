<?php
// TEMPORARY aggregate counts for the requests data page. Token-gated,
// aggregates only, no personal data. Tombstone after use.
require __DIR__ . '/_bootstrap.php';
if (!hash_equals('c94492d52e9f41750f12e4b6047f0db1', (string) ($_GET['t'] ?? ''))) {
    http_response_code(404);
    exit;
}
ensureToolRequestTables();
ensureCustomRequestTables();
$out = [];
$out['tool_requests_total'] = (int) db()->query('SELECT COUNT(*) c FROM tool_requests')->fetch()['c'];
$out['tool_requests_by_status'] = db()->query('SELECT status, COUNT(*) c FROM tool_requests GROUP BY status')->fetchAll();
$out['tool_requests_operator'] = (int) db()->query('SELECT COUNT(*) c FROM tool_requests WHERE is_operator = 1')->fetch()['c'];
$out['tool_requests_range'] = db()->query('SELECT MIN(created_at) first_at, MAX(created_at) last_at FROM tool_requests')->fetch();
$out['tool_requests_votes'] = (int) db()->query('SELECT COALESCE(SUM(votes),0) c FROM tool_requests')->fetch()['c'];
$out['custom_requests_total'] = (int) db()->query('SELECT COUNT(*) c FROM custom_requests')->fetch()['c'];
$out['custom_requests_by_status'] = db()->query('SELECT status, COUNT(*) c FROM custom_requests GROUP BY status')->fetchAll();
$out['custom_requests_paid'] = (int) db()->query("SELECT COUNT(*) c FROM custom_requests WHERE payment_status = 'paid'")->fetch()['c'];
$out['custom_requests_range'] = db()->query('SELECT MIN(requested_at) first_at, MAX(requested_at) last_at FROM custom_requests')->fetch();
$out['custom_delivered_hours'] = db()->query('SELECT COUNT(*) c, AVG(TIMESTAMPDIFF(HOUR, requested_at, delivered_at)) avg_h, MIN(TIMESTAMPDIFF(HOUR, requested_at, delivered_at)) min_h, MAX(TIMESTAMPDIFF(HOUR, requested_at, delivered_at)) max_h FROM custom_requests WHERE delivered_at IS NOT NULL')->fetch();
header('Content-Type: application/json');
echo json_encode($out, JSON_PRETTY_PRINT);
