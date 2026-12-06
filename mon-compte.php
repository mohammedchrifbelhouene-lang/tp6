<?php
require __DIR__ . '/includes/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = (int) ($_POST['event_id'] ?? 0);
    $cancelled = cancelRegistration((int) $_SESSION['user_id'], $eventId);
    header('Location: mon-compte.php?message=' . urlencode($cancelled ? 'Annulation effectuée.' : 'Annulation impossible.'));
    exit;
}

$user = findUserById((int) $_SESSION['user_id']);
$registrations = registrationsOfUser((int) $_SESSION['user_id']);
$upcoming = [];
$past = [];
foreach ($registrations as $registration) {
    if (strtotime($registration['starts_at']) >= time()) {
        $upcoming[] = $registration;
    } else {
        $past[] = $registration;
    }
}

require __DIR__ . '/includes/header.php';
?>
<h1>Mon compte</h1>
<p><strong><?= e($user['name']) ?></strong><br><?= e($user['email']) ?></p>
<p class="muted">Compte créé le <?= formatDate($user['created_at']) ?>.</p>
<?php if (isset($_GET['message'])): ?><p><?= e((string) $_GET['message']) ?></p><?php endif; ?>

<h2>À venir</h2>
<?php if (!$upcoming): ?>
  <p>Aucune inscription à venir.</p>
<?php else: ?>
  <?php foreach ($upcoming as $registration): ?>
    <article class="card">
      <h3><?= e($registration['title']) ?></h3>
      <p><?= formatDate($registration['starts_at']) ?> · <?= formatTimeRange($registration['starts_at'], $registration['ends_at']) ?></p>
      <p class="muted"><?= e($registration['club']) ?> — <?= e($registration['location']) ?></p>
      <form class="inline" method="post" onsubmit="return confirm('Annuler cette inscription ?');">
        <input type="hidden" name="event_id" value="<?= (int) $registration['id'] ?>">
        <button type="submit">Annuler</button>
      </form>
    </article>
  <?php endforeach; ?>
<?php endif; ?>

<h2>Passés</h2>
<?php if (!$past): ?>
  <p>Aucun événement passé.</p>
<?php else: ?>
  <?php foreach ($past as $registration): ?>
    <article class="card">
      <h3><?= e($registration['title']) ?></h3>
      <p><?= formatDate($registration['starts_at']) ?> · <?= formatTimeRange($registration['starts_at'], $registration['ends_at']) ?></p>
      <p class="muted">Annulation non disponible : événement passé.</p>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
