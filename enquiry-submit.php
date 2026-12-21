<?php
/**
 * Golden Eye - Server-Side Enquiry Handler
 * Validates CSRF token, honeypot spam trap, and required fields.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Honeypot spam protection
if (!empty($_POST['website'])) {
    header('Location: index.php');
    exit;
}

// CSRF protection
if (!ge_verify_csrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['ge_enquiry_error'] = 'Security verification failed. Please refresh and try again.';
    header('Location: contact.php');
    exit;
}

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$mobile   = trim((string) ($_POST['mobile'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$message  = trim((string) ($_POST['message'] ?? ''));
$product  = trim((string) ($_POST['product_name'] ?? ''));

$errors = [];
if (mb_strlen($fullName) < 2) {
    $errors[] = 'Please provide your full name.';
}
if (!preg_match('/^[0-9+\-\s()]{8,20}$/', $mobile)) {
    $errors[] = 'Please provide a valid mobile number.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}
if (mb_strlen($message) < 5) {
    $errors[] = 'Please include a short message.';
}

if (!empty($errors)) {
    $_SESSION['ge_enquiry_error'] = implode(' ', $errors);
    header('Location: contact.php');
    exit;
}

// Store validated summary in session flash for thank-you.php
$_SESSION['ge_enquiry_receipt'] = [
    'ref'     => 'GE-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
    'name'    => $fullName,
    'product' => $product,
];

header('Location: thank-you.php');
exit;
