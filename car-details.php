<?php
require 'includes/db.php';
require 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    header('Location: inventory.php');
    exit;
}

if (isLoggedIn()) {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("INSERT IGNORE INTO user_views (user_id, listing_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $id]);
}

$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    $stmt = $pdo->prepare("INSERT INTO inquiries (listing_id, name, email, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id, $name, $email, $message]);
    $message_sent = true;
}

require 'includes/header.php';
?>

<div class="details-container">
    <div class="details-img">
        <img src="<?= htmlspecialchars($car['image_url']) ?>" alt="<?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?>">
    </div>
    <div class="details-info">
        <h1><?= htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?></h1>
        <p class="price"><?= formatCurrency($car['price']) ?></p>
        
        <div class="specs">
            <p><i class="fas fa-tachometer-alt"></i> <strong>Mileage:</strong> <?= number_format($car['mileage']) ?> miles</p>
            <p><i class="fas fa-gas-pump"></i> <strong>Fuel Type:</strong> <?= htmlspecialchars($car['fuel']) ?></p>
            <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #e5e7eb;">
            <p><strong>Description:</strong></p>
            <p style="margin-top: 0.5rem;"><?= nl2br(htmlspecialchars($car['description'])) ?></p>
        </div>
        
        <div class="inquiry-form-container" style="margin-top: 2rem; background: #f9fafb; padding: 1.5rem; border-radius: 10px;">
            <h3>Interested? Contact Us</h3>
            <?php if ($message_sent): ?>
                <div class="alert alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    Message sent successfully! We will contact you shortly.
                </div>
            <?php endif; ?>
            <form action="car-details.php?id=<?= $id ?>" method="POST" style="box-shadow: none; padding: 0; background: transparent;">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="3" placeholder="I am interested in this vehicle..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%">Send Inquiry</button>
            </form>
        </div>

        <br>
        <a href="inventory.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>