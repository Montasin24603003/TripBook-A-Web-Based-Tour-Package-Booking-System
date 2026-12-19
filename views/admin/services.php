<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Travel Services Management (CRUD)</h2>

    <form action="index.php" method="get" class="inline-toolbar" novalidate>
        <input type="hidden" name="page" value="services">
        <div class="toolbar-field">
            <label for="serviceSearch">Search Services:</label>
            <input type="search" id="serviceSearch" name="search" placeholder="Code, service name, or route..."
                   value="<?= h($search) ?>">
        </div>
        <div class="toolbar-actions">
            <input type="submit" value="Search">
            <a class="button-link secondary-btn" href="index.php?page=services">Reset</a>
        </div>
    </form>

    <div class="table-container">
        <table>
            <tr>
                <th>Code</th>
                <th>Service Name</th>
                <th>Type</th>
                <th>Route</th>
                <th>Price (BDT)</th>
                <th>Seats</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php if (empty($services)): ?>
                <tr><td colspan="8">No travel services found.</td></tr>
            <?php else: ?>
                <?php foreach ($services as $srv): ?>
                    <tr>
                        <td><strong><?= h($srv['service_code']) ?></strong></td>
                        <td><?= h($srv['service_name']) ?></td>
                        <td><?= h(ucfirst($srv['travel_type'])) ?></td>
                        <td><?= h($srv['route']) ?></td>
                        <td><?= number_format((float) $srv['price'], 2) ?></td>
                        <td><?= (int) $srv['seats_available'] ?></td>
                        <td><span class="badge badge-<?= h($srv['status']) ?>"><?= h(ucfirst($srv['status'])) ?></span></td>
                        <td class="action-cell">
                            <a class="btn-sm btn-edit" href="index.php?page=services&edit_id=<?= (int) $srv['id'] ?>">Edit</a>
                            <form action="index.php?page=services" method="post" class="inline-delete-form" onsubmit="return confirm('Delete this service?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $srv['id'] ?>">
                                <button type="submit" class="btn-sm btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="error-message" role="alert">
            <?php foreach ($errors as $err): ?>
                <div>• <?= h($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2><?= $editService ? 'Edit Service ' . h($editService['service_code']) : 'Add New Travel Service' ?></h2>
    <form action="index.php?page=services" method="post" novalidate>
        <input type="hidden" name="action" value="<?= $editService ? 'update' : 'create' ?>">
        <?php if ($editService): ?>
            <input type="hidden" name="id" value="<?= (int) $editService['id'] ?>">
        <?php endif; ?>

        <label for="service_code">Service Code:</label>
        <input type="text" id="service_code" name="service_code" placeholder="Example: SRV-105"
               value="<?= h($editService['service_code'] ?? ($_POST['service_code'] ?? '')) ?>">

        <label for="service_name">Service Name:</label>
        <input type="text" id="service_name" name="service_name" placeholder="Example: Shyamoli Paribahan"
               value="<?= h($editService['service_name'] ?? ($_POST['service_name'] ?? '')) ?>">

        <label for="s_travel_type">Travel Type:</label>
        <select id="s_travel_type" name="travel_type">
            <?php $curType = $editService['travel_type'] ?? ($_POST['travel_type'] ?? 'bus'); ?>
            <?php foreach ($travelTypes as $t): ?>
                <option value="<?= h($t) ?>" <?= $curType === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="s_route">Route:</label>
        <input type="text" id="s_route" name="route" placeholder="Example: Dhaka to Barishal"
               value="<?= h($editService['route'] ?? ($_POST['route'] ?? '')) ?>">

        <label for="s_price">Fare Price (BDT):</label>
        <input type="number" id="s_price" name="price" step="0.01" placeholder="Example: 950"
               value="<?= h((string) ($editService['price'] ?? ($_POST['price'] ?? ''))) ?>">

        <label for="s_seats">Available Seats:</label>
        <input type="number" id="s_seats" name="seats_available" placeholder="Example: 40"
               value="<?= h((string) ($editService['seats_available'] ?? ($_POST['seats_available'] ?? '40'))) ?>">

        <label for="s_status">Status:</label>
        <select id="s_status" name="status">
            <?php $curStatus = $editService['status'] ?? ($_POST['status'] ?? 'active'); ?>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= $curStatus === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="<?= $editService ? 'Save Service' : 'Add Service' ?>">
        <?php if ($editService): ?>
            <a class="button-link secondary-btn" href="index.php?page=services">Cancel</a>
        <?php else: ?>
            <input type="reset" value="Clear">
        <?php endif; ?>
    </form>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
