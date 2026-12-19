<?php require __DIR__ . '/../../includes/header.php'; ?>

<section class="card">
    <h2>Search &amp; Filter Users (Live AJAX + JSON)</h2>

    <form id="userSearchForm" action="index.php" method="get" class="inline-toolbar" novalidate>
        <input type="hidden" name="page" value="users">
        <div class="toolbar-field">
            <label for="userSearchInput">Search Name, Email, or Phone:</label>
            <input type="search" id="userSearchInput" name="search" placeholder="Type to search live via AJAX..."
                   value="<?= h($search) ?>">
        </div>
        <div class="toolbar-field">
            <label for="userRoleFilter">Filter Role:</label>
            <select id="userRoleFilter" name="role_filter">
                <option value="">All Roles</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= h($r) ?>" <?= $filterRole === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="toolbar-actions">
            <input type="submit" value="Search">
            <a class="button-link secondary-btn" href="index.php?page=users">Reset</a>
        </div>
    </form>

    <div id="userAjaxStatus" aria-live="polite"></div>

    <h2>Registered Users</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <?php if (empty($users)): ?>
                    <tr><td colspan="7">No users found.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= (int) $u['id'] ?></td>
                            <td><?= h($u['full_name']) ?></td>
                            <td><?= h($u['email']) ?></td>
                            <td><?= h($u['phone']) ?></td>
                            <td><?= h(ucfirst($u['role'])) ?></td>
                            <td><span class="badge badge-<?= h($u['status']) ?>"><?= h(ucfirst($u['status'])) ?></span></td>
                            <td class="action-cell">
                                <a class="btn-sm btn-edit" href="index.php?page=users&edit_id=<?= (int) $u['id'] ?>">Edit</a>
                                <button type="button" class="btn-sm btn-delete ajax-delete-user" data-id="<?= (int) $u['id'] ?>">Delete</button>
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

    <h2><?= $editUser ? 'Edit User #' . (int) $editUser['id'] : 'Add New User (Create)' ?></h2>
    <form id="<?= $editUser ? 'editUserForm' : 'createUserForm' ?>" action="index.php?page=users" method="post" novalidate>
        <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
        <?php if ($editUser): ?>
            <input type="hidden" name="id" value="<?= (int) $editUser['id'] ?>">
        <?php endif; ?>

        <label for="u_full_name">Full Name:</label>
        <input type="text" id="u_full_name" name="full_name" placeholder="Example: Farhana Yasmin"
               value="<?= h($editUser['full_name'] ?? ($_POST['full_name'] ?? '')) ?>">

        <label for="u_email">Email Address:</label>
        <input type="email" id="u_email" name="email" placeholder="Example: farhana@example.com"
               value="<?= h($editUser['email'] ?? ($_POST['email'] ?? '')) ?>">

        <label for="u_phone">Phone Number:</label>
        <input type="tel" id="u_phone" name="phone" placeholder="Example: 01712345678"
               value="<?= h($editUser['phone'] ?? ($_POST['phone'] ?? '')) ?>">

        <label for="u_role">Role:</label>
        <select id="u_role" name="role">
            <?php $curRole = $editUser['role'] ?? ($_POST['role'] ?? 'customer'); ?>
            <?php foreach ($roles as $r): ?>
                <option value="<?= h($r) ?>" <?= $curRole === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="u_status">Account Status:</label>
        <select id="u_status" name="status">
            <?php $curStatus = $editUser['status'] ?? ($_POST['status'] ?? 'active'); ?>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= $curStatus === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="<?= $editUser ? 'Save Changes' : 'Add User' ?>">
        <?php if (!$editUser): ?>
            <button type="button" id="ajaxAddUserBtn">Add via AJAX (No Reload)</button>
        <?php else: ?>
            <a class="button-link secondary-btn" href="index.php?page=users">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <h2>Quick Update User Status</h2>
    <form action="index.php?page=users" method="post" novalidate>
        <input type="hidden" name="action" value="update_status">
        <label for="userid">User ID:</label>
        <input type="number" id="userid" name="userid" placeholder="Enter User ID (e.g. 101)">

        <label for="quick_status">Account Status:</label>
        <select id="quick_status" name="status">
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>"><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Update Status">
        <input type="reset" value="Clear">
    </form>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
