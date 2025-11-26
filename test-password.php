<?php
$hash = '$2y$10$e0MYzXyjpJS7Pd0RVRh8u.RP7Fc3gbVJfCqNUXZQ4hPf7c6V3kUse';
$password = '123456';

if (password_verify($password, $hash)) {
    echo "Password verification SUCCESS!";
} else {
    echo "Password verification FAILED!";
}

echo "<br><br>";
echo "Testing database connection...<br>";

require 'includes/db.php';
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'admin'");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "User found in database!<br>";
    echo "Username: " . htmlspecialchars($user['username']) . "<br>";
    echo "Role: " . htmlspecialchars($user['role']) . "<br>";
    echo "Password hash in DB: " . htmlspecialchars($user['password']) . "<br><br>";
    
    if (password_verify('123456', $user['password'])) {
        echo "✓ Password '123456' matches the hash in database!";
    } else {
        echo "✗ Password '123456' does NOT match the hash in database!";
    }
} else {
    echo "User NOT found in database!";
}
?>
