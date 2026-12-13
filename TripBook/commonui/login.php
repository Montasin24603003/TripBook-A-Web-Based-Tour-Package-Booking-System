<?php
$error = "";
$message = "";
$allowedRoles = ["admin", "customer", "manager", "seller"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (strlen($password) < 8 || !preg_match("/[A-Z]/", $password)
        || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $error = "Password must be 8+ characters with uppercase, lowercase and a number.";
    } elseif (!in_array($role, $allowedRoles, true)) {
        $error = "Please select a valid user role.";
    } else {
        // Demo only: real sign-in needs saved accounts and password_verify().
        $message = "Input looks valid. (Demo only; login is not connected to user accounts.)";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1 id="logo">TripBook</h1>
        <p>Welcome Back! Please Login</p>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php" class="active">Login</a>
        <a href="../admin/register.php">Admin Registration</a>
    </nav>
    <main>
        <section class="card">
            <h2>Account Login</h2>
            <p>Enter your account details below.</p>

            <?php if ($error !== ""): ?>
                <p class="error-message" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>
            <?php if ($message !== ""): ?>
                <p class="success-message" role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>

            <form action="login.php" method="post">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required
                       value="<?php echo htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>">

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password"
                       minlength="8" required>

                <label for="role">Select User Role:</label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <?php foreach ($allowedRoles as $allowedRole): ?>
                        <option value="<?php echo htmlspecialchars($allowedRole, ENT_QUOTES, "UTF-8"); ?>"
                            <?php echo (($_POST["role"] ?? "") === $allowedRole) ? "selected" : ""; ?>>
                            <?php echo ucfirst($allowedRole); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="submit" value="Login">
                <input type="reset" value="Clear">
            </form>
            <p>New administrator? <a href="../admin/register.php">Register here</a></p>
        </section>
    </main>
    <footer><p>&copy; 2026 TripBook</p></footer>
</body>
</html>
