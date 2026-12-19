<?php
/**
 * TripBook MVC Front Controller (Entry Point)
 * Routes every request (?page=...) to the matching Controller & Method.
 */
require_once __DIR__ . '/includes/auth_guard.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        (new HomeController())->index();
        break;

    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'register':
        require_once __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->register();
        break;

    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'dashboard':
        require_once __DIR__ . '/controllers/DashboardController.php';
        (new DashboardController())->index();
        break;

    case 'users':
        require_once __DIR__ . '/controllers/UserController.php';
        (new UserController())->index();
        break;

    case 'bookings':
        require_once __DIR__ . '/controllers/BookingController.php';
        (new BookingController())->index();
        break;

    case 'services':
        require_once __DIR__ . '/controllers/ServiceController.php';
        (new ServiceController())->index();
        break;

    case 'reports':
        require_once __DIR__ . '/controllers/ReportController.php';
        (new ReportController())->index();
        break;

    case 'manager':
        require_once __DIR__ . '/controllers/ManagerController.php';
        (new ManagerController())->index();
        break;

    default:
        http_response_code(404);
        echo '404 - Page not found. <a href="index.php?page=home">Return to TripBook Home</a>';
        break;
}
