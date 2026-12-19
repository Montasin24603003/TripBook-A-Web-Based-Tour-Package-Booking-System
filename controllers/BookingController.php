<?php
require_once __DIR__ . '/../models/Booking.php';

class BookingController
{
    private Booking $bookingModel;
    private array $travelTypes = ['bus', 'train', 'air'];
    private array $statuses = ['pending', 'confirmed', 'cancelled'];

    public function __construct()
    {
        $this->bookingModel = new Booking();
    }

    public function index(): void
    {
        requireAdmin();

        $errors = [];
        $editBooking = null;
        $search = trim($_GET['search'] ?? '');
        $filterType = trim($_GET['travel_type'] ?? '');
        $filterStatus = trim($_GET['status_filter'] ?? '');

        if (isset($_GET['edit_id'])) {
            $editBooking = $this->bookingModel->find((int) $_GET['edit_id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'create' || $action === 'update') {
                $id = (int) ($_POST['id'] ?? 0);
                $code = strtoupper(trim($_POST['booking_code'] ?? ''));
                $customerName = trim($_POST['customer_name'] ?? '');
                $customerEmail = trim($_POST['customer_email'] ?? '');
                $travelType = $_POST['travel_type'] ?? '';
                $route = trim($_POST['route_destination'] ?? '');
                $travelDate = $_POST['travel_date'] ?? '';
                $fare = $_POST['fare'] ?? '';
                $status = $_POST['status'] ?? '';

                if (!preg_match('/^TB[0-9]{4,6}$/', $code)) {
                    $errors[] = 'Booking Code must look like TB1001.';
                }
                if ($customerName === '' || !preg_match('/^[\p{L} ]+$/u', $customerName)) {
                    $errors[] = 'Customer Name must contain letters and spaces only.';
                }
                if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid customer email address.';
                }
                if (!in_array($travelType, $this->travelTypes, true)) {
                    $errors[] = 'Select a valid travel type.';
                }
                if (strlen($route) < 5) {
                    $errors[] = 'Destination / Route must be at least 5 characters.';
                }
                $dateOk = preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $travelDate, $parts)
                    && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
                if (!$dateOk) {
                    $errors[] = 'Enter a valid travel date.';
                }
                if (!is_numeric($fare) || (float) $fare <= 0) {
                    $errors[] = 'Fare must be a positive number.';
                }
                if (!in_array($status, $this->statuses, true)) {
                    $errors[] = 'Select a valid booking status.';
                }
                if (empty($errors) && $this->bookingModel->codeExists($code, $action === 'update' ? $id : null)) {
                    $errors[] = 'Booking Code already exists.';
                }

                if (empty($errors)) {
                    $payload = [
                        'booking_code'      => $code,
                        'customer_name'     => $customerName,
                        'customer_email'    => $customerEmail,
                        'travel_type'       => $travelType,
                        'route_destination' => $route,
                        'travel_date'       => $travelDate,
                        'fare'              => (float) $fare,
                        'status'            => $status,
                    ];
                    if ($action === 'create') {
                        $this->bookingModel->create($payload);
                        setFlash('success', "Booking {$code} created successfully.");
                    } else {
                        $this->bookingModel->update($id, $payload);
                        setFlash('success', "Booking {$code} updated successfully.");
                    }
                    header('Location: index.php?page=bookings');
                    exit;
                }
            } elseif ($action === 'update_status') {
                $code = strtoupper(trim($_POST['bookingid'] ?? ''));
                $status = $_POST['bookingstatus'] ?? '';
                if (!preg_match('/^TB[0-9]{4,6}$/', $code) || !in_array($status, $this->statuses, true)) {
                    $errors[] = 'Provide a valid Booking Code (e.g., TB1001) and status.';
                } elseif (!$this->bookingModel->updateStatusByCode($code, $status)) {
                    $errors[] = 'Booking Code not found or status unchanged.';
                } else {
                    setFlash('success', "Booking {$code} status updated to {$status}.");
                    header('Location: index.php?page=bookings');
                    exit;
                }
            } elseif ($action === 'delete') {
                $id = (int) ($_POST['id'] ?? 0);
                if ($id > 0 && $this->bookingModel->delete($id)) {
                    setFlash('success', 'Booking deleted successfully.');
                } else {
                    setFlash('error', 'Could not delete booking.');
                }
                header('Location: index.php?page=bookings');
                exit;
            }
        }

        $bookings = $this->bookingModel->all($search, $filterType, $filterStatus);
        $travelTypes = $this->travelTypes;
        $statuses = $this->statuses;

        $pageTitle = 'TripBook - Booking Management';
        $headerSubtitle = 'Ticket Booking Management (CRUD + AJAX)';
        $activePage = 'bookings';

        require __DIR__ . '/../views/admin/bookings.php';
    }
}
