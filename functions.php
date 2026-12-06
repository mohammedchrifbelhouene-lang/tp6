<?php

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit;
    }
}

function formatDate(string $datetime): string
{
    $date = new DateTimeImmutable($datetime);
    return $date->format('d/m/Y');
}

function formatHour(string $datetime): string
{
    $date = new DateTimeImmutable($datetime);
    return $date->format('H:i');
}

function formatTimeRange(string $startsAt, string $endsAt): string
{
    return formatHour($startsAt) . ' - ' . formatHour($endsAt);
}

function isoDate(string $datetime): string
{
    return (new DateTimeImmutable($datetime))->format('Y-m-d');
}

function placesLabel(int $remaining): string
{
    if ($remaining <= 0) {
        return 'Complet';
    }
    return $remaining . ' place' . ($remaining > 1 ? 's restantes' : ' restante');
}

function lines(string $text): array
{
    return array_values(array_filter(array_map('trim', explode("\n", $text)), fn($line) => $line !== ''));
}
