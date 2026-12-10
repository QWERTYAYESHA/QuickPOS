<?php
/**
 * contact.php — QuickPOS Contact Form Handler
 * University Semester Project — SPM
 *
 * This file receives the POST request from the contact form in index.php,
 * performs server-side validation, and redirects back with a status flag.
 *
 * NOTE (for university viva explanation):
 *  - Server-side validation is separate from JavaScript (client-side) validation.
 *  - Both layers are needed: JS for instant UX feedback, PHP for security.
 *  - htmlspecialchars() prevents XSS (Cross-Site Scripting).
 *  - filter_var() with FILTER_VALIDATE_EMAIL validates email format.
 *  - No database or email sending is implemented here (not required by scope).
 *  - To add email sending later, use PHP's mail() or a library like PHPMailer.
 */

/* ========================================================
   SECURITY: Only process POST requests directed to this file.
   Any direct GET access redirects back to the homepage.
======================================================== */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/* ========================================================
   HELPER FUNCTIONS
======================================================== */

/**
 * Sanitize a string input:
 * - Strip leading/trailing whitespace
 * - Remove HTML tags (strip_tags)
 * - Convert special HTML characters (htmlspecialchars) to prevent XSS
 *
 * @param  string $input  Raw input from $_POST
 * @return string         Sanitized string
 */
function sanitize_input(string $input): string {
    $input = trim($input);
    $input = strip_tags($input);
    $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $input;
}

/**
 * Redirect back to index.php with a status query parameter.
 *
 * @param string $status  'success' | 'error'
 */
function redirect_with_status(string $status): void {
    header('Location: index.php?status=' . urlencode($status) . '#contact');
    exit;
}

/* ========================================================
   1. RETRIEVE AND SANITIZE INPUTS
======================================================== */
$name    = isset($_POST['name'])    ? sanitize_input($_POST['name'])    : '';
$email   = isset($_POST['email'])   ? sanitize_input($_POST['email'])   : '';
$message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

/* ========================================================
   2. SERVER-SIDE VALIDATION
   Even though the browser validates via JavaScript,
   this PHP layer is essential for security.
======================================================== */
$errors = [];

// Validate Name
if (empty($name)) {
    $errors[] = 'Name is required.';
} elseif (strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters.';
} elseif (strlen($name) > 100) {
    $errors[] = 'Name must not exceed 100 characters.';
}

// Validate Email
if (empty($email)) {
    $errors[] = 'Email address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
} elseif (strlen($email) > 254) {
    // 254 chars is the maximum valid email length per RFC 5321
    $errors[] = 'Email address is too long.';
}

// Validate Message
if (empty($message)) {
    $errors[] = 'Message is required.';
} elseif (strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters.';
} elseif (strlen($message) > 2000) {
    $errors[] = 'Message must not exceed 2000 characters.';
}

/* ========================================================
   3. IF VALIDATION FAILS, REDIRECT WITH ERROR
======================================================== */
if (!empty($errors)) {
    // In a real application you would pass error details back.
    // For this project scope, a simple error redirect is sufficient.
    redirect_with_status('error');
}

/* ========================================================
   4. PROCESS THE VALID SUBMISSION
   At this point all inputs are valid.

   EXTENSION POINT for future implementation:
   - Uncomment and configure the mail() block below to actually send emails.
   - Or integrate PHPMailer for SMTP-based sending (recommended for production).
======================================================== */

/*
   -- OPTIONAL: Send email (requires a configured mail server or SMTP) --

   $to      = 'hello@quickpos.io';          // Your receiving email
   $subject = 'New Contact Message from ' . $name;
   $body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";
   $headers = "From: noreply@quickpos.io\r\n"
            . "Reply-To: $email\r\n"
            . "X-Mailer: PHP/" . phpversion();

   mail($to, $subject, $body, $headers);
*/

/*
   -- OPTIONAL: Log submissions to a file (useful for debugging / demo) --

   $log_entry = date('Y-m-d H:i:s') . " | Name: $name | Email: $email\n";
   file_put_contents(__DIR__ . '/contact_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
*/

/* ========================================================
   5. SUCCESS — Redirect back with success status
======================================================== */
redirect_with_status('success');
