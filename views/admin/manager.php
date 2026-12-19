<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Manager Workspace</h2>
    <div class="manager-grid">
        <section class="manager-panel">
            <h3>Find a Booking (Live MySQL Search)</h3>
            <form action="index.php" method="get" novalidate>
                <input type="hidden" name="page" value="manager">

                <label for="searchBookingId">Booking ID</label>
                <input type="search" id="searchBookingId" name="bookingid" placeholder="Example: TB1001"
                       value="<?= h($_GET['bookingid'] ?? '') ?>">

                <label for="searchTravelType">Travel Type</label>
                <select id="searchTravelType" name="traveltype">
                    <option value="">All travel types</option>
                    <?php foreach (['bus', 'train', 'air'] as $type): ?>
                        <option value="<?= h($type) ?>" <?= (($_GET['traveltype'] ?? '') === $type) ? 'selected' : '' ?>>
                            <?= ucfirst($type) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="submit" value="Search Booking">
                <a class="button-link secondary-btn" href="index.php?page=manager">Reset</a>
            </form>

            <?php if ($searchError !== ''): ?>
                <p class="error-message" role="alert"><?= h($searchError) ?></p>
            <?php elseif ($searchResults !== null): ?>
                <div class="table-container">
                    <table>
                        <tr><th>Code</th><th>Customer</th><th>Type</th><th>Route</th><th>Status</th></tr>
                        <?php if (empty($searchResults)): ?>
                            <tr><td colspan="5">No matching bookings found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($searchResults as $b): ?>
                                <tr>
                                    <td><?= h($b['booking_code']) ?></td>
                                    <td><?= h($b['customer_name']) ?></td>
                                    <td><?= h(ucfirst($b['travel_type'])) ?></td>
                                    <td><?= h($b['route_destination']) ?></td>
                                    <td><span class="badge badge-<?= h($b['status']) ?>"><?= h(ucfirst($b['status'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="manager-panel">
            <h3>Submit Operations Update (Saves to MySQL)</h3>
            <?php if ($updateError !== ''): ?>
                <p class="error-message" role="alert"><?= h($updateError) ?></p>
            <?php endif; ?>

            <form action="index.php?page=manager" method="post" novalidate>
                <input type="hidden" name="action" value="create">

                <label for="managerName">Manager Name</label>
                <input type="text" id="managerName" name="managername"
                       value="<?= h($_POST['managername'] ?? ($_SESSION['admin_name'] ?? '')) ?>">

                <label for="managerEmail">Work Email</label>
                <input type="email" id="managerEmail" name="manageremail"
                       value="<?= h($_POST['manageremail'] ?? ($_SESSION['admin_email'] ?? '')) ?>">

                <label for="operation">Operation</label>
                <select id="operation" name="operation">
                    <option value="">Choose an operation</option>
                    <?php foreach ($operations as $item): ?>
                        <option value="<?= h($item) ?>" <?= (($_POST['operation'] ?? '') === $item) ? 'selected' : '' ?>>
                            <?= ucwords(str_replace('-', ' ', $item)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="bookingReference">Booking Reference (optional)</label>
                <input type="text" id="bookingReference" name="bookingreference" placeholder="Example: TB1001"
                       value="<?= h($_POST['bookingreference'] ?? '') ?>">

                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <?php foreach (['normal', 'high', 'urgent'] as $level): ?>
                        <option value="<?= h($level) ?>" <?= (($_POST['priority'] ?? 'normal') === $level) ? 'selected' : '' ?>>
                            <?= ucfirst($level) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="notes">Update Notes</label>
                <textarea id="notes" name="notes" rows="4" placeholder="Enter at least 10 characters..."><?= h($_POST['notes'] ?? '') ?></textarea>

                <input type="submit" value="Save Update">
                <input type="reset" value="Clear Form">
            </form>
        </section>
    </div>

    <h3>Recent Operations Updates (From MySQL)</h3>
    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Manager</th>
                <th>Operation</th>
                <th>Ref</th>
                <th>Priority</th>
                <th>Notes</th>
                <th>Action</th>
            </tr>
            <?php if (empty($updates)): ?>
                <tr><td colspan="7">No operations updates logged yet.</td></tr>
            <?php else: ?>
                <?php foreach ($updates as $up): ?>
                    <tr>
                        <td><?= (int) $up['id'] ?></td>
                        <td><?= h($up['manager_name']) ?><br><small><?= h($up['manager_email']) ?></small></td>
                        <td><?= h(ucwords(str_replace('-', ' ', $up['operation']))) ?></td>
                        <td><?= h($up['booking_reference'] ?? '—') ?></td>
                        <td><span class="badge badge-<?= h($up['priority']) ?>"><?= h(ucfirst($up['priority'])) ?></span></td>
                        <td><?= h($up['notes']) ?></td>
                        <td>
                            <form action="index.php?page=manager" method="post" class="inline-delete-form" onsubmit="return confirm('Delete this update?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $up['id'] ?>">
                                <button type="submit" class="btn-sm btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
