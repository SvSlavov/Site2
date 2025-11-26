<?php
require 'includes/db.php';
require 'includes/functions.php';
requireAdmin();
require 'includes/header.php';

// Fetch Stats
$totalCars = $pdo->query("SELECT COUNT(*) FROM listings")->fetchColumn();
$totalValue = $pdo->query("SELECT SUM(price) FROM listings")->fetchColumn();
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();

// Fetch Cars
$stmt = $pdo->query("SELECT * FROM listings ORDER BY id DESC");
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Recent Inquiries
$inquiries = $pdo->query("SELECT i.*, l.make, l.model FROM inquiries i JOIN listings l ON i.listing_id = l.id ORDER BY i.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-car"></i></div>
        <div class="stat-info">
            <h3><?= $totalCars ?></h3>
            <p>Total Vehicles</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
        <div class="stat-info">
            <h3><?= formatCurrency($totalValue) ?></h3>
            <p>Inventory Value</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-envelope"></i></div>
        <div class="stat-info">
            <h3><?= $totalInquiries ?></h3>
            <p>Total Inquiries</p>
        </div>
    </div>
</div>

<div class="action-bar">
    <h2>Vehicle Management</h2>
    <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Add New Car</a>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Vehicle</th>
                <th>Price</th>
                <th>Mileage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cars as $car): ?>
                <tr>
                    <td><?= $car['id'] ?></td>
                    <td><?= htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?></td>
                    <td><?= formatCurrency($car['price']) ?></td>
                    <td><?= number_format($car['mileage']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $car['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="delete.php?id=<?= $car['id'] ?>" class="btn btn-danger btn-sm delete-btn"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<h2 style="margin-top: 3rem;">Recent Inquiries</h2>
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Vehicle</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inquiries as $inquiry): ?>
                <tr>
                    <td><?= timeAgo($inquiry['created_at']) ?></td>
                    <td><?= htmlspecialchars($inquiry['make'] . ' ' . $inquiry['model']) ?></td>
                    <td><?= htmlspecialchars($inquiry['name']) ?></td>
                    <td><?= htmlspecialchars($inquiry['email']) ?></td>
                    <td><?= htmlspecialchars(substr($inquiry['message'], 0, 50)) ?>...</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require 'includes/footer.php'; ?>