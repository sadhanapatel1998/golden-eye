<?php
/**
 * Golden Eye - Server-Side Enquiry Handler
 * Validates CSRF token, honeypot spam trap, and strict field rules.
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

$fullName  = trim((string) ($_POST['full_name'] ?? ''));
$mobile    = trim((string) ($_POST['mobile'] ?? ''));
$email     = trim((string) ($_POST['email'] ?? ''));
$message   = trim((string) ($_POST['message'] ?? ''));
$product   = trim((string) ($_POST['product_name'] ?? ''));
$productId = trim((string) ($_POST['product_id'] ?? ''));

$compactMobile = preg_replace('/[\s()-]+/', '', $mobile);

$errors = [];
if (!preg_match('/^[\p{L}\s.\'-]{2,100}$/u', $fullName)) {
    $errors[] = 'Please provide a valid full name (at least 2 letters).';
}
if (!preg_match('/^(?:\+?91|0)?([6-9]\d{9})$/', $compactMobile, $m) || preg_match('/^(\d)\1{9}$/', $m[1])) {
    $errors[] = 'Please provide a valid 10-digit Indian mobile number (starting with 6–9).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}
if (mb_strlen($message) < 5 || mb_strlen($message) > 1000) {
    $errors[] = 'Please include a message between 5 and 1000 characters.';
}

if (!empty($errors)) {
    $_SESSION['ge_enquiry_error'] = implode(' ', $errors);
    header('Location: contact.php');
    exit;
}

// Build formatted WhatsApp message and redirect directly to WhatsApp
$waLines = ['*New Golden Eye Boutique Enquiry*'];
if ($product !== '') {
    $codeSuffix = $productId !== '' ? ' (' . strtoupper($productId) . ')' : '';
    $waLines[] = '*Enquiry For:* ' . $product . $codeSuffix;
}
$waLines[] = '*Name:* ' . $fullName;
$waLines[] = '*Mobile:* ' . $mobile;
$waLines[] = '*Email:* ' . $email;
$waLines[] = '*Message:* ' . $message;

$waUrl = 'https://wa.me/' . rawurlencode(WHATSAPP_NUMBER) . '?text=' . rawurlencode(implode("\n", $waLines));
header('Location: ' . $waUrl);
exit;
