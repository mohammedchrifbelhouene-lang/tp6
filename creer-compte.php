<?php
require __DIR__ . '/includes/bootstrap.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || $email === '' || strlen($password) < 6) {
        $error = 'Veuillez renseigner tous les champs (6 caractères minimum).';
    } else {
        try {
            addUser($name, $email, $password);
            $user = findUserByEmail($email);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            header('Location: mon-compte.php');
            exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'Cette adresse email est déjà utilisée.'
                : 'Impossible de créer le compte.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<h1>Créer un compte</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
  <label>Nom<br><input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></label><br>
  <label>Email<br><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label><br>
  <label>Mot de passe<br><input type="password" name="password" required></label><br>
  <button type="submit">Créer mon compte</button>
</form>
</body>
</html>
