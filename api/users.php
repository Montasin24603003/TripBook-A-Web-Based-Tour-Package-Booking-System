<?php
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../models/User.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized. Please log in.']);
    exit;
}

$userModel = new User();
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $search = trim($_GET['search'] ?? '');
        $role = trim($_GET['role'] ?? '');
        $rows = $userModel->all($search, $role);
        echo json_encode(['ok' => true, 'data' => $rows]);
        exit;
    }

    if ($method === 'POST') {
        $action = $_POST['action'] ?? 'create';

        if ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0 || !$userModel->delete($id)) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'User not found or could not be deleted.']);
                exit;
            }
            echo json_encode(['ok' => true, 'message' => "User #{$id} deleted via AJAX."]);
            exit;
        }

        if ($action === 'update_status') {
            $id = (int) ($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';
            if ($id <= 0 || !in_array($status, ['active', 'pending', 'suspended'], true)) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'Invalid user ID or status.']);
                exit;
            }
            $userModel->updateStatus($id, $status);
            echo json_encode(['ok' => true, 'message' => "User #{$id} status changed to {$status}."]);
            exit;
        }

        // Create user via AJAX
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $role = $_POST['role'] ?? 'customer';
        $status = $_POST['status'] ?? 'active';

        if ($fullName === '' || !preg_match('/^[\p{L} ]+$/u', $fullName)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Full Name must contain letters and spaces only.']);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Enter a valid email address.']);
            exit;
        }
        if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Phone must be a valid 11-digit Bangladesh number.']);
            exit;
        }
        if (!in_array($role, ['admin', 'customer', 'manager', 'seller'], true)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Invalid user role.']);
            exit;
        }
        if (!in_array($status, ['active', 'pending', 'suspended'], true)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Invalid user status.']);
            exit;
        }
        if ($userModel->emailExists($email)) {
            http_response_code(409);
            echo json_encode(['ok' => false, 'error' => 'Email address already exists.']);
            exit;
        }

        $newId = $userModel->create([
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
            'role'      => $role,
            'status'    => $status,
        ]);

        echo json_encode([
            'ok'      => true,
            'message' => 'User added successfully via AJAX!',
            'user'    => $userModel->find($newId),
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
