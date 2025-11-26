<?php
require 'includes/db.php';
require 'includes/functions.php';
requireLogin();
require 'includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT l.*, v.viewed_at 
    FROM user_views v 
    JOIN listings l ON v.listing_id = l.id 
    WHERE v.user_id = ? 
    ORDER BY v.viewed_at DESC
");
$stmt->execute([$user_id]);
$viewedCars = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM listings WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$myListings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalViewed = count($viewedCars);
$totalListings = count($myListings);
?>

<h2>My Dashboard</h2>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-car"></i></div>
        <div class="stat-info">
            <h3><?= $totalListings ?></h3>
            <p>My Listings</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-eye"></i></div>
        <div class="stat-info">
            <h3><?= $totalViewed ?></h3>
            <p>Cars Viewed</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user"></i></div>
        <div class="stat-info">
            <h3><?= htmlspecialchars($_SESSION['username']) ?></h3>
            <p>Username</p>
        </div>
    </div>
</div>

<div class="action-bar">
    <h2>My Listed Cars</h2>
    <a href="sell-car.php" class="btn btn-success"><i class="fas fa-plus"></i> List a Car</a>
</div>

<?php if (count($myListings) > 0): ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Price</th>
                    <th>Mileage</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myListings as $car): ?>
                    <tr>
                        <td><?= htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?></td>
                        <td><?= formatCurrency($car['price']) ?></td>
                        <td><?= number_format($car['mileage']) ?></td>
                        <td>
                            <?php if ($car['status'] === 'approved'): ?>
                                <span style="color: #10b981; font-weight: 600;">✓ Active</span>
                            <?php elseif ($car['status'] === 'pending'): ?>
                                <span style="color: #f59e0b; font-weight: 600;">⏳ Pending</span>
                            <?php else: ?>
                                <span style="color: #ef4444; font-weight: 600;">✗ Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit-listing.php?id=<?= $car['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="delete-listing.php?id=<?= $car['id'] ?>" class="btn btn-danger btn-sm delete-btn"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>You haven't listed any cars yet. <a href="sell-car.php">List your first car!</a></p>
<?php endif; ?>

<h2 style="margin-top: 2rem;">Recently Viewed Cars</h2>

<?php if (count($viewedCars) > 0): ?>
    <div class="grid">
        <?php foreach ($viewedCars as $car): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($car['image_url']) ?>" alt="<?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?>">
                <div class="card-content">
                    <h3><?= htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?></h3>
                    <p class="price">$<?= number_format($car['price'], 2) ?></p>
                    <p><i class="fas fa-tachometer-alt"></i> <?= number_format($car['mileage']) ?> miles • <i class="fas fa-gas-pump"></i> <?= htmlspecialchars($car['fuel']) ?></p>
                    <p style="font-size: 0.875rem; color: #666; margin-top: 0.5rem;">Viewed <?= timeAgo($car['viewed_at']) ?></p>
                    <a href="car-details.php?id=<?= $car['id'] ?>" class="btn" style="width: 100%; margin-top: 1rem;">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>You haven't viewed any cars yet. <a href="inventory.php">Browse our inventory</a> to get started!</p>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
