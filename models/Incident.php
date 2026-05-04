<?php

require_once BASE_PATH . '/config/database.php';

class Incident
{
    public function allForUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT * FROM incidents WHERE user_id = :user_id ORDER BY opened_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO incidents (user_id, title, service_name, severity, status, impact_summary, opened_at)
             VALUES (:user_id, :title, :service_name, :severity, :status, :impact_summary, NOW())'
        );
        return $stmt->execute($data);
    }

    public function metrics(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT
                COUNT(*) total,
                SUM(status = 'resolved') resolved,
                SUM(severity = 'SEV-1') critical,
                ROUND(AVG(TIMESTAMPDIFF(MINUTE, opened_at, COALESCE(resolved_at, NOW())))) avg_minutes
             FROM incidents WHERE user_id = :user_id"
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch() ?: ['total' => 0, 'resolved' => 0, 'critical' => 0, 'avg_minutes' => 0];
    }
}

