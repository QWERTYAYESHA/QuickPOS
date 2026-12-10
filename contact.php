<?php
/**
 * contact.php — QuickPOS Contact Form Handler
 * University Semester Project — SPM
 *
 * This file receives the POST request from the contact form in index.php,
 * delegates validation to includes/contact_validation.php, and redirects back
 * with a status flag.
 *
 * NOTE (for university viva explanation):
 *  - Server-side validation is separate from JavaScript (client-side) validation.
 *  - Both layers are needed: JS for instant UX feedback, PHP for security.
 *  - Validation helpers live in includes/contact_validation.php so automated
 *    tests can run them without triggering HTTP headers or exit().
 */

require_once __DIR__ . '/includes/contact_validation.php';

/* ========================================================
   SECURITY: Only process POST requests directed to this file.
   Any direct GET access redirects back to the homepage.
======================================================== */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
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
   1. SANITIZE AND VALIDATE INPUTS
======================================================== */
$validation = validate_contact_form($_POST);

/* ========================================================
   2. IF VALIDATION FAILS, REDIRECT WITH ERROR
======================================================== */
if (!$validation['valid']) {
    redirect_with_status('error');
}

/* ========================================================
   3. PROCESS THE VALID SUBMISSION
   At this point all inputs are valid.
======================================================== */
$name    = $validation['data']['name'];
$email   = $validation['data']['email'];
$message = $validation['data']['message'];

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
   4. SUCCESS — Redirect back with success status
======================================================== */
redirect_with_status('success');
