<?php
/**
 * Handles contact form submissions via AJAX (fetch) from contact.php.
 * Validates input server-side, sends an email, and returns a JSON result.
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

function respond(bool $success, string $message): void
{
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Invalid request method.');
}

// Honeypot field — bots tend to fill every input.
if (!empty($_POST['website'])) {
    respond(true, 'Thank you! Your message has been sent.');
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$program = trim($_POST['program'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors[] = 'Please provide a valid name.';
}
if (!preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) {
    $errors[] = 'Please provide a valid phone number.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}
if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
    $errors[] = 'Please provide a message of at least 10 characters.';
}

if (!empty($errors)) {
    respond(false, implode(' ', $errors));
}

$subject = 'New enquiry from ' . SITE_NAME . ' website';
$body = "Name: {$name}\n"
      . "Phone: {$phone}\n"
      . "Email: {$email}\n"
      . "Program of interest: " . ($program !== '' ? $program : 'Not specified') . "\n\n"
      . "Message:\n{$message}\n";

$headers = "From: " . SITE_NAME . " Website <no-reply@" . parse_url(SITE_URL, PHP_URL_HOST) . ">\r\n"
         . "Reply-To: {$email}\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = @mail(CONTACT_EMAIL, $subject, $body, $headers);

if ($sent) {
    respond(true, 'Thank you! Your message has been sent. We will get back to you soon.');
}

respond(false, 'Sorry, we could not send your message right now. Please contact us directly by phone or WhatsApp.');
