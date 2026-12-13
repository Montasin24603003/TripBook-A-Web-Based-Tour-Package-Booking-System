
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - Booking Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1 id="logo">TripBook</h1>
        <p>Ticket Booking Management</p>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="bookings.php" class="active">Bookings</a>
        <a href="reports.php">Reports</a>
        <a href="manager.php">Manager</a>
        <a href="../commonui/index.php">Home</a>
    </nav>

    <main>
        <section class="card">
            <h2>Booking Records</h2>

            <div class="table-container">
                <table>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Travel Type</th>
                        <th>Destination</th>
                        <th>Travel Date</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>TB1001</td>
                        <td>Rahim Ahmed</td>
                        <td>Bus</td>
                        <td>Dhaka to Chattogram</td>
                        <td>2026-11-10</td>
                        <td>Confirmed</td>
                    </tr>
                    <tr>
                        <td>TB1002</td>
                        <td>Karim Hasan</td>
                        <td>Train</td>
                        <td>Dhaka to Khulna</td>
                        <td>2026-11-12</td>
                        <td>Pending</td>
                    </tr>
                    <tr>
                        <td>TB1003</td>
                        <td>Sumaiya Akter</td>
                        <td>Air</td>
                        <td>Dhaka to Cox's Bazar</td>
                        <td>2026-11-15</td>
                        <td>Confirmed</td>
                    </tr>
                </table>
            </div>

            <h2>Update Booking Status</h2>

            <form action="bookings.php" method="get">
                <label for="bookingid">Booking ID:</label>
                <input type="text" id="bookingid" name="bookingid"
                       placeholder="Example: TB1001" required>

                <label for="bookingstatus">Booking Status:</label>
                <select id="bookingstatus" name="bookingstatus" required>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <input type="submit" value="Update Booking">
                <input type="reset" value="Clear">
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 TripBook Admin Panel</p>
    </footer>

</body>
</html>
