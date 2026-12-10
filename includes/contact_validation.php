<?php
/**
 * includes/contact_validation.php — Reusable Contact Form Validation Helpers
 * University Semester Project — SPM
 *
 * Extracted from contact.php so sanitization and server-side validation
 * can be executed and verified independently by automated CLI tests.
 */

/**
 * Sanitize a string input:
 * - Strip leading/trailing whitespace
 * - Remove HTML tags (strip_tags)
 * - Convert special HTML characters (htmlspecialchars) to prevent XSS
 *
 * @param  string $input  Raw input value
 * @return string         Sanitized string
 */
function sanitize_input(string $input): string {
    $input = trim($input);
    $input = strip_tags($input);
    $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $input;
}

/**
 * Sanitize and validate contact form fields.
 *
 * @param  array $input  Input array with optional 'name', 'email', 'message' keys
 * @return array{
 *     valid: bool,
 *     errors: array<string, string>,
 *     data: array{name: string, email: string, message: string}
 * }
 */
function validate_contact_form(array $input): array {
    $name    = isset($input['name'])    && is_string($input['name'])    ? sanitize_input($input['name'])    : '';
    $email   = isset($input['email'])   && is_string($input['email'])   ? sanitize_input($input['email'])   : '';
    $message = isset($input['message']) && is_string($input['message']) ? sanitize_input($input['message']) : '';

    $errors = [];

    // Validate Name
    if (empty($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    } elseif (strlen($name) > 100) {
        $errors['name'] = 'Name must not exceed 100 characters.';
    }

    // Validate Email
    if (empty($email)) {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please provide a valid email address.';
    } elseif (strlen($email) > 254) {
        // 254 chars is the maximum valid email length per RFC 5321
        $errors['email'] = 'Email address is too long.';
    }

    // Validate Message
    if (empty($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters.';
    } elseif (strlen($message) > 2000) {
        $errors['message'] = 'Message must not exceed 2000 characters.';
    }

    return [
        'valid'  => empty($errors),
        'errors' => $errors,
        'data'   => [
            'name'    => $name,
            'email'   => $email,
            'message' => $message,
        ],
    ];
}
