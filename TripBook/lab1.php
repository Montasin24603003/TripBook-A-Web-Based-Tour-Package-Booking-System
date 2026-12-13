<?php
// ==============================================================================
// TripBook - Web Development Lab 1: Introduction to PHP
// ==============================================================================
// In this first lab, we learn:
// 1. PHP syntax and tags: <?php ... ?>
// 2. Variables ($name, $price) and Data Types (String, Integer, Float, Boolean)
// 3. Outputting with echo and string concatenation (.)
// 4. Basic arithmetic operations (+, -, *, /)
// 5. Conditional statements (if, elseif, else)
// 6. Arrays and loops (foreach)
// 7. Handling user input from forms ($_POST)
// ==============================================================================

// --- 1. Variables & Data Types ---
$labTitle = "TripBook - First PHP Lab";
$studentName = "Student"; // You can change this to your name
$isLoggedIn = true;

// --- 2. Arrays: Destinations List ---
$destinations = [
    ["name" => "Cox's Bazar Beach", "category" => "Beach", "price" => 1500],
    ["name" => "Sajek Valley", "category" => "Mountain", "price" => 2500],
    ["name" => "Sylhet Tea Gardens", "category" => "Nature", "price" => 1800],
    ["name" => "Sundarbans Safari", "category" => "Adventure", "price" => 3200]
];

