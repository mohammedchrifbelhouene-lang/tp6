<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$event = findEvent($id);
if (!$event) {
    http_response_code(404);
    require __DIR__ . '/includes/header.php';
    echo '<h1>Événement introuvable</h1></body></html>';
    exit;
}

$registered = isset($_SESSION['user_id']) ? isRegistered((int) $_SESSION['user_id'], $id) : false;
$message = (string) ($_GET['message'] ?? '');

require __DIR__ . '/includes/header.php';
?>
<h1><?= e($event['title']) ?></h1>
<p><strong><?= e($event['club']) ?> — <?= e($event['location']) ?></strong></p>
<p><?= formatDate($event['starts_at']) ?> · <?= formatTimeRange($event['starts_at'], $event['ends_at']) ?></p>
<p><?= e($event['description']) ?></p>

<h2>Programme</h2>
<ul>
<?php foreach (lines($event['programme']) as $step): ?>
  <li><?= e($step) ?></li>
<?php endforeach; ?>
</ul>
<p><strong><?= placesLabel((int) $event['remaining']) ?></strong></p>

<?php if ($message): ?><p class="<?= $message === 'ok' ? 'success' : 'error' ?>"><?= e($message) ?></p><?php endif; ?>

<?php if (isset($_SESSION['user_id'])): ?>
  <?php if ($registered): ?>
    <p class="success">Vous êtes déjà inscrit.</p>
  <?php elseif ((int) $event['remaining'] <= 0): ?>
    <p class="error">Cet événement est complet.</p>
  <?php elseif (strtotime($event['starts_at']) <= time()):
  ?>
    <p class="error">Cet événement est passé.</p>
  <?php else: ?>
    <form action="inscription.php" method="post">
      <input type="hidden" name="event_id" value="<?= $id ?>">
      <label for="motivation">Motivation</label><br>
      <textarea id="motivation" name="motivation" rows="4" required></textarea><br>
      <button type="submit">S'inscrire</button>
    </form>
  <?php endif; ?>
<?php else: ?>
  <p><a href="connexion.php">Connectez-vous</a> pour vous inscrire.</p>
<?php endif; ?>
</body>
</html>
