<?php
require_once __DIR__ . '/../config/database.php';

class User
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // DB Operation: Read (Display / Search) all users
    public function all(string $search = '', string $role = ''): array
    {
        $sql = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $term = "%{$search}%";
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if ($role !== '' && in_array($role, ['admin', 'customer', 'manager', 'seller'], true)) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // DB Operation: Read single user by ID
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
        }
        return (bool) $stmt->fetch();
    }

    // DB Operation: Create (Insert) user
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (full_name, email, phone, role, status) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $data['role'],
            $data['status'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    // DB Operation: Update (Edit) full user record
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, status = ? WHERE id = ?"
        );
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $data['role'],
            $data['status'],
            $id,
        ]);
    }

    // DB Operation: Update user status only
    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        return $stmt->rowCount() > 0;
    }

    // DB Operation: Delete user
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    // DB Operation: Count & summary
    public function countAll(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function summaryByStatus(): array
    {
        $stmt = $this->pdo->query("SELECT status, COUNT(*) AS total FROM users GROUP BY status");
        $counts = ['active' => 0, 'pending' => 0, 'suspended' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }
        return $counts;
    }
}
