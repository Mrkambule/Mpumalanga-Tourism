<?php
require '../config.php';
requireAdmin();

$pdo = getPDO();

$st = $pdo->query("
    SELECT b.*, u.name AS user_name, a.title AS attraction
    FROM bookings b
    LEFT JOIN users u ON u.id = b.user_id
    LEFT JOIN attractions a ON a.id = b.attraction_id
    ORDER BY b.created_at DESC
");
$rows = $st->fetchAll();

include '../parts/nav.php';
?>
<main class="container">
  <h1>Bookings</h1>
  <table class="table">
    <tr>
      <th>User</th>
      <th>Attraction</th>
      <th>Date</th>
      <th>Seats</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['user_name']) ?></td>
        <td><?= htmlspecialchars($r['attraction']) ?></td>
        <td><?= htmlspecialchars($r['date']) ?></td>
        <td><?= htmlspecialchars($r['seats']) ?></td>
        <td><?= htmlspecialchars($r['status']) ?></td>
        <td>
          <?php if ($r['status'] === 'pending'): ?>
            <a class="btn btn-success btn-sm" href="booking_action.php?id=<?= $r['id'] ?>&action=confirm">Confirm</a>
            <a class="btn btn-warning btn-sm" href="booking_action.php?id=<?= $r['id'] ?>&action=decline">Decline</a>
          <?php endif; ?>
          <a class="btn btn-danger btn-sm" href="booking_action.php?id=<?= $r['id'] ?>&action=delete"
             onclick="return confirm('Delete this booking?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</main>
<?php include '../parts/footer.php'; ?>
