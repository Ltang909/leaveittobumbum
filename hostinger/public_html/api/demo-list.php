<?php
// Email list signup for the paid-demos page. One row per address.
// The monthly demo-offers roundup mails this list; signups are also
// counted in PostHog as demo_list_signup. A new signup triggers two
// best-effort emails via bbSendEmail: a confirmation to the subscriber
// and a notification to hello@. Duplicates get neither.
require __DIR__ . '/_bootstrap.php';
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
    bbSendEmail($email, "You're on the paid-demo watch list", "Hi!\n\nYou're on the list. Once a month, Bum Bum rounds up the software companies paying for demos and sends the new offers, sorted by who actually qualifies.\n\nThe next roundup lands in your inbox next month. The current list lives here: https://leaveittobumbum.com/paid-demos/\n\n— Bum Bum");
    bbSendEmail('hello@leaveittobumbum.com', 'New paid-demo list signup', "Someone just joined the paid-demo watch list.\n\nEmail: {$email}\nPage: https://leaveittobumbum.com/paid-demos/\n\nThe monthly roundup mails everyone in the demo_list_signups table.");
}
jsonResponse(['ok' => true, 'already' => $already]);
