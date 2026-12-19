<?php
require_once __DIR__ . '/../config/database.php';

class Booking
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // DB Operation: Read (Display / Search) bookings
    public function all(string $search = '', string $travelType = '', string $status = ''): array
    {
        $sql = "SELECT * FROM bookings WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (booking_code LIKE ? OR customer_name LIKE ? OR route_destination LIKE ?)";
            $term = "%{$search}%";
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if ($travelType !== '' && in_array($travelType, ['bus', 'train', 'air'], true)) {
            $sql .= " AND travel_type = ?";
            $params[] = $travelType;
        }

        if ($status !== '' && in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function codeExists(string $code, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare("SELECT id FROM bookings WHERE booking_code = ? AND id != ? LIMIT 1");
            $stmt->execute([$code, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM bookings WHERE booking_code = ? LIMIT 1");
            $stmt->execute([$code]);
        }
        return (bool) $stmt->fetch();
    }

    // DB Operation: Create (Insert) booking
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO bookings (booking_code, customer_name, customer_email, travel_type, route_destination, travel_date, fare, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['booking_code'],
            $data['customer_name'],
            $data['customer_email'],
            $data['travel_type'],
            $data['route_destination'],
            $data['travel_date'],
            $data['fare'],
            $data['status'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    // DB Operation: Update (Edit) booking
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE bookings
             SET booking_code = ?, customer_name = ?, customer_email = ?, travel_type = ?,
                 route_destination = ?, travel_date = ?, fare = ?, status = ?
             WHERE id = ?"
        );
        return $stmt->execute([
            $data['booking_code'],
            $data['customer_name'],
            $data['customer_email'],
            $data['travel_type'],
            $data['route_destination'],
            $data['travel_date'],
            $data['fare'],
            $data['status'],
            $id,
        ]);
    }

    // DB Operation: Update booking status by booking_code
    public function updateStatusByCode(string $code, string $status): bool
    {
        $stmt = $this->pdo->prepare("UPDATE bookings SET status = ? WHERE booking_code = ?");
        $stmt->execute([$status, $code]);
        return $stmt->rowCount() > 0;
    }

    // DB Operation: Delete booking
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    // DB Operation: Summary statistics
    public function getSummary(): array
    {
        $stmt = $this->pdo->query(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled,
                COALESCE(SUM(CASE WHEN status = 'confirmed' THEN fare ELSE 0 END), 0) AS revenue
             FROM bookings"
        );
        $row = $stmt->fetch();
        return [
            'total'     => (int) ($row['total'] ?? 0),
            'confirmed' => (int) ($row['confirmed'] ?? 0),
            'pending'   => (int) ($row['pending'] ?? 0),
            'cancelled' => (int) ($row['cancelled'] ?? 0),
            'revenue'   => (float) ($row['revenue'] ?? 0),
        ];
    }

    // DB Operation: Report filter by date range
    public function filterByDateRange(string $startDate = '', string $endDate = ''): array
    {
        $sql = "SELECT * FROM bookings WHERE 1=1";
        $params = [];

        if ($startDate !== '') {
            $sql .= " AND travel_date >= ?";
            $params[] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= " AND travel_date <= ?";
            $params[] = $endDate;
        }

        $sql .= " ORDER BY travel_date ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
