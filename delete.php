<?php
require 'includes/db.php';
require 'includes/functions.php';
requireAdmin();

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: admin.php');
exit;
?>