<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Account Login</h2>
    <p>Sign in with your administrator credentials. Both PHP server-side validation and Session/Cookie tracking are enabled.</p>

    <?php if ($error !== ''): ?>
        <p class="error-message" role="alert"><?= h($error) ?></p>
    <?php endif; ?>
    <?php if ($message !== ''): ?>
        <p class="success-message" role="status"><?= h($message) ?></p>
    <?php endif; ?>

    <form id="loginForm" action="index.php?page=login" method="post" novalidate>
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email"
               value="<?= h($emailValue) ?>">
        <p id="loginEmailError" class="field-message" aria-live="polite"></p>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password">
        <p id="loginPasswordError" class="field-message" aria-live="polite"></p>

        <label for="role">Select User Role:</label>
        <select id="role" name="role">
            <option value="">Select Role</option>
            <?php foreach ($allowedRoles as $allowedRole): ?>
                <option value="<?= h($allowedRole) ?>" <?= ($roleValue === $allowedRole) ? 'selected' : '' ?>>
                    <?= ucfirst($allowedRole) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="checkbox-label">
            <input type="checkbox" name="remember" value="1" <?= getRememberedEmail() !== '' ? 'checked' : '' ?>>
            Remember my email &amp; role for 7 days (Cookie)
        </label>

        <div class="form-actions">
            <input type="submit" value="Login">
            <input type="reset" value="Clear">
            <?php if (getRememberedEmail() !== ''): ?>
                <a class="button-link secondary-btn" href="index.php?page=login&clear_cookie=1">Clear Cookie</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="notice">
        <strong>Demo Admin Account (seeded in MySQL):</strong><br>
        Email: <code>admin@tripbook.com</code> · Password: <code>Admin123</code> · Role: <code>Admin</code>
    </div>

    <p>New administrator? <a href="index.php?page=register">Register here</a></p>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
