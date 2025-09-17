<?php
require 'config.php';

try {
    $pdo = new PDO('mysql:host='.DB_HOST, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    // Use database
    $pdo->exec("USE `".DB_NAME."`");

    // Create tables
    $schema = file_get_contents('init_db.sql');
    $pdo->exec($schema);

    // Seed admin user if not exists
    $email = 'admin@site.com';
    $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $st->execute([$email]);
    if (!$st->fetch()) {
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
        $ins->execute(['Admin', $email, $password, 'admin']);
    }

    // Seed sample attractions if empty
    $st = $pdo->query('SELECT COUNT(*) as c FROM attractions');
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if (!$row || intval($row['c']) === 0) {
        $atm = $pdo->prepare('INSERT INTO attractions (title,slug,description,location,image,price) VALUES (?,?,?,?,?,?)');
        $atm->execute(['Blyde River Canyon','blyde-river-canyon','One of the largest canyons and scenic wonders, lush landscapes and viewpoints.','Blyde River, Mpumalanga','assets/images/blyde.jpg',0.00]);
        $atm->execute(['God\'s Window','gods-window','Stunning panoramic views over the Lowveld; popular lookout point.','Graskop, Mpumalanga','assets/images/gods_window.jpg',0.00]);
        $atm->execute(['Kruger National Park','kruger-national-park','World-class wildlife reserve with big five sightings and guided safaris.','Kruger, Mpumalanga','assets/images/kruger.jpg',500.00]);
    }

    echo "Setup complete. Admin user: admin@site.com / admin123\n";
    echo "You can now visit index.php";
} catch (Exception $e) {
    echo 'Setup failed: '.$e->getMessage();
}
