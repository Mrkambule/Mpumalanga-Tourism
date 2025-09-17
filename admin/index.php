<?php require '../config.php'; requireAdmin(); include '../parts/nav.php'; ?>
<main class="container">
  <h1>Admin Dashboard</h1>
  <ul>
    <li><a href="attractions.php">Manage Attractions</a></li>
    <li><a href="bookings.php">View Bookings</a></li>
    <li><a href="users.php">Manage Users</a></li>
  </ul>
</main>
<?php include '../parts/footer.php'; ?>