<?php
require_once __DIR__ . '/../models/TravelService.php';

class ServiceController
{
    private TravelService $serviceModel;
    private array $travelTypes = ['bus', 'train', 'air'];
    private array $statuses = ['active', 'inactive'];

    public function __construct()
    {
        $this->serviceModel = new TravelService();
    }

    public function index(): void
    {
        requireAdmin();

        $errors = [];
        $editService = null;
        $search = trim($_GET['search'] ?? '');

        if (isset($_GET['edit_id'])) {
            $editService = $this->serviceModel->find((int) $_GET['edit_id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'create' || $action === 'update') {
                $id = (int) ($_POST['id'] ?? 0);
                $code = strtoupper(trim($_POST['service_code'] ?? ''));
                $name = trim($_POST['service_name'] ?? '');
                $type = $_POST['travel_type'] ?? '';
                $route = trim($_POST['route'] ?? '');
                $price = $_POST['price'] ?? '';
                $seats = $_POST['seats_available'] ?? '';
                $status = $_POST['status'] ?? '';

                if (!preg_match('/^SRV-[0-9]{3,5}$/', $code)) {
                    $errors[] = 'Service Code must look like SRV-101.';
                }
                if (strlen($name) < 3) {
                    $errors[] = 'Service Name must be at least 3 characters.';
                }
                if (!in_array($type, $this->travelTypes, true)) {
                    $errors[] = 'Select a valid travel type.';
                }
                if (strlen($route) < 5) {
                    $errors[] = 'Route must be at least 5 characters.';
                }
                if (!is_numeric($price) || (float) $price <= 0) {
                    $errors[] = 'Price must be a positive number.';
                }
                if (!ctype_digit((string) $seats) || (int) $seats < 1) {
                    $errors[] = 'Available seats must be a positive whole number.';
                }
                if (!in_array($status, $this->statuses, true)) {
                    $errors[] = 'Select a valid status.';
                }
                if (empty($errors) && $this->serviceModel->codeExists($code, $action === 'update' ? $id : null)) {
                    $errors[] = 'Service Code already exists.';
                }

                if (empty($errors)) {
                    $payload = [
                        'service_code'    => $code,
                        'service_name'    => $name,
                        'travel_type'     => $type,
                        'route'           => $route,
                        'price'           => (float) $price,
                        'seats_available' => (int) $seats,
                        'status'          => $status,
                    ];
                    if ($action === 'create') {
                        $this->serviceModel->create($payload);
                        setFlash('success', "Travel service {$code} added.");
                    } else {
                        $this->serviceModel->update($id, $payload);
                        setFlash('success', "Travel service {$code} updated.");
                    }
                    header('Location: index.php?page=services');
                    exit;
                }
            } elseif ($action === 'delete') {
                $id = (int) ($_POST['id'] ?? 0);
                if ($id > 0 && $this->serviceModel->delete($id)) {
                    setFlash('success', 'Travel service deleted.');
                } else {
                    setFlash('error', 'Could not delete travel service.');
                }
                header('Location: index.php?page=services');
                exit;
            }
        }

        $services = $this->serviceModel->all($search);
        $travelTypes = $this->travelTypes;
        $statuses = $this->statuses;

        $pageTitle = 'TripBook - Travel Services';
        $headerSubtitle = 'Travel Services Management (CRUD)';
        $activePage = 'services';

        require __DIR__ . '/../views/admin/services.php';
    }
}
