<?php
require 'includes/db.php';
require 'includes/functions.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
}

header('Location: my-dashboard.php');
exit;
?>
