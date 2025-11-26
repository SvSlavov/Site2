<?php
require 'includes/db.php';
require 'includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $description = $_POST['description'];
    $image_url = $_POST['image_url'];

    $sql = "INSERT INTO listings (make, model, year, price, mileage, fuel, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$make, $model, $year, $price, $mileage, $fuel, $description, $image_url]);

    header('Location: admin.php');
    exit;
}

require 'includes/header.php';
?>

<h2>Add New Vehicle</h2>

<form action="create.php" method="POST">
    <div class="form-group">
        <label>Make</label>
        <input type="text" name="make" required>
    </div>
    <div class="form-group">
        <label>Model</label>
        <input type="text" name="model" required>
    </div>
    <div class="form-group">
        <label>Year</label>
        <input type="number" name="year" required>
    </div>
    <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price" required>
    </div>
    <div class="form-group">
        <label>Mileage</label>
        <input type="number" name="mileage" required>
    </div>
    <div class="form-group">
        <label>Fuel Type</label>
        <select name="fuel" required>
            <option value="Gasoline">Gasoline</option>
            <option value="Diesel">Diesel</option>
            <option value="Electric">Electric</option>
            <option value="Hybrid">Hybrid</option>
        </select>
    </div>
    <div class="form-group">
        <label>Image URL</label>
        <input type="text" name="image_url" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="5" required></textarea>
    </div>
    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
        <button type="submit" class="btn btn-success" style="flex: 1;">Add Vehicle</button>
        <a href="admin.php" class="btn btn-warning" style="flex: 1; text-align: center;">Cancel</a>
    </div>
</form>

<?php require 'includes/footer.php'; ?>