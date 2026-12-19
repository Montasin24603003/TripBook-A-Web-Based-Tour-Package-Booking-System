# TripBook — Web-Based Tour & Travel Ticket Booking System

Final Lab Project built with **PHP (MVC Architecture)**, **MySQL (PDO Prepared Statements)**, **Sessions & Cookies**, **AJAX & JSON**, **HTML**, **CSS**, and **JavaScript**.

## Setup (XAMPP)
1. Place this folder in `C:\xampp\htdocs\TripBook\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin/` and import `database/tripbook_db.sql` (creates `tripbook_db` with sample data).
4. Open `http://localhost/TripBook/` in your browser.

## Demo Admin Credentials
- **Email:** `admin@tripbook.com`
- **Password:** `Admin123`
- **Role:** `Admin`

## Project Structure (MVC)
- `index.php` — Front controller / router
- `config/database.php` — PDO MySQL connection
- `models/` — `Admin.php`, `User.php`, `Booking.php`, `TravelService.php`, `ManagerUpdate.php`
- `controllers/` — `HomeController.php`, `AuthController.php`, `DashboardController.php`, `UserController.php`, `BookingController.php`, `ServiceController.php`, `ReportController.php`, `ManagerController.php`
- `views/` — Home, Auth (Login/Register), and Admin views
- `api/` — JSON endpoints (`users.php`, `bookings.php`, `reports.php`) for AJAX operations
- `js/` — Client-side live validation (`validation.js`) and `XMLHttpRequest` + JSON handlers (`ajax.js`)
- `css/style.css` — Responsive TripBook theme
- `database/tripbook_db.sql` — MySQL schema and seed data
