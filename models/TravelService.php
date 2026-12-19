<?php
require_once __DIR__ . '/../config/database.php';

class TravelService
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // DB Operation: Read all services
    public function all(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM travel_services
                 WHERE service_code LIKE ? OR service_name LIKE ? OR route LIKE ?
                 ORDER BY id DESC"
            );
            $term = "%{$search}%";
            $stmt->execute([$term, $term, $term]);
            return $stmt->fetchAll();
        }
        return $this->pdo->query("SELECT * FROM travel_services ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM travel_services WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function codeExists(string $code, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare("SELECT id FROM travel_services WHERE service_code = ? AND id != ? LIMIT 1");
            $stmt->execute([$code, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM travel_services WHERE service_code = ? LIMIT 1");
            $stmt->execute([$code]);
        }
        return (bool) $stmt->fetch();
    }

    // DB Operation: Create service
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO travel_services (service_code, service_name, travel_type, route, price, seats_available, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['service_code'],
            $data['service_name'],
            $data['travel_type'],
            $data['route'],
            $data['price'],
            $data['seats_available'],
            $data['status'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    // DB Operation: Update service
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE travel_services
             SET service_code = ?, service_name = ?, travel_type = ?, route = ?, price = ?, seats_available = ?, status = ?
             WHERE id = ?"
        );
        return $stmt->execute([
            $data['service_code'],
            $data['service_name'],
            $data['travel_type'],
            $data['route'],
            $data['price'],
            $data['seats_available'],
            $data['status'],
            $id,
        ]);
    }

    // DB Operation: Delete service
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM travel_services WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM travel_services")->fetchColumn();
    }
}
