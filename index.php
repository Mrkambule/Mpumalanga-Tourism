<?php require 'parts/nav.php'; require 'config.php'; $pdo=getPDO(); $st=$pdo->query('SELECT * FROM attractions ORDER BY created_at DESC LIMIT 6'); $attractions=$st->fetchAll(); ?>
<main class="container">
  <header class="hero">
    <h1>Explore Mpumalanga</h1>
    <p>Beautiful places, safe bookings, and guided tours.</p>
  </header>

  <section class="grid">
    <?php foreach($attractions as $a): ?>
      <article class="card">
        <img src="<?php echo htmlspecialchars($a['image'] ?: 'assets/images/placeholder.jpg'); ?>" alt="">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($a['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($a['location']); ?></p>
          <p><?php echo htmlspecialchars(substr($a['description'],0,120)); ?>...</p>
          <div class="card-actions">
            <a class="btn" href="<?php echo BASE_URL; ?>attraction.php?id=<?php echo $a['id']; ?>">View</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php include 'parts/footer.php'; ?>