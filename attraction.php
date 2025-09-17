<?php require 'config.php'; $pdo=getPDO(); $id=intval($_GET['id']??0); $st=$pdo->prepare('SELECT * FROM attractions WHERE id = ?'); $st->execute([$id]); $a=$st->fetch(); if(!$a){ header('HTTP/1.1 404 Not Found'); echo 'Not found'; exit; } include 'parts/nav.php'; ?>
<main class="container">
  <article class="detail">
    <img class="detail-img" src="<?php echo htmlspecialchars($a['image'] ?: 'assets/images/placeholder.jpg'); ?>" alt="">
    <div class="detail-body">
      <h1><?php echo htmlspecialchars($a['title']); ?></h1>
      <p class="muted"><?php echo htmlspecialchars($a['location']); ?> — R<?php echo number_format($a['price'],2); ?></p>
      <p><?php echo nl2br(htmlspecialchars($a['description'])); ?></p>
      <?php if (!isLoggedIn()): ?>
        <p>Please <a href="login.php?next=attraction.php?id=<?php echo $a['id']; ?>">login</a> or <a href="register.php">register</a> to book.</p>
      <?php else: ?>
        <h3>Make a booking</h3>
        <form method="post" action="book.php" class="form">
          <input type="hidden" name="attraction_id" value="<?php echo $a['id']; ?>">
          <label>Date <input type="date" name="date" required></label>
          <label>Seats <input type="number" name="seats" min="1" value="1" required></label>
          <button class="btn">Book now</button>
        </form>
      <?php endif; ?>
    </div>
  </article>
</main>
<?php include 'parts/footer.php'; ?>