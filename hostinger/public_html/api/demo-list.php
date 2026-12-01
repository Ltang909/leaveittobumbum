<?php
// Email list signup for the paid-demos page. One row per address.
// The monthly demo-offers roundup mails this list; signups are also
// counted in PostHog as demo_list_signup.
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
}
jsonResponse(['ok' => true, 'already' => $already]);
