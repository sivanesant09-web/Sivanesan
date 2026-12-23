<?php include 'includes/header.php'; ?>
<?php
require 'db/config.php';

// Fetch doctors
$sql = "SELECT * FROM doctors";
$result = $conn->query($sql);
?>

<div class="container">
    <h2 class="mb-4 text-center border-bottom pb-2">Meet Our Specialists</h2>
    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header text-center bg-white border-0 pt-4">
                            <!-- Placeholder image or actual if exists -->
                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto text-white" style="width: 100px; height: 100px; font-size: 2rem;">
                                <?php echo substr($row['name'], 0, 1); ?>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary"><?php echo htmlspecialchars($row['name']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($row['specialization']); ?></h6>
                            <p class="card-text small"><?php echo htmlspecialchars($row['qualification']); ?></p>
                            
                            <div class="mt-3">
                                <?php if($row['availability'] == 'Available'): ?>
                                    <span class="badge bg-success rounded-pill px-3">Available</span>
                                <?php else: ?>
                                    <span class="badge bg-danger rounded-pill px-3">On Leave</span>
                                <?php endif; ?>
                            </div>
                            <p class="mt-2"><small><i class="far fa-clock"></i> <?php echo htmlspecialchars($row['timing']); ?></small></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <div class="alert alert-info">No doctors found in the database. (Admin needs to add them)</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
