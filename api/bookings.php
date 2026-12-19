<?php
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../models/Booking.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized. Please log in.']);
    exit;
}

$bookingModel = new Booking();
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $search = trim($_GET['search'] ?? '');
        $travelType = trim($_GET['travel_type'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $rows = $bookingModel->all($search, $travelType, $status);
        echo json_encode(['ok' => true, 'data' => $rows]);
        exit;
    }

    if ($method === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0 || !$bookingModel->delete($id)) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'Booking not found.']);
                exit;
            }
            echo json_encode(['ok' => true, 'message' => 'Booking deleted via AJAX.']);
            exit;
        }

        if ($action === 'update_status') {
            $code = strtoupper(trim($_POST['booking_code'] ?? ''));
            $status = $_POST['status'] ?? '';
            if (!preg_match('/^TB[0-9]{4,6}$/', $code) || !in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'error' => 'Invalid booking code or status.']);
                exit;
            }
            $bookingModel->updateStatusByCode($code, $status);
            echo json_encode(['ok' => true, 'message' => "Booking {$code} updated to {$status}."]);
            exit;
        }

        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Unsupported action.']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
