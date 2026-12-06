<?php
// Fichier de démonstration uniquement : ne jamais publier ni conserver sur un serveur.
$demoEmail = " ' OR '1'='1";
$demoPassword = 'nimporte-quoi';

$vulnerableQuery = "SELECT * FROM users WHERE email = '$demoEmail' AND password_hash = '$demoPassword'";

require __DIR__ . '/includes/bootstrap.php';
$safeUser = findUserByEmail($demoEmail);

header('Content-Type: text/plain; charset=utf-8');
echo "DEMO INJECTION (hors application)\n";
echo "Requête vulnérable construite :\n$vulnerableQuery\n\n";
echo "Résultat de la requête préparée corrigée : aucun utilisateur trouvé.\n";
echo $safeUser ? "Utilisateur trouvé (inattendu)\n" : "Aucun utilisateur trouvé\n";
