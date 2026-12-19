<?php require __DIR__ . '/../includes/header.php'; ?>

<section class="hero-banner">
    <div>
        <p>✦ YOUR NEXT ADVENTURE STARTS HERE</p>
        <h2>Make memories.<br>Not just plans.</h2>
        <p>Explore new destinations and manage travel bookings, users, and services in one MVC-powered platform.</p>
        <a class="button-link" href="index.php?page=<?= isLoggedIn() ? 'dashboard' : 'login' ?>">
            <?= isLoggedIn() ? 'Open Admin Dashboard →' : 'Start your journey →' ?>
        </a>
    </div>
    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1000&q=85" alt="Beautiful mountain lake and travel destination">
</section>

<section class="card">
    <h2>User Category Navigation Dashboard</h2>
    <p>Select your user category portal below to access your role-specific pages.</p>

    <div class="portal-grid">
        <article class="portal-card">
            <h3>🛡️ Admin Portal</h3>
            <p>Full MVC CRUD for Users, Bookings, Travel Services, System Reports, and Admin Registration.</p>
            <p>
                <a class="button-link" href="index.php?page=dashboard">Admin Dashboard</a>
                <a class="button-link secondary-btn" href="index.php?page=register">Register Admin</a>
            </p>
        </article>

        <article class="portal-card">
            <h3>🧭 Manager Portal</h3>
            <p>Search bookings in real time and submit or manage travel operations updates.</p>
            <p><a class="button-link" href="index.php?page=manager">Manager Workspace</a></p>
        </article>

        <article class="portal-card">
            <h3>🧳 Customer Portal</h3>
            <p>Explore active bus, train, and air routes and log in to track ticket bookings.</p>
            <p><a class="button-link" href="index.php?page=login">Customer Login</a></p>
        </article>

        <article class="portal-card">
            <h3>🎫 Seller Portal</h3>
            <p>Access ticket inventory, pricing, and booking status management.</p>
            <p><a class="button-link" href="index.php?page=login">Seller Login</a></p>
        </article>
    </div>

    <h3>Live Platform Overview (From MySQL)</h3>
    <div class="stats-grid">
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['users'] ?></span>
            <span class="stat-label">Registered Users</span>
        </div>
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['bookings'] ?></span>
            <span class="stat-label">Ticket Bookings</span>
        </div>
        <div class="stat-box">
            <span class="stat-number"><?= (int) $stats['services'] ?></span>
            <span class="stat-label">Travel Services</span>
        </div>
    </div>

    <h3>Available Travel Services</h3>
    <div class="table-container">
        <table>
            <tr>
                <th>Code</th>
                <th>Service Name</th>
                <th>Type</th>
                <th>Route</th>
                <th>Fare (BDT)</th>
                <th>Seats</th>
            </tr>
            <?php foreach ($services as $srv): ?>
                <tr>
                    <td><?= h($srv['service_code']) ?></td>
                    <td><?= h($srv['service_name']) ?></td>
                    <td><?= h(ucfirst($srv['travel_type'])) ?></td>
                    <td><?= h($srv['route']) ?></td>
                    <td><?= number_format((float) $srv['price'], 2) ?></td>
                    <td><?= (int) $srv['seats_available'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
