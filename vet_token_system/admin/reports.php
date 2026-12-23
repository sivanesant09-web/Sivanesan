<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../db/config.php';

$today = date('Y-m-d');
$report_data = null;

// Filter handling
$date_filter = isset($_GET['date']) ? $_GET['date'] : $today;

// Fetch Report
$sql = "SELECT t.*, d.name as doctor_name, u.name as user_name 
        FROM tokens t 
        JOIN doctors d ON t.doctor_id = d.doctor_id 
        JOIN users u ON t.user_id = u.user_id 
        WHERE t.visit_date = '$date_filter' 
        ORDER BY t.token_number ASC";
$result = $conn->query($sql);

// Summary Stats
$total = $conn->query("SELECT COUNT(*) as c FROM tokens WHERE visit_date = '$date_filter'")->fetch_assoc()['c'];
$completed = $conn->query("SELECT COUNT(*) as c FROM tokens WHERE visit_date = '$date_filter' AND status='Completed'")->fetch_assoc()['c'];
$cancelled = $conn->query("SELECT COUNT(*) as c FROM tokens WHERE visit_date = '$date_filter' AND status='Cancelled'")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2>Daily Token Report</h2>
            <div>
                <button onclick="window.print()" class="btn btn-primary">Print Report</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <form class="mb-4 no-print" method="get">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Select Date</label>
                    <input type="date" name="date" class="form-control" value="<?php echo $date_filter; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                </div>
            </div>
        </form>

        <div class="card shadow-sm p-4 bg-white">
            <h4 class="text-center mb-4">Report for Date: <?php echo date('d-m-Y', strtotime($date_filter)); ?></h4>
            
            <div class="row mb-3 text-center">
                <div class="col-md-4 p-2 bg-light border"><strong>Total Tokens:</strong> <?php echo $total; ?></div>
                <div class="col-md-4 p-2 bg-success text-white"><strong>Completed:</strong> <?php echo $completed; ?></div>
                <div class="col-md-4 p-2 bg-danger text-white"><strong>Cancelled:</strong> <?php echo $cancelled; ?></div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>T.No</th>
                        <th>User Name</th>
                        <th>Animal</th>
                        <th>Doctor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['token_number']; ?></td>
                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['animal_type']); ?></td>
                                <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                <td><?php echo $row['status']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No records found for this date.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
