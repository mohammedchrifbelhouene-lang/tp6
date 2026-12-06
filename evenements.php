<?php
require __DIR__ . '/includes/bootstrap.php';

$q = trim((string) ($_GET['q'] ?? ''));
$events = getEvents(null, $q);

require __DIR__ . '/includes/header.php';
?>
<h1>Événements à venir</h1>
<form method="get">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Titre, club ou lieu">
  <button type="submit">Rechercher</button>
  <?php if ($q !== ''): ?><a href="evenements.php">Effacer</a><?php endif; ?>
</form>
<p class="muted"><?= count($events) ?> événement(s)</p>
<div class="grid">
<?php foreach ($events as $event): ?>
  <article class="card">
    <h2><a href="evenement.php?id=<?= (int) $event['id'] ?>"><?= e($event['title']) ?></a></h2>
    <p><?= e($event['club']) ?> — <?= e($event['location']) ?></p>
    <p><strong><?= formatDate($event['starts_at']) ?> · <?= formatTimeRange($event['starts_at'], $event['ends_at']) ?></strong></p>
    <p><?= placesLabel((int) $event['remaining']) ?></p>
  </article>
<?php endforeach; ?>
</div>
</body>
</html>
