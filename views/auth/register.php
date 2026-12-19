<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Admin Registration</h2>
    <p>Create a new administrator account stored securely in MySQL with <code>password_hash()</code>.</p>

    <?php if (!empty($errors)): ?>
        <div class="error-message" role="alert">
            <?php foreach ($errors as $err): ?>
                <div>• <?= h($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form id="registrationForm" action="index.php?page=register" method="post" novalidate>
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name"
               value="<?= h($_POST['fullname'] ?? '') ?>">
        <p id="fullnameError" class="field-message" aria-live="polite"></p>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email"
               value="<?= h($_POST['email'] ?? '') ?>">
        <p id="emailError" class="field-message" aria-live="polite"></p>

        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" placeholder="Example: 01712345678"
               value="<?= h($_POST['phone'] ?? '') ?>">
        <p id="phoneError" class="field-message" aria-live="polite"></p>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Choose a username"
               value="<?= h($_POST['username'] ?? '') ?>">
        <p id="usernameError" class="field-message" aria-live="polite"></p>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="8+ chars, upper, lower, number">
        <p id="passwordError" class="field-message" aria-live="polite"></p>

        <label for="confirmPassword">Confirm Password:</label>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your password">
        <p id="confirmPasswordError" class="field-message" aria-live="polite"></p>

        <label for="adminid">Admin ID:</label>
        <input type="text" id="adminid" name="adminid" placeholder="Example: ADM-1002"
               value="<?= h($_POST['adminid'] ?? '') ?>">
        <p id="adminidError" class="field-message" aria-live="polite"></p>

        <label for="department">Department:</label>
        <select id="department" name="department">
            <option value="">Select Department</option>
            <?php foreach ($departments as $dept): ?>
                <option value="<?= h($dept) ?>" <?= (($_POST['department'] ?? '') === $dept) ? 'selected' : '' ?>>
                    <?= ucfirst($dept) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="joiningdate">Joining Date:</label>
        <input type="date" id="joiningdate" name="joiningdate"
               value="<?= h($_POST['joiningdate'] ?? date('Y-m-d')) ?>">

        <input type="submit" value="Register Admin">
        <input type="reset" value="Clear Form">
    </form>

    <p>Already registered? <a href="index.php?page=login">Login here</a></p>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
