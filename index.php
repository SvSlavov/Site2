<?php
require 'includes/db.php';
require 'includes/functions.php';
require 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM listings ORDER BY price DESC LIMIT 3");
$featured_cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="hero">
    <h1>Find Your Perfect Drive</h1>
    <p>Explore our premium collection of vehicles at unbeatable prices.</p>
    <a href="inventory.php" class="btn btn-primary">View Full Inventory</a>
</div>

<h2 style="text-align: center; margin-bottom: 2rem;">Featured Vehicles</h2>
<div class="grid">
    <?php foreach ($featured_cars as $car): ?>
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
</div>

<?php require 'includes/footer.php'; ?>