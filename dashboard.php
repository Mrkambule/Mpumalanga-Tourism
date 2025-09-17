<?php require 'config.php'; requireLogin(); $pdo=getPDO(); $user=currentUser(); $st=$pdo->prepare('SELECT b.*, a.title FROM bookings b LEFT JOIN attractions a ON a.id=b.attraction_id WHERE b.user_id = ? ORDER BY b.created_at DESC'); $st->execute([$user['id']]); $bookings=$st->fetchAll(); include 'parts/nav.php'; ?>
<main class="container">
  <h1>Dashboard</h1>
  <p>Welcome, <?php echo htmlspecialchars($user['name']); ?></p>
  <h2>Your Bookings</h2>
  <?php if(!$bookings) echo '<p>No bookings yet. Browse <a href="attractions.php">attractions</a>.</p>'; else { ?>
  <table class="table"><tr><th>Attraction</th><th>Date</th><th>Seats</th><th>Status</th></tr>
    <?php foreach($bookings as $b): ?>
      <tr><td><?php echo htmlspecialchars($b['title']); ?></td><td><?php echo htmlspecialchars($b['date']); ?></td><td><?php echo htmlspecialchars($b['seats']); ?></td><td><?php echo htmlspecialchars($b['status']); ?></td></tr>
    <?php endforeach; ?>
  </table>
  <?php } ?>
</main>
<?php include 'parts/footer.php'; ?>