<?php
// Website build quote requests from the /website/ page. Each request is
// saved to website_quote_requests, counted in PostHog as
// website_quote_requested, and triggers two best-effort emails through
// the shared SMTP mailer (includes/smtp-mail.php): a notification to
// hello@ with the full request, and a short confirmation to the
// requester. Mail failures are logged, never surfaced to the requester.
require __DIR__ . '/_bootstrap.php';
require dirname(__DIR__) . '/includes/smtp-mail.php';
requirePost();
$input = body();
requireCsrf($input);

$name = trim((string) ($input['name'] ?? ''));
$email = strtolower(trim((string) ($input['email'] ?? '')));
$business = trim((string) ($input['business_name'] ?? ''));
$about = trim((string) ($input['about'] ?? ''));
$notes = trim((string) ($input['notes'] ?? ''));
$needsRaw = $input['needs'] ?? [];
$needs = [];
if (is_array($needsRaw)) {
    foreach ($needsRaw as $item) {
        $item = trim((string) $item);
        if ($item !== '') {
            $needs[] = $item;
        }
    }
}

if ($name === '' || mb_strlen($name) > 120) {
    jsonResponse(['error' => 'Tell us your name.'], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Use a valid email so we can send the quote.'], 422);
}
if ($business === '' || mb_strlen($business) > 160) {
    jsonResponse(['error' => 'Tell us your business name.'], 422);
}
if ($about === '' || mb_strlen($about) > 4000) {
    jsonResponse(['error' => 'Tell us a little about what your business does.'], 422);
}
if (mb_strlen($notes) > 4000) {
    jsonResponse(['error' => 'That note is a bit long. Shorten it and try again.'], 422);
}
$needsText = implode(', ', array_slice($needs, 0, 10));

$pdo = db();
$pdo->exec("CREATE TABLE IF NOT EXISTS website_quote_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    business_name VARCHAR(160) NOT NULL,
    about TEXT NOT NULL,
    needs VARCHAR(500) NOT NULL DEFAULT '',
    notes TEXT NULL,
    source VARCHAR(64) NOT NULL DEFAULT 'website',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$stmt = $pdo->prepare('INSERT INTO website_quote_requests (name, email, business_name, about, needs, notes, source) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$name, $email, $business, $about, $needsText, $notes !== '' ? $notes : null, 'website']);

posthogCapture('website_quote_requested', $email, ['source' => 'website', 'business_name' => $business]);

$detail = "Name: {$name}\nEmail: {$email}\nBusiness: {$business}\n\nWhat the business does:\n{$about}\n\nNeeds on the site: " . ($needsText !== '' ? $needsText : '(none picked)') . "\n\nAnything else:\n" . ($notes !== '' ? $notes : '(nothing added)');
[$noteOk, $noteErr] = bb_send_mail('hello@leaveittobumbum.com', 'New website quote request: ' . $business, "Someone asked for a website quote.\n\n{$detail}\n\nReply to {$email} with a flat quote within one business day. The request is also saved in the website_quote_requests table.");
if (!$noteOk) {
    error_log('website-quote notification mail failed: ' . $noteErr);
}
[$sentOk, $sentErr] = bb_send_mail($email, 'Got your website request', "Hi {$name},\n\nGot your website request for {$business}. We will reply with a flat quote within one business day.\n\nThe quote is the price if you go ahead. No hourly billing, and nothing starts until you approve it.\n\nTalk soon,\nBum Bum", '', 'Leave It to Bum Bum');
if (!$sentOk) {
    error_log('website-quote confirmation mail failed: ' . $sentErr);
}
jsonResponse(['ok' => true]);
