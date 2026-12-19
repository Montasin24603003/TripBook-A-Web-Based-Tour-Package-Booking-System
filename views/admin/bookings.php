<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Search &amp; Filter Bookings (Live AJAX + JSON)</h2>

    <form id="bookingSearchForm" action="index.php" method="get" class="inline-toolbar" novalidate>
        <input type="hidden" name="page" value="bookings">
        <div class="toolbar-field">
            <label for="bookingSearchInput">Search Code, Customer, or Route:</label>
            <input type="search" id="bookingSearchInput" name="search" placeholder="e.g., TB1001 or Dhaka..."
                   value="<?= h($search) ?>">
        </div>
        <div class="toolbar-field">
            <label for="bookingTypeFilter">Travel Type:</label>
            <select id="bookingTypeFilter" name="travel_type">
                <option value="">All Types</option>
                <?php foreach ($travelTypes as $t): ?>
                    <option value="<?= h($t) ?>" <?= $filterType === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="toolbar-field">
            <label for="bookingStatusFilter">Status:</label>
            <select id="bookingStatusFilter" name="status_filter">
                <option value="">All Statuses</option>
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= h($s) ?>" <?= $filterStatus === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="toolbar-actions">
            <input type="submit" value="Filter">
            <a class="button-link secondary-btn" href="index.php?page=bookings">Reset</a>
        </div>
    </form>

    <div id="bookingAjaxStatus" aria-live="polite"></div>

    <h2>Booking Records</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Route / Destination</th>
                    <th>Travel Date</th>
                    <th>Fare (BDT)</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookingsTableBody">
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="8">No bookings found.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?= h($b['booking_code']) ?></strong></td>
                            <td><?= h($b['customer_name']) ?><br><small><?= h($b['customer_email']) ?></small></td>
                            <td><?= h(ucfirst($b['travel_type'])) ?></td>
                            <td><?= h($b['route_destination']) ?></td>
                            <td><?= h($b['travel_date']) ?></td>
                            <td><?= number_format((float) $b['fare'], 2) ?></td>
                            <td><span class="badge badge-<?= h($b['status']) ?>"><?= h(ucfirst($b['status'])) ?></span></td>
                            <td class="action-cell">
                                <a class="btn-sm btn-edit" href="index.php?page=bookings&edit_id=<?= (int) $b['id'] ?>">Edit</a>
                                <button type="button" class="btn-sm btn-delete ajax-delete-booking" data-id="<?= (int) $b['id'] ?>">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="error-message" role="alert">
            <?php foreach ($errors as $err): ?>
                <div>• <?= h($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2><?= $editBooking ? 'Edit Booking ' . h($editBooking['booking_code']) : 'Add New Booking (Create)' ?></h2>
    <form action="index.php?page=bookings" method="post" novalidate>
        <input type="hidden" name="action" value="<?= $editBooking ? 'update' : 'create' ?>">
        <?php if ($editBooking): ?>
            <input type="hidden" name="id" value="<?= (int) $editBooking['id'] ?>">
        <?php endif; ?>

        <label for="booking_code">Booking Code:</label>
        <input type="text" id="booking_code" name="booking_code" placeholder="Example: TB1006"
               value="<?= h($editBooking['booking_code'] ?? ($_POST['booking_code'] ?? '')) ?>">

        <label for="customer_name">Customer Name:</label>
        <input type="text" id="customer_name" name="customer_name" placeholder="Enter customer full name"
               value="<?= h($editBooking['customer_name'] ?? ($_POST['customer_name'] ?? '')) ?>">

        <label for="customer_email">Customer Email:</label>
        <input type="email" id="customer_email" name="customer_email" placeholder="customer@example.com"
               value="<?= h($editBooking['customer_email'] ?? ($_POST['customer_email'] ?? '')) ?>">

        <label for="travel_type">Travel Type:</label>
        <select id="travel_type" name="travel_type">
            <?php $curType = $editBooking['travel_type'] ?? ($_POST['travel_type'] ?? 'bus'); ?>
            <?php foreach ($travelTypes as $t): ?>
                <option value="<?= h($t) ?>" <?= $curType === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="route_destination">Destination / Route:</label>
        <input type="text" id="route_destination" name="route_destination" placeholder="Example: Dhaka to Sylhet"
               value="<?= h($editBooking['route_destination'] ?? ($_POST['route_destination'] ?? '')) ?>">

        <label for="travel_date">Travel Date:</label>
        <input type="date" id="travel_date" name="travel_date"
               value="<?= h($editBooking['travel_date'] ?? ($_POST['travel_date'] ?? date('Y-m-d'))) ?>">

        <label for="fare">Ticket Fare (BDT):</label>
        <input type="number" id="fare" name="fare" step="0.01" placeholder="Example: 1200"
               value="<?= h((string) ($editBooking['fare'] ?? ($_POST['fare'] ?? ''))) ?>">

        <label for="b_status">Booking Status:</label>
        <select id="b_status" name="status">
            <?php $curStatus = $editBooking['status'] ?? ($_POST['status'] ?? 'pending'); ?>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= $curStatus === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="<?= $editBooking ? 'Save Booking' : 'Create Booking' ?>">
        <?php if ($editBooking): ?>
            <a class="button-link secondary-btn" href="index.php?page=bookings">Cancel Edit</a>
        <?php else: ?>
            <input type="reset" value="Clear">
        <?php endif; ?>
    </form>

    <h2>Quick Update Booking Status</h2>
    <form action="index.php?page=bookings" method="post" novalidate>
        <input type="hidden" name="action" value="update_status">
        <label for="bookingid">Booking Code:</label>
        <input type="text" id="bookingid" name="bookingid" placeholder="Example: TB1001">

        <label for="bookingstatus">New Status:</label>
        <select id="bookingstatus" name="bookingstatus">
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>"><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Update Booking Status">
        <input type="reset" value="Clear">
    </form>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
