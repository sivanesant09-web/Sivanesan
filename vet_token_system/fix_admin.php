<?php
require 'db/config.php';

// Username and Password requested by user
$user = 'sivanesan';
$pass = 'Siva@360';

// Hash the password using the server's algorithm
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

// Clear old admin entries and insert the new one
$conn->query("TRUNCATE TABLE admin");
$stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $user, $hashed_pass);

if ($stmt->execute()) {
    echo "<h3>Admin Fixed Successfully!</h3>";
    echo "<p>You can now login with:</p>";
    echo "<ul><li>Username: <b>$user</b></li><li>Password: <b>$pass</b></li></ul>";
    echo "<a href='admin/login.php'>Go to Admin Login</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
