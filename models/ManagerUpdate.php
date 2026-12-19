<?php
require_once __DIR__ . '/../config/database.php';

class ManagerUpdate
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // DB Operation: Read all manager updates
    public function all(): array
    {
        return $this->pdo->query("SELECT * FROM manager_updates ORDER BY id DESC")->fetchAll();
    }

    // DB Operation: Create manager update
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO manager_updates (manager_name, manager_email, operation, booking_reference, priority, notes)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['manager_name'],
            $data['manager_email'],
            $data['operation'],
            $data['booking_reference'] !== '' ? $data['booking_reference'] : null,
            $data['priority'],
            $data['notes'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    // DB Operation: Delete manager update
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM manager_updates WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}
