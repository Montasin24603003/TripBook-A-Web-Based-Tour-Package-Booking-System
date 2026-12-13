
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - Reports</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1 id="logo">TripBook</h1>
        <p>System Reports</p>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="bookings.php">Bookings</a>
        <a href="reports.php" class="active">Reports</a>
        <a href="../commonui/index.php">Home</a>
    </nav>

    <main>
        <section class="card">
            <h2>Booking Summary</h2>

            <div class="table-container">
                <table>
                    <tr>
                        <th>Report Category</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td>Total Bookings</td>
                        <td>320</td>
                    </tr>
                    <tr>
                        <td>Confirmed Bookings</td>
                        <td>250</td>
                    </tr>
                    <tr>
                        <td>Pending Bookings</td>
                        <td>25</td>
                    </tr>
                    <tr>
                        <td>Cancelled Bookings</td>
                        <td>45</td>
                    </tr>
                </table>
            </div>

            <h2>Generate Report</h2>

            <form action="reports.php" method="get">
                <label for="reporttype">Report Type:</label>
                <select id="reporttype" name="reporttype" required>
                    <option value="booking">Booking Report</option>
                    <option value="user">User Report</option>
                    <option value="travel">Travel Service Report</option>
                </select>

                <label for="startdate">Start Date:</label>
                <input type="date" id="startdate" name="startdate" required>

                <label for="enddate">End Date:</label>
                <input type="date" id="enddate" name="enddate" required>

                <input type="submit" value="Generate Report">
                <input type="reset" value="Clear">
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 TripBook Admin Panel</p>
    </footer>

</body>
</html>
