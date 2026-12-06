<?php
require __DIR__ . '/includes/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: evenements.php');
    exit;
}

$eventId = (int) ($_POST['event_id'] ?? 0);
$motivation = trim((string) ($_POST['motivation'] ?? ''));
$result = registerUser((int) $_SESSION['user_id'], $eventId, $motivation);

$messages = [
    'ok' => 'Inscription enregistrée.',
    'already' => 'Vous êtes déjà inscrit à cet événement.',
    'full' => 'Cet événement est complet ou n’est plus disponible.',
];
header('Location: evenement.php?id=' . $eventId . '&message=' . urlencode($messages[$result] ?? 'Erreur'));
exit;
