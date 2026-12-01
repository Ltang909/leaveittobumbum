<?php
// Email list signup for the paid-demos page. One row per address.
// The monthly demo-offers roundup mails this list; signups are also
// counted in PostHog as demo_list_signup. A new signup triggers two
// best-effort emails: a confirmation to the subscriber
// and a notification to hello@. Duplicates get neither. Mail goes
// through the shared SMTP mailer (includes/smtp-mail.php), the same
// sender the Day Log and weekly recap emails use.
require __DIR__ . '/_bootstrap.php';
require dirname(__DIR__) . '/includes/smtp-mail.php';
requirePost();
$input = body();
requireCsrf($input);

$email = strtolower(trim((string) ($input['email'] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Use a valid work email.'], 422);
}

$pdo = db();
$pdo->exec("CREATE TABLE IF NOT EXISTS demo_list_signups (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    source VARCHAR(64) NOT NULL DEFAULT 'paid-demos',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$already = false;
try {
    $stmt = $pdo->prepare('INSERT INTO demo_list_signups (email, source) VALUES (?, ?)');
    $stmt->execute([$email, 'paid-demos']);
} catch (PDOException $error) {
    if ((string) $error->getCode() === '23000') {
        $already = true;
    } else {
        throw $error;
    }
}

if (!$already) {
    posthogCapture('demo_list_signup', $email, ['source' => 'paid-demos']);
    [$sentOk, $sentErr] = bb_send_mail($email, "You're on the paid-demo watch list", "Hi!\n\nYou're on the list. Once a month, we round up the software companies paying for demos and send the new offers, sorted by who actually qualifies.\n\nThe next roundup lands in your inbox next month. The current list lives here: https://leaveittobumbum.com/paid-demos/", '', 'Paid Demo Watch List');
    if (!$sentOk) {
        error_log('demo-list confirmation mail failed: ' . $sentErr);
    }
    [$noteOk, $noteErr] = bb_send_mail('hello@leaveittobumbum.com', 'New paid-demo list signup', "Someone just joined the paid-demo watch list.\n\nEmail: {$email}\nPage: https://leaveittobumbum.com/paid-demos/\n\nThe monthly roundup mails everyone in the demo_list_signups table.");
    if (!$noteOk) {
        error_log('demo-list notification mail failed: ' . $noteErr);
    }
}
jsonResponse(['ok' => true, 'already' => $already]);
