
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape output to prevent XSS.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to another page.
 */
function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

/**
 * Check whether an application user is logged in.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Require application authentication.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        redirect('/adentra-app/login.php');
    }
}

/**
 * Get the current application user.
 */
function current_user(): ?array
{
    global $pdo;

    if (!is_logged_in()) {
        return null;
    }

    $stmt = $pdo->prepare("
        SELECT id, name, email, status
        FROM app_users
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch();

    return $user ?: null;
}

/**
 * Generate a CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Verify a CSRF token.
 */
function verify_csrf_token(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }
}
