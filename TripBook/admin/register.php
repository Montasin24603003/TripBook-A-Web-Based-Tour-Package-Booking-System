<?php
function h($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$errors = [];
$success = "";
$departments = ["administration", "operations", "support"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $adminId = trim($_POST["adminid"] ?? "");
    $department = $_POST["department"] ?? "";
    $joiningDate = $_POST["joiningdate"] ?? "";

    if ($name === "" || !preg_match("/^[\p{L} ]+$/u", $name)) {
        $errors[] = "Name is required; use letters and spaces only.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors[] = "Enter a valid 11-digit Bangladesh mobile number.";
    }
    if (!preg_match("/^[A-Za-z0-9_.-]{4,20}$/", $username)) {
        $errors[] = "Username must be 4 to 20 characters (letters, numbers, dot, dash or underscore).";
    }
    if (strlen($password) < 8 || !preg_match("/[A-Z]/", $password)
        || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $errors[] = "Password must be 8+ characters with uppercase, lowercase and a number.";
    }
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }
    if (!preg_match("/^ADM-[0-9]{4,6}$/i", $adminId)) {
        $errors[] = "Admin ID must look like ADM-1001.";
    }
    if (!in_array($department, $departments, true)) {
        $errors[] = "Please select a department.";
    }

    $dateIsReal = preg_match("/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/", $joiningDate, $dateParts)
        && checkdate((int) $dateParts[2], (int) $dateParts[3], (int) $dateParts[1]);
    if (!$dateIsReal || $joiningDate > date("Y-m-d")) {
        $errors[] = "Enter a real joining date that is not in the future.";
    }

    if (empty($errors)) {
        $success = "All fields are valid. (Demo only; account details are not saved.)";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - Admin Registration</title>
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>
    <header>
        <h1 id="logo">✈ TripBook</h1>
        <p>Administrator Registration Portal</p>
    </header>

    <nav>
        <a href="../commonui/index.php">Home</a>
        <a href="../commonui/login.php">Login</a>
        <a href="register.php" class="active">Admin Registration</a>
        <a href="dashboard.php">Dashboard</a>
    </nav>

    <main>
        <section class="card">
            <h2>Admin Registration</h2>
            <p>Create an administrator profile for TripBook.</p>

            <form id="registrationForm" action="register.php" method="post">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required value="<?php echo h($_POST['fullname'] ?? ''); ?>">
                <p id="fullnameError" class="field-message" aria-live="polite"></p>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo h($_POST['email'] ?? ''); ?>">
                <p id="emailError" class="field-message" aria-live="polite"></p>

                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" placeholder="Example: 01712345678" required pattern="01[3-9][0-9]{8}" value="<?php echo h($_POST['phone'] ?? ''); ?>">
                <p id="phoneError" class="field-message" aria-live="polite"></p>

                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Choose a username" required minlength="4" maxlength="20" pattern="[A-Za-z0-9_.-]{4,20}" value="<?php echo h($_POST['username'] ?? ''); ?>">
                <p id="usernameError" class="field-message" aria-live="polite"></p>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Create a password" required minlength="8">
                <p id="passwordError" class="field-message" aria-live="polite"></p>

                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your password" required minlength="8">
                <p id="confirmPasswordError" class="field-message" aria-live="polite"></p>

                <label for="adminid">Admin ID:</label>
                <input type="text" id="adminid" name="adminid" placeholder="Example: ADM-1001" required pattern="ADM-[0-9]{4,6}" value="<?php echo h($_POST['adminid'] ?? ''); ?>">
                <p id="adminidError" class="field-message" aria-live="polite"></p>

                <label for="department">Department:</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="administration" <?php echo (($_POST["department"] ?? "") === "administration") ? "selected" : ""; ?>>Administration</option>
                    <option value="operations" <?php echo (($_POST["department"] ?? "") === "operations") ? "selected" : ""; ?>>Operations</option>
                    <option value="support" <?php echo (($_POST["department"] ?? "") === "support") ? "selected" : ""; ?>>Customer Support</option>
                </select>
                <p id="departmentError" class="field-message" aria-live="polite"></p>

                <label for="joiningdate">Joining Date:</label>
                <input type="date" id="joiningdate" name="joiningdate" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo h($_POST['joiningdate'] ?? ''); ?>">
                <p id="joiningdateError" class="field-message" aria-live="polite"></p>

                <div id="formMessage" class="validation-message" aria-live="polite">
                    <?php foreach ($errors as $error): ?>
                        <p class="error-message"><?php echo h($error); ?></p>
                    <?php endforeach; ?>
                    <?php if ($success): ?>
                        <p class="success-message"><?php echo h($success); ?></p>
                    <?php endif; ?>
                </div>

                <input type="submit" value="Register Admin">
                <input type="reset" value="Clear Form">
            </form>

            <p>Already registered? <a href="../commonui/login.php">Login here</a></p>
        </section>
    </main>

    <footer><p>&copy; 2026 TripBook Admin Portal</p></footer>
</body>
</html>


