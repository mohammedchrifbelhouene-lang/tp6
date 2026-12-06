<?php

function isRegistered(int $userId, int $eventId): bool
{
    $stmt = db()->prepare(
        'SELECT 1 FROM registrations WHERE user_id = :user_id AND event_id = :event_id'
    );
    $stmt->execute(['user_id' => $userId, 'event_id' => $eventId]);
    return (bool) $stmt->fetchColumn();
}

function registerUser(int $userId, int $eventId, string $motivation): string
{
    $pdo = db();
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id, capacity, starts_at
             FROM events
             WHERE id = :event_id
             FOR UPDATE'
        );
        $stmt->execute(['event_id' => $eventId]);
        $event = $stmt->fetch();

        if (!$event) {
            $pdo->rollBack();
            return 'full';
        }
        if (strtotime($event['starts_at']) <= time()) {
            $pdo->rollBack();
            return 'full';
        }

        $duplicate = $pdo->prepare(
            'SELECT 1 FROM registrations WHERE user_id = :user_id AND event_id = :event_id'
        );
        $duplicate->execute(['user_id' => $userId, 'event_id' => $eventId]);
        if ($duplicate->fetchColumn()) {
            $pdo->rollBack();
            return 'already';
        }

        $count = $pdo->prepare(
            'SELECT COUNT(*) FROM registrations WHERE event_id = :event_id'
        );
        $count->execute(['event_id' => $eventId]);
        if ((int) $count->fetchColumn() >= (int) $event['capacity']) {
            $pdo->rollBack();
            return 'full';
        }

        $insert = $pdo->prepare(
            'INSERT INTO registrations (user_id, event_id, motivation)
             VALUES (:user_id, :event_id, :motivation)'
        );
        $insert->execute([
            'user_id' => $userId,
            'event_id' => $eventId,
            'motivation' => $motivation,
        ]);
        $pdo->commit();
        return 'ok';
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e->getCode() === '23000') {
            return 'already';
        }
        throw $e;
    }
}

function cancelRegistration(int $userId, int $eventId): bool
{
    $stmt = db()->prepare(
        'DELETE registrations
         FROM registrations
         INNER JOIN events ON events.id = registrations.event_id
         WHERE registrations.user_id = :user_id
           AND registrations.event_id = :event_id
           AND events.starts_at >= NOW()'
    );
    $stmt->execute(['user_id' => $userId, 'event_id' => $eventId]);
    return $stmt->rowCount() === 1;
}

function registrationsOfUser(int $userId): array
{
    $stmt = db()->prepare(
        'SELECT events.*, registrations.id AS registration_id,
                registrations.motivation, registrations.created_at AS registered_at
         FROM registrations
         INNER JOIN events ON events.id = registrations.event_id
         WHERE registrations.user_id = :user_id
         ORDER BY events.starts_at ASC'
    );
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
}