// --- 3. Form Handling (POST Request) ---
$bookingReceipt = null;
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collecting data safely from form
    $passengerName = htmlspecialchars(trim($_POST["passenger_name"] ?? ""));
    $selectedDestination = htmlspecialchars(trim($_POST["destination"] ?? ""));
    $ticketQuantity = (int)($_POST["quantity"] ?? 1);
    $userType = htmlspecialchars(trim($_POST["user_type"] ?? "regular"));

    // Validation
    if (empty($passengerName) || empty($selectedDestination) || $ticketQuantity < 1) {
        $errorMsg = "Please fill in all required fields with valid values.";
    } else {
        // Find price of chosen destination
        $unitPrice = 0;
        foreach ($destinations as $dest) {
            if ($dest["name"] === $selectedDestination) {
                $unitPrice = $dest["price"];
                break;
            }
        }

        // Subtotal calculation
        $subtotal = $unitPrice * $ticketQuantity;

        // Conditional statement: Discount logic
        $discountRate = 0;
        if ($userType === "student") {
            $discountRate = 0.15; // 15% discount for students
        } elseif ($ticketQuantity >= 4) {
            $discountRate = 0.10; // 10% group discount
        }

        $discountAmount = $subtotal * $discountRate;
        $finalTotal = $subtotal - $discountAmount;

        // Store result to show in receipt
        $bookingReceipt = [
            "name" => $passengerName,
            "destination" => $selectedDestination,
            "quantity" => $ticketQuantity,
            "unitPrice" => $unitPrice,
            "subtotal" => $subtotal,
            "discount" => $discountAmount,
            "finalTotal" => $finalTotal,
            "userType" => $userType
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $labTitle; ?></title>
    <!-- Linking TripBook style if available -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Standalone fallback styles to match TripBook theme */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fb;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #3867f4;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        nav {
            background: #254ac2;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 900px;
            margin: 25px auto;
            padding: 0 15px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .concept-badge {
            display: inline-block;
            background: #e7efff;
            color: #2b50d8;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #e0e0e0;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f1f4fc;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #3867f4;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }
        button:hover {
            background-color: #254ac2;
        }
        .alert-error {
            background-color: #ffe6e6;
            color: #d63031;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .receipt-box {
            background: #eefcf3;
            border: 1px solid #b7eed0;
            padding: 18px;
            border-radius: 6px;
            margin-top: 15px;
        }
        .code-snippet {
            background: #2d3436;
            color: #dfe6e9;
            padding: 10px 14px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 13px;
            overflow-x: auto;
        }
    </style>
</head>
<body>

    <header>
        <h1>✈ TripBook - PHP Lab 1</h1>
        <p>Introduction to Server-Side Web Development with PHP</p>
    </header>

    <nav>
        <a href="commonui/index.php">TripBook Home</a>
        <a href="commonui/login.php">Login</a>
        <a href="lab1.php">PHP Lab 1 (Active)</a>
    </nav>

    <div class="container">

        <!-- PART 1: PHP BASICS & VARIABLES -->
        <section class="card">
            <span class="concept-badge">Topic 1: Echo & Variables</span>
            <h2>1. PHP Variables & Output</h2>
            <p>
                <strong>Server Message:</strong>
                <?php
                    // echo is used to print text or HTML to the browser
                    echo "Hello, <em>" . $studentName . "</em>! Welcome to your first PHP script.";
                ?>
            </p>
            <p>
                <strong>Current Date & Server Time:</strong>
                <?php
                    // Built-in PHP function date()
                    echo date("l, F j, Y - h:i A");
                ?>
            </p>
            <div class="code-snippet">
                // PHP Code used above:<br>
                $studentName = "<?php echo $studentName; ?>";<br>
                echo "Hello, " . $studentName;
            </div>
        </section>

        <!-- PART 2: ARRAYS & FOREACH LOOP -->
        <section class="card">
            <span class="concept-badge">Topic 2: Arrays & Loops</span>
            <h2>2. Available Travel Packages (Loaded via PHP Loop)</h2>
            <p>The table below is generated dynamically using a PHP <code>foreach</code> loop over an associative array.</p>

            <table>
                <thead>
                    <tr>
                        <th>Destination</th>
                        <th>Category</th>
                        <th>Ticket Price (BDT)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Looping through each destination in our $destinations array
                    foreach ($destinations as $dest) {
                        echo "<tr>";
                        echo "<td>" . $dest["name"] . "</td>";
                        echo "<td>" . $dest["category"] . "</td>";
                        echo "<td>৳ " . number_format($dest["price"], 2) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <!-- PART 3: FORMS & LOGIC (GET/POST) -->
        <section class="card">
            <span class="concept-badge">Topic 3: Forms, $_POST & Conditional Logic</span>
            <h2>3. Quick Ticket Booking Form</h2>
            <p>Submit this form to test how PHP processes form inputs, performs calculations, and applies conditional discounts.</p>

            <?php if (!empty($errorMsg)): ?>
                <div class="alert-error"><?php echo $errorMsg; ?></div>
            <?php endif; ?>

            <form action="lab1.php" method="POST">
                <div class="form-group">
                    <label for="passenger_name">Passenger Name:</label>
                    <input type="text" id="passenger_name" name="passenger_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="destination">Select Destination:</label>
                    <select id="destination" name="destination" required>
                        <option value="">-- Choose Destination --</option>
                        <?php
                        foreach ($destinations as $dest) {
                            echo '<option value="' . $dest["name"] . '">' . $dest["name"] . " (৳ " . $dest["price"] . ')</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Number of Tickets:</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" required>
                </div>

                <div class="form-group">
                    <label for="user_type">Passenger Type:</label>
                    <select id="user_type" name="user_type">
                        <option value="regular">Regular Passenger</option>
                        <option value="student">Student (15% Lab Discount!)</option>
                    </select>
                </div>

                <button type="submit">Calculate & Book Ticket</button>
            </form>

            <?php if ($bookingReceipt): ?>
                <div class="receipt-box">
                    <h3>🎉 Booking Summary (Generated by PHP)</h3>
                    <p><strong>Passenger:</strong> <?php echo $bookingReceipt["name"]; ?></p>
                    <p><strong>Destination:</strong> <?php echo $bookingReceipt["destination"]; ?></p>
                    <p><strong>Tickets:</strong> <?php echo $bookingReceipt["quantity"]; ?> × ৳ <?php echo number_format($bookingReceipt["unitPrice"], 2); ?></p>
                    <p><strong>Subtotal:</strong> ৳ <?php echo number_format($bookingReceipt["subtotal"], 2); ?></p>
                    <p><strong>Discount Applied:</strong> - ৳ <?php echo number_format($bookingReceipt["discount"], 2); ?>
                        <?php
                        if ($bookingReceipt["userType"] === "student") {
                            echo "<em>(Student Special 15%)</em>";
                        } elseif ($bookingReceipt["quantity"] >= 4) {
                            echo "<em>(Group Discount 10%)</em>";
                        } else {
                            echo "<em>(None)</em>";
                        }
                        ?>
                    </p>
                    <hr>
                    <h4>Total Payable: ৳ <?php echo number_format($bookingReceipt["finalTotal"], 2); ?></h4>
                </div>
            <?php endif; ?>

        </section>

    </div>

</body>
</html>
