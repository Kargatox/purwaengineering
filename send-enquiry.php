<?php
/**
 * Purwa Engg Works — contact form handler.
 *
 * Works out of the box on standard cPanel / GoDaddy shared PHP hosting using
 * PHP's built-in mail(). Edit the settings below, upload this file to the
 * same folder as contact.html, and the "Send Enquiry" form will email you.
 *
 * If mail() delivery is unreliable on your host (common on some shared
 * hosting — messages land in spam or don't arrive), switch to SMTP via
 * PHPMailer; ask your developer/Claude to wire that in if needed.
 */

// ---- Settings — edit these -------------------------------------------------
$recipientEmail = 'info@purwaenggworks.com'; // where enquiries are sent
$siteName       = 'Purwa Engg Works';
$allowedOrigin  = 'https://www.purwaenggworks.com'; // your live domain (no trailing slash)
// -----------------------------------------------------------------------------

header('Content-Type: application/json; charset=utf-8');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// Basic same-site guard (best-effort; not a security boundary on its own)
$referer = $_SERVER['HTTP_REFERER'] ?? '';
if ($allowedOrigin !== '' && $referer !== '' && stripos($referer, parse_url($allowedOrigin, PHP_URL_HOST) ?: '___none___') === false) {
    // Referer present but doesn't match our domain — likely not a real page submission.
    // We still allow it (some browsers/privacy settings strip referrers) but you can
    // tighten this by uncommenting the next two lines once you confirm it's not blocking real users:
    // http_response_code(403);
    // echo json_encode(['ok' => false, 'error' => 'Forbidden']); exit;
}

function clean($value) {
    $value = trim((string) $value);
    $value = str_replace(["\r", "\n"], ' ', $value); // strip header-injection newlines
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Honeypot — bots fill every field, real users never see/fill this hidden one
if (!empty($_POST['company_website'])) {
    echo json_encode(['ok' => true]); // pretend success, drop silently
    exit;
}

$name        = clean($_POST['name'] ?? '');
$phone       = clean($_POST['phone'] ?? '');
$email       = clean($_POST['email'] ?? '');
$city        = clean($_POST['city'] ?? '');
$productLine = clean($_POST['product_line'] ?? '');
$message     = clean($_POST['message'] ?? '');

$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($phone === '') $errors[] = 'Phone is required.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email looks invalid.';

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => implode(' ', $errors)]);
    exit;
}

$subject = "New enquiry from $siteName website — $name";

$body = "You have a new enquiry from the website contact form.\n\n"
      . "Name: $name\n"
      . "Phone: $phone\n"
      . "Email: " . ($email ?: '-') . "\n"
      . "City / Site Location: " . ($city ?: '-') . "\n"
      . "Product Line: " . ($productLine ?: '-') . "\n\n"
      . "Project Details:\n" . ($message ?: '-') . "\n";

// Use a from-address on your own domain — many hosts reject/flag mail() sent
// with an external From address. Replies go to the customer's email instead.
$fromAddress = 'no-reply@' . preg_replace('#^https?://(www\.)?#', '', $allowedOrigin);
$headers   = [];
$headers[] = 'From: ' . $siteName . ' Website <' . $fromAddress . '>';
if ($email !== '') {
    $headers[] = 'Reply-To: ' . $email;
}
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

$sent = @mail($recipientEmail, $subject, $body, implode("\r\n", $headers));

// Requests sent via the page's fetch() carry this header and expect JSON back.
// A plain browser form submit (JavaScript disabled/blocked) has no such header —
// redirect back to the contact page instead of dumping raw JSON on screen.
$isFetch = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'fetch';

if (!$isFetch) {
    $redirectTo = 'contact.html?' . ($sent ? 'sent=1' : 'sent=0') . '#enquiry-form';
    header('Location: ' . $redirectTo, true, 303);
    exit;
}

if ($sent) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not send email. Please call or email us directly.']);
}
