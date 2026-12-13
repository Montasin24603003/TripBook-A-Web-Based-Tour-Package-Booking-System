
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripBook - User Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1 id="logo">TripBook</h1>
        <p>User Management</p>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php" class="active">Users</a>
        <a href="bookings.php">Bookings</a>
        <a href="reports.php">Reports</a>
        <a href="../commonui/index.php">Home</a>
    </nav>

    <main>
        <section class="card">
            <h2>Search User</h2>

            <form action="users.php" method="get">
                <label for="search">User Name:</label>
                <input type="search" id="search" name="search"
                       placeholder="Enter user name">
                <input type="submit" value="Search">
            </form>

            <h2>Registered Users</h2>

            <div class="table-container">
                <table>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>101</td>
                        <td>Rahim Ahmed</td>
                        <td>rahim@example.com</td>
                        <td>Customer</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>102</td>
                        <td>Karim Hasan</td>
                        <td>karim@example.com</td>
                        <td>Manager</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>103</td>
                        <td>Sumaiya Akter</td>
                        <td>sumaiya@example.com</td>
                        <td>Seller</td>
                        <td>Pending</td>
                    </tr>
                </table>
            </div>

            <h2>Update User Status</h2>

            <form action="users.php" method="get">
                <label for="userid">User ID:</label>
                <input type="number" id="userid" name="userid"
                       placeholder="Enter user ID" required>

                <label for="status">Account Status:</label>
                <select id="status" name="status" required>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                </select>

                <input type="submit" value="Update Status">
                <input type="reset" value="Clear">
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 TripBook Admin Panel</p>
    </footer>

</body>
</html>
