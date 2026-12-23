<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../db/config.php';

// Stats
$total_docs = $conn->query("SELECT COUNT(*) as c FROM doctors")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$pending_tokens = $conn->query("SELECT COUNT(*) as c FROM tokens WHERE status='Waiting'")->fetch_assoc()['c'];
$completed_today = $conn->query("SELECT COUNT(*) as c FROM tokens WHERE status='Completed' AND visit_date = CURDATE()")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #212529; color: white; }
        .sidebar a { color: rgba(255,255,255,.75); text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover, .sidebar a.active { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3" style="width: 250px;">
        <h4 class="mb-4 text-center">Admin Panel</h4>
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="manage_doctors.php"><i class="fas fa-user-md me-2"></i> Doctors</a>
        <a href="manage_tokens.php"><i class="fas fa-ticket-alt me-2"></i> Tokens</a>
        <a href="manage_users.php"><i class="fas fa-users me-2"></i> Users</a>
        <a href="reports.php"><i class="fas fa-chart-bar me-2"></i> Reports</a>
        <a href="../logout.php" class="mt-auto text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <!-- Content -->
    <div class="flex-grow-1 p-4 bg-light">
        <h2 class="mb-4">Dashboard Overview</h2>
        
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <h3><?php echo $total_docs; ?></h3>
                        <p>Total Doctors</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white h-100">
                    <div class="card-body">
                        <h3><?php echo $completed_today; ?></h3>
                        <p>Tokens Completed Today</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-warning text-dark h-100">
                    <div class="card-body">
                        <h3><?php echo $pending_tokens; ?></h3>
                        <p>Pending Tokens</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white h-100">
                    <div class="card-body">
                        <h3><?php echo $total_users; ?></h3>
                        <p>Registered Users</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Table could go here -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
