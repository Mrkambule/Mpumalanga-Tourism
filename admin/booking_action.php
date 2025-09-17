<?php
require '../config.php';
requireAdmin();

$pdo = getPDO();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$action = $_GET['action'] ?? '';

if ($id > 0) {
    if ($action === 'confirm') {
        $st = $pdo->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ?");
        $st->execute([$id]);
    } elseif ($action === 'decline') {
        $st = $pdo->prepare("UPDATE bookings SET status = 'declined' WHERE id = ?");
        $st->execute([$id]);
    } elseif ($action === 'delete') {
        $st = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $st->execute([$id]);
    }
}

header("Location: bookings.php");
exit;
