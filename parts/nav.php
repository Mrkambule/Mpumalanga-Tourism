<?php require_once __DIR__ . '/../config.php'; $user = currentUser(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mpumalanga Tourism</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo asset('css/styles.css'); ?>">
</head>
<body>
<nav class="nav">
  <div class="nav-inner container">
    <a class="brand" href="<?php echo BASE_URL; ?>index.php">Mpumalanga Tourism</a>
    <ul class="nav-links">
      <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
      <li><a href="<?php echo BASE_URL; ?>attractions.php">Attractions</a></li>
      <li><a href="<?php echo BASE_URL; ?>about.php">About</a></li>
      <?php if ($user): ?>
        <li><a href="<?php echo BASE_URL; ?>dashboard.php">Dashboard</a></li>
        <?php if ($user['role']==='admin'): ?><li><a href="<?php echo BASE_URL; ?>admin/index.php">Admin</a></li><?php endif; ?>
        <li><a href="<?php echo BASE_URL; ?>logout.php">Logout (<?php echo htmlspecialchars($user['name']); ?>)</a></li>
      <?php else: ?>
        <li><a href="<?php echo BASE_URL; ?>login.php">Login</a></li>
        <li><a href="<?php echo BASE_URL; ?>register.php" class="btn">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
