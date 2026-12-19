<?php
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private User $userModel;
    private array $roles = ['customer', 'manager', 'seller', 'admin'];
    private array $statuses = ['active', 'pending', 'suspended'];

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(): void
    {
        requireAdmin();

        $errors = [];
        $editUser = null;
        $search = trim($_GET['search'] ?? '');
        $filterRole = trim($_GET['role_filter'] ?? '');

        if (isset($_GET['edit_id'])) {
            $editUser = $this->userModel->find((int) $_GET['edit_id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'create' || $action === 'update') {
                $id = (int) ($_POST['id'] ?? 0);
                $fullName = trim($_POST['full_name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                $role = $_POST['role'] ?? '';
                $status = $_POST['status'] ?? '';

                if ($fullName === '' || !preg_match('/^[\p{L} ]+$/u', $fullName)) {
                    $errors[] = 'Full Name must contain letters and spaces only.';
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid email address.';
                }
                if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
                    $errors[] = 'Phone must be a valid 11-digit Bangladesh mobile number.';
                }
                if (!in_array($role, $this->roles, true)) {
                    $errors[] = 'Select a valid role.';
                }
                if (!in_array($status, $this->statuses, true)) {
                    $errors[] = 'Select a valid status.';
                }

                if (empty($errors) && $this->userModel->emailExists($email, $action === 'update' ? $id : null)) {
                    $errors[] = 'That email address is already registered.';
                }

                if (empty($errors)) {
                    $payload = [
                        'full_name' => $fullName,
                        'email'     => $email,
                        'phone'     => $phone,
                        'role'      => $role,
                        'status'    => $status,
                    ];
                    if ($action === 'create') {
                        $this->userModel->create($payload);
                        setFlash('success', 'User created successfully.');
                    } else {
                        $this->userModel->update($id, $payload);
                        setFlash('success', 'User updated successfully.');
                    }
                    header('Location: index.php?page=users');
                    exit;
                }
            } elseif ($action === 'update_status') {
                $id = (int) ($_POST['userid'] ?? 0);
                $status = $_POST['status'] ?? '';
                if ($id <= 0 || !in_array($status, $this->statuses, true)) {
                    $errors[] = 'Enter a valid User ID and status.';
                } elseif (!$this->userModel->updateStatus($id, $status)) {
                    $errors[] = 'User ID not found or status unchanged.';
                } else {
                    setFlash('success', "User #{$id} status updated to {$status}.");
                    header('Location: index.php?page=users');
                    exit;
                }
            } elseif ($action === 'delete') {
                $id = (int) ($_POST['id'] ?? 0);
                if ($id > 0 && $this->userModel->delete($id)) {
                    setFlash('success', "User #{$id} deleted.");
                } else {
                    setFlash('error', 'Could not delete user.');
                }
                header('Location: index.php?page=users');
                exit;
            }
        }

        $users = $this->userModel->all($search, $filterRole);
        $roles = $this->roles;
        $statuses = $this->statuses;

        $pageTitle = 'TripBook - User Management';
        $headerSubtitle = 'User Management (CRUD + AJAX Search)';
        $activePage = 'users';

        require __DIR__ . '/../views/admin/users.php';
    }
}
