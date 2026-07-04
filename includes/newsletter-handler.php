<?php
/**
 * Placeholder newsletter signup handler.
 * Stores subscriber emails to a local file. Replace with a real mailing list
 * provider (Mailchimp, SendGrid, etc.) integration when ready.
 */
require_once __DIR__ . '/config.php';

$email = trim($_POST['email'] ?? '');
$redirect = $_SERVER['HTTP_REFERER'] ?? '/index.php';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . $redirect . '?newsletter=invalid');
    exit;
}

$subscribersFile = __DIR__ . '/../data/newsletter-subscribers.txt';
$existing = file_exists($subscribersFile) ? file($subscribersFile, FILE_IGNORE_NEW_LINES) : [];

if (!in_array($email, $existing, true)) {
    file_put_contents($subscribersFile, $email . PHP_EOL, FILE_APPEND | LOCK_EX);
}

header('Location: ' . $redirect . '?newsletter=success');
exit;
