<?php
require 'includes/db.php';

$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$query = "SELECT * FROM listings WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (make LIKE ? OR model LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($min_price) {
    $query .= " AND price >= ?";
    $params[] = $min_price;
}

if ($max_price) {
    $query .= " AND price <= ?";
    $params[] = $max_price;
}

$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($cars);
?>