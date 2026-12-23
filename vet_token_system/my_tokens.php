<?php include 'includes/header.php'; ?>
<?php
require 'db/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle cancellation
if (isset($_GET['cancel_id'])) {
    $cancel_id = (int)$_GET['cancel_id'];
    $conn->query("UPDATE tokens SET status='Cancelled' WHERE token_id=$cancel_id AND user_id=$user_id AND status='Waiting'");
    echo "<script>alert('Token cancelled successfully'); window.location.href='my_tokens.php';</script>";
}

// Fetch tokens
$sql = "SELECT t.*, d.name as doctor_name FROM tokens t 
        JOIN doctors d ON t.doctor_id = d.doctor_id 
        WHERE t.user_id = $user_id ORDER BY t.visit_date DESC, t.visit_time DESC";
$result = $conn->query($sql);
?>

<div class="container">
    <h2 class="mb-4 border-bottom pb-2">My Bookings</h2>
    
    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Token No</th>
                        <th>Doctor</th>
                        <th>Animal</th>
                        <th>Problem</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold text-center">#<?php echo $row['token_number']; ?></td>
                            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['animal_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['problem']); ?></td>
                            <td><?php echo date('d-M-Y', strtotime($row['visit_date'])); ?></td>
                            <td>
                                <?php 
                                    $status = $row['status'];
                                    $badgeClass = match($status) {
                                        'Waiting' => 'bg-warning text-dark',
                                        'In Progress' => 'bg-primary',
                                        'Completed' => 'bg-success',
                                        'Cancelled' => 'bg-secondary',
                                        default => 'bg-secondary'
                                    };
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>
                                <?php if($status == 'Waiting'): ?>
                                    <a href="my_tokens.php?cancel_id=<?php echo $row['token_id']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Are you sure you want to cancel this token?');">
                                       <i class="fas fa-times"></i> Cancel
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <h5>No bookings found.</h5>
            <a href="book_token.php" class="btn btn-primary mt-2">Book a Token Now</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
