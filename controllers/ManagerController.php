<?php
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/ManagerUpdate.php';

class ManagerController
{
    private Booking $bookingModel;
    private ManagerUpdate $updateModel;
    private array $operations = ['booking-review', 'service-update', 'customer-support', 'incident-report'];

    public function __construct()
    {
        $this->bookingModel = new Booking();
        $this->updateModel = new ManagerUpdate();
    }

    public function index(): void
    {
        requireAdmin();

        $searchError = '';
        $searchResults = null;
        $updateError = '';
        $operations = $this->operations;

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['bookingid'])) {
            $bookingId = strtoupper(trim($_GET['bookingid']));
            $travelType = $_GET['traveltype'] ?? '';

            if ($bookingId !== '' && !preg_match('/^TB[0-9]{1,6}$/', $bookingId)) {
                $searchError = 'Booking ID must start with TB followed by digits (e.g., TB1001).';
            } elseif (!in_array($travelType, ['', 'bus', 'train', 'air'], true)) {
                $searchError = 'Please choose a valid travel type.';
            } else {
                $searchResults = $this->bookingModel->all($bookingId, $travelType);
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'create';

            if ($action === 'delete') {
                $id = (int) ($_POST['id'] ?? 0);
                if ($id > 0 && $this->updateModel->delete($id)) {
                    setFlash('success', 'Operations update removed.');
                }
                header('Location: index.php?page=manager');
                exit;
            }

            $name = trim($_POST['managername'] ?? '');
            $email = trim($_POST['manageremail'] ?? '');
            $operation = $_POST['operation'] ?? '';
            $reference = strtoupper(trim($_POST['bookingreference'] ?? ''));
            $priority = $_POST['priority'] ?? '';
            $notes = trim($_POST['notes'] ?? '');

            if ($name === '' || !preg_match('/^[\p{L} ]+$/u', $name)) {
                $updateError = 'Enter a manager name using letters and spaces only.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $updateError = 'Enter a valid work email address.';
            } elseif (!in_array($operation, $operations, true)) {
                $updateError = 'Please select a valid operation.';
            } elseif ($reference !== '' && !preg_match('/^TB[0-9]{4,6}$/', $reference)) {
                $updateError = 'Booking reference must look like TB1001.';
            } elseif (!in_array($priority, ['normal', 'high', 'urgent'], true)) {
                $updateError = 'Please select a valid priority.';
            } elseif (strlen($notes) < 10) {
                $updateError = 'Update notes must contain at least 10 characters.';
            } else {
                $this->updateModel->create([
                    'manager_name'      => $name,
                    'manager_email'     => $email,
                    'operation'         => $operation,
                    'booking_reference' => $reference,
                    'priority'          => $priority,
                    'notes'             => $notes,
                ]);
                setFlash('success', 'Operations update saved to MySQL database!');
                header('Location: index.php?page=manager');
                exit;
            }
        }

        $updates = $this->updateModel->all();

        $pageTitle = 'TripBook - Manager Workspace';
        $headerSubtitle = 'Manager Portal | Travel Operations';
        $activePage = 'manager';

        require __DIR__ . '/../views/admin/manager.php';
    }
}
