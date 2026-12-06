<?php

function getEvents(?int $limit = null, ?string $query = null): array
{
    $sql = 'SELECT events.*,
                   COUNT(registrations.id) AS registered_count,
                   (events.capacity - COUNT(registrations.id)) AS remaining
            FROM events
            LEFT JOIN registrations ON registrations.event_id = events.id
            WHERE events.starts_at >= NOW()';
    $params = [];

    if ($query !== null && trim($query) !== '') {
        $sql .= ' AND (events.title LIKE :query OR events.club LIKE :query OR events.location LIKE :query)';
        $params['query'] = '%' . trim($query) . '%';
    }

    $sql .= ' GROUP BY events.id
              ORDER BY events.starts_at ASC';
    if ($limit !== null) {
        $sql .= ' LIMIT :limit';
    }

    $stmt = db()->prepare($sql);
    foreach ($params as $name => $value) {
        $stmt->bindValue($name, $value);
    }
    if ($limit !== null) {
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function findEvent(int $id): ?array
{
    $sql = 'SELECT events.*,
                   COUNT(registrations.id) AS registered_count,
                   (events.capacity - COUNT(registrations.id)) AS remaining
            FROM events
            LEFT JOIN registrations ON registrations.event_id = events.id
            WHERE events.id = :id
            GROUP BY events.id';
    $stmt = db()->prepare($sql);
    $stmt->execute(['id' => $id]);
    $event = $stmt->fetch();
    return $event ?: null;
}

