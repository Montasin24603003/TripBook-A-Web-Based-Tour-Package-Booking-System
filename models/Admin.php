<?php
require_once __DIR__ . '/../config/database.php';

class Admin
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // DB Operation: Read admin by email
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // DB Operation: Check duplicate email/username/admin_code
    public function exists(string $email, string $username, string $adminCode): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM admins WHERE email = ? OR username = ? OR admin_code = ? LIMIT 1"
        );
        $stmt->execute([$email, $username, $adminCode]);
        return (bool) $stmt->fetch();
    }

    // DB Operation: Create (Register) a new Admin
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO admins (full_name, email, phone, username, password_hash, admin_code, department, joining_date)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['admin_code'],
            $data['department'],
            $data['joining_date'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    // DB Operation: Verify credentials
    public function verifyCredentials(string $email, string $password): ?array
    {
        $admin = $this->findByEmail($email);
        if ($admin && password_verify($password, $admin['password_hash'])) {
            return $admin;
        }
        return null;
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    }
}
