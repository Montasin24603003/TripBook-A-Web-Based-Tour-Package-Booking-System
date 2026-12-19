<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Live Booking &amp; User Summary</h2>
    <div class="table-container">
        <table>
            <tr>
                <th>Report Category</th>
                <th>Total</th>
            </tr>
            <tr><td>Total Bookings</td><td id="repTotalBookings"><?= (int) $summary['total'] ?></td></tr>
            <tr><td>Confirmed Bookings</td><td id="repConfirmedBookings"><?= (int) $summary['confirmed'] ?></td></tr>
            <tr><td>Pending Bookings</td><td id="repPendingBookings"><?= (int) $summary['pending'] ?></td></tr>
            <tr><td>Cancelled Bookings</td><td id="repCancelledBookings"><?= (int) $summary['cancelled'] ?></td></tr>
            <tr><td>Confirmed Revenue (BDT)</td><td id="repRevenue">৳<?= number_format((float) $summary['revenue'], 2) ?></td></tr>
            <tr><td>Active Users</td><td><?= (int) $userSummary['active'] ?></td></tr>
            <tr><td>Pending Users</td><td><?= (int) $userSummary['pending'] ?></td></tr>
        </table>
    </div>

    <h2>Generate Report (PHP + AJAX JSON)</h2>
    <form id="reportFilterForm" action="index.php" method="get" novalidate>
        <input type="hidden" name="page" value="reports">

        <label for="reporttype">Report Type:</label>
        <select id="reporttype" name="reporttype">
            <option value="booking" <?= $reportType === 'booking' ? 'selected' : '' ?>>Booking Report</option>
            <option value="user" <?= $reportType === 'user' ? 'selected' : '' ?>>User Report</option>
            <option value="travel" <?= $reportType === 'travel' ? 'selected' : '' ?>>Travel Service Report</option>
        </select>

        <label for="startdate">Start Date (for Bookings):</label>
        <input type="date" id="startdate" name="startdate" value="<?= h($startDate) ?>">

        <label for="enddate">End Date (for Bookings):</label>
        <input type="date" id="enddate" name="enddate" value="<?= h($endDate) ?>">

        <input type="submit" value="Generate Report">
        <button type="button" id="ajaxReportBtn">Load via AJAX (JSON)</button>
        <input type="reset" value="Clear">
    </form>

    <div id="reportAjaxContainer">
        <h3>Report Results (<?= h(ucfirst($reportType)) ?>)</h3>
        <div class="table-container">
            <table>
                <?php if ($reportType === 'user'): ?>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>
                    <?php foreach ($reportRows as $row): ?>
                        <tr>
                            <td><?= (int) $row['id'] ?></td>
                            <td><?= h($row['full_name']) ?></td>
                            <td><?= h($row['email']) ?></td>
                            <td><?= h(ucfirst($row['role'])) ?></td>
                            <td><?= h(ucfirst($row['status'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php elseif ($reportType === 'travel'): ?>
                    <tr><th>Code</th><th>Service</th><th>Type</th><th>Route</th><th>Price</th><th>Seats</th></tr>
                    <?php foreach ($reportRows as $row): ?>
                        <tr>
                            <td><?= h($row['service_code']) ?></td>
                            <td><?= h($row['service_name']) ?></td>
                            <td><?= h(ucfirst($row['travel_type'])) ?></td>
                            <td><?= h($row['route']) ?></td>
                            <td><?= number_format((float) $row['price'], 2) ?></td>
                            <td><?= (int) $row['seats_available'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><th>Code</th><th>Customer</th><th>Type</th><th>Route</th><th>Date</th><th>Fare</th><th>Status</th></tr>
                    <?php if (empty($reportRows)): ?>
                        <tr><td colspan="7">No bookings in selected date range.</td></tr>
                    <?php else: ?>
                        <?php foreach ($reportRows as $row): ?>
                            <tr>
                                <td><?= h($row['booking_code']) ?></td>
                                <td><?= h($row['customer_name']) ?></td>
                                <td><?= h(ucfirst($row['travel_type'])) ?></td>
                                <td><?= h($row['route_destination']) ?></td>
                                <td><?= h($row['travel_date']) ?></td>
                                <td><?= number_format((float) $row['fare'], 2) ?></td>
                                <td><?= h(ucfirst($row['status'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
