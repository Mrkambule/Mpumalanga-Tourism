<?php require_once 'parts/nav.php'; $pdo=getPDO(); $st=$pdo->query('SELECT * FROM attractions ORDER BY created_at DESC'); $attractions=$st->fetchAll(); ?>
<main class="container">
  <h1>All Attractions</h1>
  <div class="grid">
    <?php foreach($attractions as $a): ?>
      <article class="card">
        <img src="<?php echo htmlspecialchars($a['image'] ?: 'assets/images/placeholder.jpg'); ?>" alt="">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($a['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($a['location']); ?></p>
          <p><?php echo htmlspecialchars(substr($a['description'],0,160)); ?>...</p>
          <div class="card-actions">
            <a class="btn" href="<?php echo BASE_URL; ?>attraction.php?id=<?php echo $a['id']; ?>">View</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'parts/footer.php'; ?>