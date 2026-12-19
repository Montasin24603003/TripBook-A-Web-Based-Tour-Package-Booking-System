<?php
require_once __DIR__ . '/../models/Admin.php';

class AuthController
{
    private Admin $adminModel;
    private array $allowedRoles = ['admin', 'customer', 'manager', 'seller'];
    private array $departments = ['administration', 'operations', 'support'];

    public function __construct()
    {
        $this->adminModel = new Admin();
    }

    public function login(): void
    {
        if (isLoggedIn()) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $error = '';
        $message = '';
        $allowedRoles = $this->allowedRoles;

        // Clear remembered cookie if requested
        if (isset($_GET['clear_cookie'])) {
            clearRememberCookies();
            setFlash('success', 'Remembered email cookie has been cleared.');
            header('Location: index.php?page=login');
            exit;
        }

        $emailValue = getRememberedEmail();
        $roleValue = getRememberedRole();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? '';
            $remember = isset($_POST['remember']);

            $emailValue = $email;
            $roleValue = $role;

            // Server-side PHP Validation
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Enter a valid email address.';
            } elseif (
                strlen($password) < 8
                || !preg_match('/[A-Z]/', $password)
                || !preg_match('/[a-z]/', $password)
                || !preg_match('/[0-9]/', $password)
            ) {
                $error = 'Password must be 8+ characters with uppercase, lowercase, and a number.';
            } elseif (!in_array($role, $allowedRoles, true)) {
                $error = 'Please select a valid user role.';
            } else {
                $admin = $this->adminModel->verifyCredentials($email, $password);
                if ($admin === null) {
                    $error = 'Invalid email or password. (Demo Admin: admin@tripbook.com / Admin123)';
                } else {
                    // Set PHP Session
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = (int) $admin['id'];
                    $_SESSION['admin_name'] = $admin['full_name'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_code'] = $admin['admin_code'];
                    $_SESSION['admin_role'] = $role;
                    $_SESSION['login_time'] = date('Y-m-d H:i:s');

                    // Set or Clear Cookie
                    if ($remember) {
                        setRememberCookies($email, $role);
                    } else {
                        clearRememberCookies();
                    }

                    setFlash('success', 'Welcome back, ' . $admin['full_name'] . '! Session started successfully.');
                    header('Location: index.php?page=dashboard');
                    exit;
                }
            }
        }

        $pageTitle = 'TripBook - Login';
        $headerSubtitle = 'Welcome Back! Please Login';
        $activePage = 'login';

        require __DIR__ . '/../views/auth/login.php';
    }

    public function register(): void
    {
        $errors = [];
        $success = '';
        $departments = $this->departments;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmPassword'] ?? '';
            $adminId = strtoupper(trim($_POST['adminid'] ?? ''));
            $department = $_POST['department'] ?? '';
            $joiningDate = $_POST['joiningdate'] ?? '';

            // Server-side PHP Validation
            if ($name === '' || !preg_match('/^[\p{L} ]+$/u', $name)) {
                $errors[] = 'Full Name is required; use letters and spaces only.';
            }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address (example: name@example.com).';
            }
            if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
                $errors[] = 'Enter a valid 11-digit Bangladesh mobile number (e.g., 01712345678).';
            }
            if (!preg_match('/^[A-Za-z0-9_.-]{4,20}$/', $username)) {
                $errors[] = 'Username must be 4 to 20 characters (letters, numbers, dot, dash, or underscore).';
            }
            if (
                strlen($password) < 8
                || !preg_match('/[A-Z]/', $password)
                || !preg_match('/[a-z]/', $password)
                || !preg_match('/[0-9]/', $password)
            ) {
                $errors[] = 'Password must be 8+ characters with uppercase, lowercase, and a number.';
            }
            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match.';
            }
            if (!preg_match('/^ADM-[0-9]{4,6}$/i', $adminId)) {
                $errors[] = 'Admin ID must look like ADM-1001.';
            }
            if (!in_array($department, $departments, true)) {
                $errors[] = 'Please select a valid department.';
            }
            $dateIsReal = preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $joiningDate, $parts)
                && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
            if (!$dateIsReal || $joiningDate > date('Y-m-d')) {
                $errors[] = 'Enter a real joining date that is not in the future.';
            }

            if (empty($errors) && $this->adminModel->exists($email, $username, $adminId)) {
                $errors[] = 'An admin with that email, username, or Admin ID already exists.';
            }

            if (empty($errors)) {
                $this->adminModel->create([
                    'full_name'    => $name,
                    'email'        => $email,
                    'phone'        => $phone,
                    'username'     => $username,
                    'password'     => $password,
                    'admin_code'   => $adminId,
                    'department'   => $department,
                    'joining_date' => $joiningDate,
                ]);
                setFlash('success', 'Admin account registered in MySQL! You can now log in.');
                header('Location: index.php?page=login');
                exit;
            }
        }

        $pageTitle = 'TripBook - Admin Registration';
        $headerSubtitle = 'Administrator Registration Portal';
        $activePage = 'register';

        require __DIR__ . '/../views/auth/register.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        session_start();
        setFlash('success', 'You have been logged out securely.');
        header('Location: index.php?page=login');
        exit;
    }
}
