<?php
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/header.php';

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
?>

<h2>Current Inventory</h2>

<form action="inventory.php" method="GET" class="search-form">
    <div class="form-group">
        <label>Search</label>
        <input type="text" name="search" placeholder="Make or Model" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="form-group">
        <label>Min Price</label>
        <input type="number" name="min_price" placeholder="Min Price" value="<?= htmlspecialchars($min_price) ?>">
    </div>
    <div class="form-group">
        <label>Max Price</label>
        <input type="number" name="max_price" placeholder="Max Price" value="<?= htmlspecialchars($max_price) ?>">
    </div>
</form>

<div class="grid">
    <?php if (count($cars) > 0): ?>
        <?php foreach ($cars as $car): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($car['image_url']) ?>" alt="<?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?>">
                <div class="card-content">
                    <h3><?= htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?></h3>
                    <p class="price">$<?= number_format($car['price'], 2) ?></p>
                    <p><i class="fas fa-tachometer-alt"></i> <?= number_format($car['mileage']) ?> miles • <i class="fas fa-gas-pump"></i> <?= htmlspecialchars($car['fuel']) ?></p>
                    <a href="car-details.php?id=<?= $car['id'] ?>" class="btn" style="width: 100%; margin-top: 1rem;">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No vehicles found matching your criteria.</p>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>