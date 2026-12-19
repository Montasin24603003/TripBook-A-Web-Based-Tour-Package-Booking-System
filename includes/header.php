<?php
$pageTitle = $pageTitle ?? 'TripBook';
$headerSubtitle = $headerSubtitle ?? 'Online Travel Ticket Booking System';
$activePage = $activePage ?? 'home';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3867f4">
    <title><?= h($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1 id="logo">✈ TripBook</h1>
        <p><?= h($headerSubtitle) ?></p>
        <?php if (isLoggedIn()): ?>
            <p class="session-banner">
                Logged in as <strong><?= h($_SESSION['admin_name']) ?></strong>
                (<?= h(ucfirst($_SESSION['admin_role'] ?? 'admin')) ?>)
                <?php if (!empty($_COOKIE['tripbook_email'])): ?>
                    · Cookie active: <?= h($_COOKIE['tripbook_email']) ?>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </header>

    <nav>
        <a href="index.php?page=home" class="<?= $activePage === 'home' ? 'active' : '' ?>">Home</a>
        <?php if (isLoggedIn()): ?>
            <a href="index.php?page=dashboard" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="index.php?page=users" class="<?= $activePage === 'users' ? 'active' : '' ?>">Users</a>
            <a href="index.php?page=bookings" class="<?= $activePage === 'bookings' ? 'active' : '' ?>">Bookings</a>
            <a href="index.php?page=services" class="<?= $activePage === 'services' ? 'active' : '' ?>">Services</a>
            <a href="index.php?page=reports" class="<?= $activePage === 'reports' ? 'active' : '' ?>">Reports</a>
            <a href="index.php?page=manager" class="<?= $activePage === 'manager' ? 'active' : '' ?>">Manager</a>
            <a href="index.php?page=logout">Logout</a>
        <?php else: ?>
            <a href="index.php?page=login" class="<?= $activePage === 'login' ? 'active' : '' ?>">Login</a>
            <a href="index.php?page=register" class="<?= $activePage === 'register' ? 'active' : '' ?>">Admin Registration</a>
            <a href="index.php?page=dashboard" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Admin Panel</a>
        <?php endif; ?>
    </nav>

    <main>
        <?php if ($flash): ?>
            <div class="<?= $flash['type'] === 'success' ? 'success-message' : 'error-message' ?> flash-box" role="alert">
                <?= h($flash['message']) ?>
            </div>
        <?php endif; ?>
