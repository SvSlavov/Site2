<?php
$password = '123456';
$new_hash = password_hash($password, PASSWORD_DEFAULT);
echo "New hash for password '123456':<br><br>";
echo $new_hash;
echo "<br><br>";
echo "Copy this hash and I'll update the database.sql file with it.";
?>
