<?php
function h($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$searchError = "";
$searchSuccess = "";
$updateError = "";
$updateSuccess = "";
$operations = ["booking-review", "service-update", "customer-support", "incident-report"];

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["bookingid"])) {
    $bookingId = trim($_GET["bookingid"]);
    $travelType = $_GET["traveltype"] ?? "";

    if ($bookingId !== "" && !preg_match("/^TB[0-9]{4}$/", $bookingId)) {
        $searchError = "Booking ID must look like TB1001.";
    } elseif (!in_array($travelType, ["", "bus", "train", "air"], true)) {
        $searchError = "Please choose a valid travel type.";
    } elseif ($bookingId !== "") {
        $searchSuccess = "Search details are valid. (Demo only; booking search is not connected.)";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["managername"] ?? "");
    $email = trim($_POST["manageremail"] ?? "");
    $password = $_POST["managerpassword"] ?? "";
    $operation = $_POST["operation"] ?? "";
    $reference = trim($_POST["bookingreference"] ?? "");
    $priority = $_POST["priority"] ?? "";
    $notes = trim($_POST["notes"] ?? "");

    if ($name === "" || !preg_match("/^[\p{L} ]+$/u", $name)) {
        $updateError = "Enter a name using letters and spaces only.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $updateError = "Enter a valid work email address.";
    } elseif (strlen($password) < 8 || !preg_match("/[A-Z]/", $password)
        || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $updateError = "Password must be 8+ characters with uppercase, lowercase and a number.";
    } elseif (!in_array($operation, $operations, true)) {
        $updateError = "Please select a valid operation.";
    } elseif ($reference !== "" && !preg_match("/^TB[0-9]{4}$/", $reference)) {
        $updateError = "Booking reference must look like TB1001.";
    } elseif (!in_array($priority, ["normal", "high", "urgent"], true)) {
        $updateError = "Please select a valid priority.";
    } elseif (strlen($notes) < 10) {
        $updateError = "Update notes must contain at least 10 characters.";
    } else {
        $updateSuccess = "All fields are valid. (Demo only; update is not saved.)";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - Manager Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1 id="logo">TripBook</h1>
        <p>Manager Portal | Travel Operations</p>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="bookings.php">Bookings</a>
        <a href="reports.php">Reports</a>
        <a href="manager.php" class="active">Manager</a>
        <a href="../commonui/index.php">Home</a>
    </nav>

    <main>
        <section class="card">
            <h2>Manager Workspace</h2>
            <div class="manager-grid">
                <section class="manager-panel">
                    <h3>Find a Booking</h3>
                    <form action="manager.php" method="get">
                        <label for="searchBookingId">Booking ID</label>
                        <input type="search" id="searchBookingId" name="bookingid"
                               placeholder="Example: TB1001"
                               value="<?php echo h($_GET["bookingid"] ?? ""); ?>">

                        <label for="searchTravelType">Travel Type</label>
                        <select id="searchTravelType" name="traveltype">
                            <option value="">All travel types</option>
                            <?php foreach (["bus", "train", "air"] as $type): ?>
                                <option value="<?php echo h($type); ?>"
                                    <?php echo (($_GET["traveltype"] ?? "") === $type) ? "selected" : ""; ?>>
                                    <?php echo ucfirst($type); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="submit" value="Search Booking">
                        <input type="reset" value="Clear">
                    </form>
                    <?php if ($searchError !== ""): ?>
                        <p class="error-message" role="alert"><?php echo h($searchError); ?></p>
                    <?php elseif ($searchSuccess !== ""): ?>
                        <p class="success-message" role="status"><?php echo h($searchSuccess); ?></p>
                    <?php endif; ?>
                </section>

                <section class="manager-panel">
                    <h3>Submit Operations Update</h3>
                    <form action="manager.php" method="post">
                        <label for="managerName">Manager Name</label>
                        <input type="text" id="managerName" name="managername" required
                               value="<?php echo h($_POST["managername"] ?? ""); ?>">

                        <label for="managerEmail">Work Email</label>
                        <input type="email" id="managerEmail" name="manageremail" required
                               value="<?php echo h($_POST["manageremail"] ?? ""); ?>">

                        <label for="managerPassword">Password</label>
                        <input type="password" id="managerPassword" name="managerpassword"
                               minlength="8" required>

                        <label for="operation">Operation</label>
                        <select id="operation" name="operation" required>
                            <option value="">Choose an operation</option>
                            <?php foreach ($operations as $item): ?>
                                <option value="<?php echo h($item); ?>"
                                    <?php echo (($_POST["operation"] ?? "") === $item) ? "selected" : ""; ?>>
                                    <?php echo ucwords(str_replace("-", " ", $item)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label for="bookingReference">Booking Reference (if applicable)</label>
                        <input type="text" id="bookingReference" name="bookingreference"
                               placeholder="Example: TB1001"
                               value="<?php echo h($_POST["bookingreference"] ?? ""); ?>">

                        <label for="priority">Priority</label>
                        <select id="priority" name="priority" required>
                            <?php foreach (["normal", "high", "urgent"] as $level): ?>
                                <option value="<?php echo h($level); ?>"
                                    <?php echo (($_POST["priority"] ?? "normal") === $level) ? "selected" : ""; ?>>
                                    <?php echo ucfirst($level); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label for="notes">Update Notes</label>
                        <textarea id="notes" name="notes" rows="4" minlength="10" required><?php echo h($_POST["notes"] ?? ""); ?></textarea>

                        <input type="submit" value="Submit Update">
                        <input type="reset" value="Clear Form">
                    </form>
                    <?php if ($updateError !== ""): ?>
                        <p class="error-message" role="alert"><?php echo h($updateError); ?></p>
                    <?php elseif ($updateSuccess !== ""): ?>
                        <p class="success-message" role="status"><?php echo h($updateSuccess); ?></p>
                    <?php endif; ?>
                </section>
            </div>

            <div class="notice">
                <strong>Note:</strong> This version validates the input, but does not save updates to a database.
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 TripBook Manager Portal</p>
        <p>Travel Operations Management System</p>
    </footer>
</body>
</html>
