<?php
/**
 * tests/ContactFormTest.php — Automated Plain PHP Tests for Contact Form Validation
 * University Semester Project — SPM
 *
 * Run locally:
 *   php tests/ContactFormTest.php
 *
 * Exits with code 0 if all assertions pass, or code 1 if any assertion fails.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/contact_validation.php';

$passed = 0;
$failed = 0;

/**
 * Assert that a boolean condition is true.
 */
function assert_true(bool $condition, string $label): void {
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        fwrite(STDERR, "[FAIL] {$label}\n");
    }
}

/**
 * Run a named test case and handle unexpected exceptions as failures.
 */
function run_test(string $name, callable $fn): void {
    global $failed;

    echo "\nRunning: {$name}\n";
    try {
        $fn();
    } catch (Throwable $e) {
        $failed++;
        fwrite(STDERR, "[FAIL] {$name} threw exception: {$e->getMessage()}\n");
    }
}

/* -------------------------------------------------------------------------
 * Test 1: Empty name rejection
 * ---------------------------------------------------------------------- */
run_test('Empty name rejection', function (): void {
    $result = validate_contact_form([
        'name'    => '   ',
        'email'   => 'ayesha@example.com',
        'message' => 'Interested in the QuickPOS Pro plan.',
    ]);

    assert_true($result['valid'] === false, 'Empty name fails validation');
    assert_true(
        isset($result['errors']['name']) && $result['errors']['name'] === 'Name is required.',
        'Empty name sets expected error message'
    );
    assert_true(!isset($result['errors']['email']), 'Valid email has no error');
    assert_true(!isset($result['errors']['message']), 'Valid message has no error');
});

/* -------------------------------------------------------------------------
 * Test 2: Invalid email rejection
 * ---------------------------------------------------------------------- */
run_test('Invalid email rejection', function (): void {
    $result = validate_contact_form([
        'name'    => 'Ayesha Liaqat',
        'email'   => 'invalid-email-format',
        'message' => 'Interested in the QuickPOS Pro plan.',
    ]);

    assert_true($result['valid'] === false, 'Invalid email fails validation');
    assert_true(
        isset($result['errors']['email']) && $result['errors']['email'] === 'Please provide a valid email address.',
        'Invalid email sets expected error message'
    );
    assert_true(!isset($result['errors']['name']), 'Valid name has no error');
});

/* -------------------------------------------------------------------------
 * Test 3: Empty message rejection
 * ---------------------------------------------------------------------- */
run_test('Empty message rejection', function (): void {
    $result = validate_contact_form([
        'name'    => 'Ayesha Liaqat',
        'email'   => 'ayesha@example.com',
        'message' => '',
    ]);

    assert_true($result['valid'] === false, 'Empty message fails validation');
    assert_true(
        isset($result['errors']['message']) && $result['errors']['message'] === 'Message is required.',
        'Empty message sets expected error message'
    );
    assert_true(!isset($result['errors']['name']), 'Valid name has no error');
    assert_true(!isset($result['errors']['email']), 'Valid email has no error');
});

/* -------------------------------------------------------------------------
 * Test 4: Valid form input acceptance
 * ---------------------------------------------------------------------- */
run_test('Valid form input acceptance', function (): void {
    $result = validate_contact_form([
        'name'    => 'Ayesha Liaqat',
        'email'   => 'ayesha@example.com',
        'message' => 'Hi QuickPOS team, we want a demo for our retail store.',
    ]);

    assert_true($result['valid'] === true, 'Valid input passes validation');
    assert_true($result['errors'] === [], 'Valid input produces zero errors');
    assert_true($result['data']['name'] === 'Ayesha Liaqat', 'Valid name is preserved');
    assert_true($result['data']['email'] === 'ayesha@example.com', 'Valid email is preserved');
});

/* -------------------------------------------------------------------------
 * Test 5: Sanitization strips HTML tags and trims whitespace
 * ---------------------------------------------------------------------- */
run_test('Input sanitization', function (): void {
    $result = validate_contact_form([
        'name'    => '  <b>Ali Khan</b>  ',
        'email'   => '  ali@example.com  ',
        'message' => '  <script>alert(1)</script>Interested in Enterprise plan pricing.  ',
    ]);

    assert_true($result['valid'] === true, 'Sanitized valid input passes validation');
    assert_true($result['data']['name'] === 'Ali Khan', 'HTML tags and extra spaces are stripped from name');
    assert_true($result['data']['email'] === 'ali@example.com', 'Whitespace is trimmed from email');
    assert_true(
        strpos($result['data']['message'], '<script>') === false,
        'Script tags are stripped from message'
    );
});

echo "\n----------------------------------------\n";
echo "Total Passed: {$passed} | Total Failed: {$failed}\n";
echo "----------------------------------------\n";

exit($failed > 0 ? 1 : 0);
