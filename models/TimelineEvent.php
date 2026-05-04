<?php

require_once BASE_PATH . '/config/database.php';

class TimelineEvent
{
    public function recentForUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT timeline_events.*, incidents.title
             FROM timeline_events
             JOIN incidents ON incidents.id = timeline_events.incident_id
             WHERE incidents.user_id = :user_id
             ORDER BY happened_at DESC
             LIMIT 8'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
}

