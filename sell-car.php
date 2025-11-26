<?php
require 'includes/db.php';
require 'includes/functions.php';
requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $description = $_POST['description'];
    $image_url = $_POST['image_url'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO listings (user_id, make, model, year, price, mileage, fuel, description, image_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'approved')";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$user_id, $make, $model, $year, $price, $mileage, $fuel, $description, $image_url])) {
        $success = 'Your car has been listed successfully!';
    } else {
        $error = 'Something went wrong. Please try again.';
    }
}

require 'includes/header.php';
?>

<h2>List Your Car for Sale</h2>

<?php if ($success): ?>
    <div class="alert alert-success" style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
        <?= $success ?> <a href="my-dashboard.php">View your listings</a>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form action="sell-car.php" method="POST">
    <div class="form-group">
        <label>Make</label>
        <input type="text" name="make" required placeholder="e.g., Toyota, Honda, Ford">
    </div>
    <div class="form-group">
        <label>Model</label>
        <input type="text" name="model" required placeholder="e.g., Camry, Civic, Mustang">
    </div>
    <div class="form-group">
        <label>Year</label>
        <input type="number" name="year" required min="1900" max="2025" placeholder="e.g., 2020">
    </div>
    <div class="form-group">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" required placeholder="e.g., 25000">
    </div>
    <div class="form-group">
        <label>Mileage (miles)</label>
        <input type="number" name="mileage" required placeholder="e.g., 50000">
    </div>
    <div class="form-group">
        <label>Fuel Type</label>
        <select name="fuel" required>
            <option value="">Select fuel type</option>
            <option value="Gasoline">Gasoline</option>
            <option value="Diesel">Diesel</option>
            <option value="Electric">Electric</option>
            <option value="Hybrid">Hybrid</option>
        </select>
    </div>
    <div class="form-group">
        <label>Image URL</label>
        <input type="text" name="image_url" required placeholder="https://example.com/car-image.jpg">
        <small style="color: #666; font-size: 0.875rem;">Enter a direct link to your car's image</small>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="5" required placeholder="Describe your car's condition, features, and any important details..."></textarea>
    </div>
    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
        <button type="submit" class="btn btn-success" style="flex: 1;">List My Car</button>
        <a href="my-dashboard.php" class="btn btn-warning" style="flex: 1; text-align: center;">Cancel</a>
    </div>
</form>

<?php require 'includes/footer.php'; ?>
