<?php
session_start();
require '../db/config.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded check for admin123 (demo purposes) or database check
    // If you used the SQL script, you might not have an admin row yet.
    // Let's check DB first, if empty allow default 'admin'/'admin123' to create initial admin
    
    $stmt = $conn->prepare("SELECT admin_id, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    // Quick Hack: If no admin exists in DB and credentials act as seed
    if ($stmt->num_rows == 0 && $username === 'sivanesan' && $password === 'Siva@360') {
        // Create the admin user
        $hashed = password_hash('Siva@360', PASSWORD_DEFAULT);
        $conn->query("INSERT INTO admin (username, password) VALUES ('sivanesan', '$hashed')");
        // Re-run select
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
    }
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_name'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Invalid username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Vet Token System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #343a40; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="card login-card shadow-lg">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4><i class="fas fa-user-shield"></i> Admin Panel</h4>
        </div>
        <div class="card-body p-4">
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="mt-3 text-center">
                <a href="../index.php" class="text-decoration-none">Back to Website</a>
            </div>
        </div>
    </div>
</body>
</html>
