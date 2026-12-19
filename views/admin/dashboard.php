<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Admin Dashboard Overview</h2>
    <p>Live statistics queried from the <code>tripbook_db</code> MySQL database via MVC Models.</p>

    <div class="stats-grid">
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['total_users'] ?></span>
            <span class="stat-label">Registered Users</span>
        </div>
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['total_bookings'] ?></span>
            <span class="stat-label">Total Bookings</span>
        </div>
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['pending_bookings'] ?></span>
            <span class="stat-label">Pending Bookings</span>
        </div>
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['total_services'] ?></span>
            <span class="stat-label">Travel Services</span>
        </div>
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['total_admins'] ?></span>
            <span class="stat-label">Admin Accounts</span>
        </div>
        <div class="stat-box">
            <span class="stat-number">৳<?= number_format((float) $stats['confirmed_revenue'], 0) ?></span>
            <span class="stat-label">Confirmed Revenue</span>
        </div>
    </div>

    <h3>Active Session &amp; Cookie State</h3>
    <div class="table-container">
        <table>
            <tr>
                <th>Storage Type</th>
                <th>Key</th>
                <th>Current Value</th>
            </tr>
            <tr>
                <td>PHP Session</td>
                <td><code>$_SESSION['admin_name']</code></td>
                <td><?= h($_SESSION['admin_name'] ?? '') ?> (<?= h($_SESSION['admin_code'] ?? '') ?>)</td>
            </tr>
            <tr>
                <td>PHP Session</td>
                <td><code>$_SESSION['admin_email']</code></td>
                <td><?= h($_SESSION['admin_email'] ?? '') ?></td>
            </tr>
            <tr>
                <td>PHP Session</td>
                <td><code>$_SESSION['login_time']</code></td>
                <td><?= h($_SESSION['login_time'] ?? '') ?></td>
            </tr>
            <tr>
                <td>Browser Cookie</td>
                <td><code>$_COOKIE['tripbook_email']</code></td>
                <td><?= h($_COOKIE['tripbook_email'] ?? 'Not set (Remember Me unchecked)') ?></td>
            </tr>
        </table>
    </div>

    <h3>Admin CRUD Operations</h3>
    <div class="portal-grid">
        <article class="portal-card">
            <h3>👥 Manage Users</h3>
            <p>Create, Search (AJAX), Edit, Update Status, and Delete users.</p>
            <a class="button-link" href="index.php?page=users">Open Users</a>
        </article>
        <article class="portal-card">
            <h3>🎫 Manage Bookings</h3>
            <p>Create, Filter (AJAX), Edit, Update Status, and Delete bookings.</p>
            <a class="button-link" href="index.php?page=bookings">Open Bookings</a>
        </article>
        <article class="portal-card">
            <h3>🚌 Travel Services</h3>
            <p>Create, Read, Update, and Delete bus/train/air travel services.</p>
            <a class="button-link" href="index.php?page=services">Open Services</a>
        </article>
        <article class="portal-card">
            <h3>📊 System Reports</h3>
            <p>Live MySQL summaries and AJAX JSON report filtering by date range.</p>
            <a class="button-link" href="index.php?page=reports">Open Reports</a>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
