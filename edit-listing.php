<?php
require 'includes/db.php';
require 'includes/functions.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    header('Location: my-dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $description = $_POST['description'];
    $image_url = $_POST['image_url'];

    $sql = "UPDATE listings SET make=?, model=?, year=?, price=?, mileage=?, fuel=?, description=?, image_url=? WHERE id=? AND user_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$make, $model, $year, $price, $mileage, $fuel, $description, $image_url, $id, $user_id]);

    header('Location: my-dashboard.php');
    exit;
}

require 'includes/header.php';
?>

<h2>Edit Your Listing</h2>

<form action="edit-listing.php?id=<?= $id ?>" method="POST">
    <div class="form-group">
        <label>Make</label>
        <input type="text" name="make" value="<?= htmlspecialchars($car['make']) ?>" required>
    </div>
    <div class="form-group">
        <label>Model</label>
        <input type="text" name="model" value="<?= htmlspecialchars($car['model']) ?>" required>
    </div>
    <div class="form-group">
        <label>Year</label>
        <input type="number" name="year" value="<?= htmlspecialchars($car['year']) ?>" required>
    </div>
    <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($car['price']) ?>" required>
    </div>
    <div class="form-group">
        <label>Mileage</label>
        <input type="number" name="mileage" value="<?= htmlspecialchars($car['mileage']) ?>" required>
    </div>
    <div class="form-group">
        <label>Fuel Type</label>
        <select name="fuel" required>
            <option value="Gasoline" <?= $car['fuel'] == 'Gasoline' ? 'selected' : '' ?>>Gasoline</option>
            <option value="Diesel" <?= $car['fuel'] == 'Diesel' ? 'selected' : '' ?>>Diesel</option>
            <option value="Electric" <?= $car['fuel'] == 'Electric' ? 'selected' : '' ?>>Electric</option>
            <option value="Hybrid" <?= $car['fuel'] == 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
        </select>
    </div>
    <div class="form-group">
        <label>Image URL</label>
        <input type="text" name="image_url" value="<?= htmlspecialchars($car['image_url']) ?>" required>
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="5" required><?= htmlspecialchars($car['description']) ?></textarea>
    </div>
    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
        <button type="submit" class="btn btn-success" style="flex: 1;">Update Listing</button>
        <a href="my-dashboard.php" class="btn btn-warning" style="flex: 1; text-align: center;">Cancel</a>
    </div>
</form>

<?php require 'includes/footer.php'; ?>
