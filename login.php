<?php
require 'includes/db.php';
require 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: my-dashboard.php');
        }
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}

require 'includes/header.php';
?>

<div class="auth-container">
    <form action="login.php" method="POST" class="auth-form">
        <h2>Admin Login</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%">Login</button>
        <p style="margin-top: 1rem; text-align: center;">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
    </form>
</div>

<?php require 'includes/footer.php'; ?>