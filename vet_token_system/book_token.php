<?php include 'includes/header.php'; ?>
<?php
require 'db/config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to book a token.'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $animal_type = $_POST['animal_type'];
    $problem = $_POST['problem'];
    $visit_date = $_POST['visit_date'];
    
    // Simple logic to generate token number: Count tokens for this doctor on this date + 1
    // Lock table or transaction would be better for high concurrency, but fine for simple projects
    $date_safe = $conn->real_escape_string($visit_date);
    $doc_safe = (int)$doctor_id;
    
    $result = $conn->query("SELECT MAX(token_number) as last_token FROM tokens WHERE doctor_id = $doc_safe AND visit_date = '$date_safe'");
    $row = $result->fetch_assoc();
    $token_number = ($row['last_token']) ? $row['last_token'] + 1 : 1;
    
    // Estimate waiting time (approx 15 mins per token)
    // 1 -> 0 mins wait (start time), 2 -> 15 mins wait...
    // Simply showing 15 mins * (token - 1)
    
    // Insert token
    $stmt = $conn->prepare("INSERT INTO tokens (user_id, doctor_id, animal_type, problem, token_number, visit_date, status) VALUES (?, ?, ?, ?, ?, ?, 'Waiting')");
    $stmt->bind_param("iissis", $user_id, $doctor_id, $animal_type, $problem, $token_number, $visit_date);
    
    if ($stmt->execute()) {
        $msg_text = "Token Booked Successfully! Your Token Number is <strong>$token_number</strong>.";
        $message = '<div class="alert alert-success alert-dismissible fade show">'.$msg_text.' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $stmt->error . '</div>';
    }
    $stmt->close();
}

// Fetch Doctors for dropdown
$doctors = $conn->query("SELECT * FROM doctors WHERE availability='Available'");
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-notes-medical"></i> Book an Appointment Token</h4>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Doctor <span class="text-danger">*</span></label>
                            <select name="doctor_id" class="form-select" required>
                                <option value="">-- Choose Doctor --</option>
                                <?php if($doctors && $doctors->num_rows > 0): ?>
                                    <?php while($doc = $doctors->fetch_assoc()): ?>
                                        <option value="<?php echo $doc['doctor_id']; ?>">
                                            <?php echo htmlspecialchars($doc['name']) . " (" . htmlspecialchars($doc['specialization']) . ")"; ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Visit Date <span class="text-danger">*</span></label>
                            <input type="date" name="visit_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Animal Type <span class="text-danger">*</span></label>
                            <select name="animal_type" class="form-select" required>
                                <option value="Dog">Dog</option>
                                <option value="Cat">Cat</option>
                                <option value="Cow">Cow</option>
                                <option value="Goat">Goat</option>
                                <option value="Bird">Bird</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Problem / Symptom</label>
                            <input type="text" name="problem" class="form-control" placeholder="e.g. Fever, Injury..." required>
                        </div>
                    </div>
        
                    <div class="alert alert-light border small text-muted">
                        <i class="fas fa-info-circle"></i> Token number will be generated automatically based on availability.
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Generate Token</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
