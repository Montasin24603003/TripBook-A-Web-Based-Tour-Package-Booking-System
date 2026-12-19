<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/TravelService.php';
require_once __DIR__ . '/../models/Admin.php';

class DashboardController
{
    public function index(): void
    {
        requireAdmin();

        $userModel = new User();
        $bookingModel = new Booking();
        $serviceModel = new TravelService();
        $adminModel = new Admin();

        $bookingSummary = $bookingModel->getSummary();
        $stats = [
            'total_users'      => $userModel->countAll(),
            'total_admins'     => $adminModel->countAll(),
            'total_bookings'   => $bookingSummary['total'],
            'pending_bookings' => $bookingSummary['pending'],
            'confirmed_revenue'=> $bookingSummary['revenue'],
            'total_services'   => $serviceModel->countAll(),
        ];

        $pageTitle = 'TripBook - Admin Dashboard';
        $headerSubtitle = 'Administrator Dashboard';
        $activePage = 'dashboard';

        require __DIR__ . '/../views/admin/dashboard.php';
    }
}
