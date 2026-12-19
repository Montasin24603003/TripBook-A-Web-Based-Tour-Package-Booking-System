<?php
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/TravelService.php';

class ReportController
{
    public function index(): void
    {
        requireAdmin();

        $bookingModel = new Booking();
        $userModel = new User();
        $serviceModel = new TravelService();

        $summary = $bookingModel->getSummary();
        $userSummary = $userModel->summaryByStatus();

        $reportType = $_GET['reporttype'] ?? 'booking';
        $startDate = trim($_GET['startdate'] ?? '');
        $endDate = trim($_GET['enddate'] ?? '');

        $reportRows = [];
        if ($reportType === 'user') {
            $reportRows = $userModel->all();
        } elseif ($reportType === 'travel') {
            $reportRows = $serviceModel->all();
        } else {
            $reportRows = $bookingModel->filterByDateRange($startDate, $endDate);
        }

        $pageTitle = 'TripBook - System Reports';
        $headerSubtitle = 'System Reports & Live Analytics';
        $activePage = 'reports';

        require __DIR__ . '/../views/admin/reports.php';
    }
}
