<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../db/config.php';

// Update Status
if (isset($_GET['status']) && isset($_GET['token_id'])) {
    $status = $_GET['status'];
    $id = (int)$_GET['token_id'];
    $stmt = $conn->prepare("UPDATE tokens SET status=? WHERE token_id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    header("Location: manage_tokens.php");
    exit;
}

$sql = "SELECT t.*, d.name as doctor_name, u.name as user_name, u.mobile 
        FROM tokens t 
        JOIN doctors d ON t.doctor_id = d.doctor_id 
        JOIN users u ON t.user_id = u.user_id 
        ORDER BY t.visit_date DESC, t.status ASC, t.token_number ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tokens</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Tokens</h2>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        
        <div class="table-responsive bg-white p-3 shadow-sm rounded">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Token #</th>
                        <th>Patient/Owner</th>
                        <th>Animal</th>
                        <th>Doctor</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M', strtotime($row['visit_date'])); ?></td>
                                <td class="fw-bold">#<?php echo $row['token_number']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($row['user_name']); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['mobile']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($row['animal_type']); ?></td>
                                <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                <td>
                                    <?php 
                                        $s = $row['status']; 
                                        $color = match($s) {
                                            'Waiting' => 'warning',
                                            'In Progress' => 'primary',
                                            'Completed' => 'success',
                                            'Cancelled' => 'danger',
                                            default => 'secondary'
                                        };
                                    ?>
                                    <span class="badge bg-<?php echo $color; ?>"><?php echo $s; ?></span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Update
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="?token_id=<?php echo $row['token_id']; ?>&status=Waiting">Waiting</a></li>
                                            <li><a class="dropdown-item" href="?token_id=<?php echo $row['token_id']; ?>&status=In Progress">In Progress</a></li>
                                            <li><a class="dropdown-item" href="?token_id=<?php echo $row['token_id']; ?>&status=Completed">Completed</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="?token_id=<?php echo $row['token_id']; ?>&status=Cancelled">Cancel</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No tokens found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
