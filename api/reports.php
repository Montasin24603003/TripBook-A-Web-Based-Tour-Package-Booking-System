<?php
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/TravelService.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized. Please log in.']);
    exit;
}

try {
    $bookingModel = new Booking();
    $userModel = new User();
    $serviceModel = new TravelService();

    $type = $_GET['reporttype'] ?? 'booking';
    $start = trim($_GET['startdate'] ?? '');
    $end = trim($_GET['enddate'] ?? '');

    if ($type === 'user') {
        $rows = $userModel->all();
    } elseif ($type === 'travel') {
        $rows = $serviceModel->all();
    } else {
        $rows = $bookingModel->filterByDateRange($start, $end);
    }

    echo json_encode([
        'ok'          => true,
        'reporttype'  => $type,
        'summary'     => $bookingModel->getSummary(),
        'userSummary' => $userModel->summaryByStatus(),
        'rows'        => $rows,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
