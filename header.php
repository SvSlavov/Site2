<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Dealership</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <canvas id="bg-canvas"></canvas>
    <nav>
        <div class="container">
            <a href="index.php" class="logo"><i class="fas fa-car-side"></i> AutoSales</a>
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="links" id="navLinks">
                <a href="index.php">Home</a>
                <a href="inventory.php">Inventory</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="sell-car.php">Sell Car</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="my-dashboard.php">My Dashboard</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-sm btn-danger" style="padding: 0.5rem 1rem; margin-left: 1rem; border-radius: 5px;">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container">