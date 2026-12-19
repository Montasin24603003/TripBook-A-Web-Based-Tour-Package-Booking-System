<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/TravelService.php';

class HomeController
{
    public function index(): void
    {
        $userModel = new User();
        $bookingModel = new Booking();
        $serviceModel = new TravelService();

        $stats = [
            'users'    => $userModel->countAll(),
            'bookings' => $bookingModel->getSummary()['total'],
            'services' => $serviceModel->countAll(),
        ];
        $services = $serviceModel->all();

        $pageTitle = 'TripBook - Home';
        $headerSubtitle = 'Your Journey Begins Here! · Online Travel Ticket Booking Website';
        $activePage = 'home';

        require __DIR__ . '/../views/home.php';
    }
}
