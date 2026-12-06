<?php
$currentUser = isset($_SESSION['user_id']) ? findUserById((int) $_SESSION['user_id']) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ClubHub</title>
  <style>
    body{font-family:Arial,sans-serif;max-width:980px;margin:auto;padding:20px;color:#222}
    nav{display:flex;gap:16px;align-items:center;margin-bottom:24px}
    nav a{color:#075ea8}.card{border:1px solid #ddd;border-radius:8px;padding:16px;margin:12px 0}
    form.inline{display:inline}.error{color:#b00020}.success{color:#147a32}
    input,textarea,button{padding:8px;margin:4px 0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:12px}
    .muted{color:#666}table{border-collapse:collapse;width:100%}th,td{border:1px solid #ddd;padding:8px;text-align:left}
  </style>
</head>
<body>
<nav>
  <strong><a href="evenements.php">ClubHub</a></strong>
  <?php if ($currentUser): ?>
    <a href="mon-compte.php">Mon compte (<?= e($currentUser['name']) ?>)</a>
    <a href="deconnexion.php">Déconnexion</a>
  <?php else: ?>
    <a href="connexion.php">Connexion</a>
    <a href="creer-compte.php">Créer un compte</a>
  <?php endif; ?>
</nav>

