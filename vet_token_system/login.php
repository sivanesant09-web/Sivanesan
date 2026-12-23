<?php include 'includes/header.php'; ?>
<?php
require 'db/config.php';

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT user_id, name, password FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            $error = '<div class="alert alert-danger">Invalid password.</div>';
        }
    } else {
        $error = '<div class="alert alert-danger">No account found with this mobile number.</div>';
    }
    $stmt->close();
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card my-5">
            <div class="card-header bg-success text-white text-center">
                <h4>User Login</h4>
            </div>
            <div class="card-body">
                <?php echo $error; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" name="mobile" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Login</button>
                    <div class="mt-3 text-center">
                        <a href="register.php" class="text-decoration-none">Create new account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
