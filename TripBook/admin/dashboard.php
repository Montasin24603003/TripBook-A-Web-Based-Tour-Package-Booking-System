
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1 id="logo">TripBook</h1>
        <p>Administrator Dashboard</p>
    </header>

    <nav>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="bookings.php">Bookings</a>
        <a href="reports.php">Reports</a>
        <a href="manager.php">Manager</a>
        <a href="../commonui/index.php">Home</a>
        <a href="../commonui/login.php">Logout</a>
    </nav>

    <main>
        <section class="card">
            <h2>Dashboard Overview</h2>
            <p>Welcome to the TripBook administration panel.</p>
            <p>Use the navigation menu to access management pages.</p>

            <div class="table-container">
                <table>
                    <tr>
                        <th>Information</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td>Registered Users</td>
                        <td>150</td>
                    </tr>
                    <tr>
                        <td>Total Bookings</td>
                        <td>320</td>
                    </tr>
                    <tr>
                        <td>Pending Bookings</td>
                        <td>25</td>
                    </tr>
                    <tr>
                        <td>Available Travel Services</td>
                        <td>18</td>
                    </tr>
                </table>
            </div>

            <h3>Admin Responsibilities</h3>
            <ul>
                <li>Manage registered users.</li>
                <li>Monitor ticket booking records.</li>
                <li>Review booking status information.</li>
                <li>Monitor travel services.</li>
                <li>View system reports.</li>
            </ul>

            <h3>Quick Access</h3>
            <ul>
                <li><a href="users.php">Manage Users</a></li>
                <li><a href="bookings.php">Manage Bookings</a></li>
                <li><a href="reports.php">View Reports</a></li>
                <li><a href="manager.php">Manager Workspace</a></li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 TripBook Admin Panel</p>
    </footer>

</body>
</html>
