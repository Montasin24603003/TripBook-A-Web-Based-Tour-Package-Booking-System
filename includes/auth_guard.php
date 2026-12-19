<?php
/**
 * Session, Cookie, and Security Helpers
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool
{
    return isset($_SESSION['admin_id']);
}

function requireAdmin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in first to access the Admin panel.');
        header('Location: index.php?page=login');
        exit;
    }
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Cookie Helpers (Remember Email & Preferred Role)
 */
function setRememberCookies(string $email, string $role): void
{
    $expiry = time() + (86400 * 7); // 7 days
    setcookie('tripbook_email', $email, $expiry, '/');
    setcookie('tripbook_role', $role, $expiry, '/');
}

function clearRememberCookies(): void
{
    setcookie('tripbook_email', '', time() - 3600, '/');
    setcookie('tripbook_role', '', time() - 3600, '/');
}

function getRememberedEmail(): string
{
    return $_COOKIE['tripbook_email'] ?? '';
}

function getRememberedRole(): string
{
    return $_COOKIE['tripbook_role'] ?? 'admin';
}
