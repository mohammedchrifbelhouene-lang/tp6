<?php
require __DIR__ . '/includes/bootstrap.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $user = findUserByEmail($email);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        header('Location: mon-compte.php');
        exit;
    }
    $error = 'Identifiants incorrects.';
}

require __DIR__ . '/includes/header.php';
?>
<h1>Connexion</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
  <label>Email<br><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label><br>
  <label>Mot de passe<br><input type="password" name="password" required></label><br>
  <button type="submit">Se connecter</button>
</form>
</body>
</html>
