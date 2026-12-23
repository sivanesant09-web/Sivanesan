<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../db/config.php';

$message = "";

// Handle Add/Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $timing = $_POST['timing'];
    $availability = $_POST['availability'];
    
    // Check if Edit or Add
    if (!empty($_POST['doctor_id'])) {
        // Update
        $id = (int)$_POST['doctor_id'];
        $stmt = $conn->prepare("UPDATE doctors SET name=?, specialization=?, qualification=?, timing=?, availability=? WHERE doctor_id=?");
        $stmt->bind_param("sssssi", $name, $specialization, $qualification, $timing, $availability, $id);
        if ($stmt->execute()) $message = "Doctor updated successfully!";
    } else {
        // Add
        $stmt = $conn->prepare("INSERT INTO doctors (name, specialization, qualification, timing, availability) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $specialization, $qualification, $timing, $availability);
        if ($stmt->execute()) $message = "Doctor added successfully!";
    }
}

// Handle Delete (optional, usually we just set availablity to 'On Leave' or soft delete, sticking to simple delete here)
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM doctors WHERE doctor_id=$id");
    header("Location: manage_doctors.php");
    exit;
}

$doctors = $conn->query("SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Doctors</h2>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        
        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Add / Edit Doctor</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="doctor_id" id="doctor_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization" id="specialization" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Qualification</label>
                            <input type="text" name="qualification" id="qualification" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Timing</label>
                            <input type="text" name="timing" id="timing" class="form-control" placeholder="e.g. 9 AM - 2 PM">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Availability</label>
                            <select name="availability" id="availability" class="form-select">
                                <option value="Available">Available</option>
                                <option value="On Leave">On Leave</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">Save Doctor</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">Clear</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Doctor List</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Specialization</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $doctors->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['doctor_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                <td><?php echo $row['availability']; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick='editDoctor(<?php echo json_encode($row); ?>)'>Edit</button>
                                    <a href="manage_doctors.php?delete_id=<?php echo $row['doctor_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this doctor?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function editDoctor(data) {
            document.getElementById('doctor_id').value = data.doctor_id;
            document.getElementById('name').value = data.name;
            document.getElementById('specialization').value = data.specialization;
            document.getElementById('qualification').value = data.qualification;
            document.getElementById('timing').value = data.timing;
            document.getElementById('availability').value = data.availability;
            window.scrollTo(0, 0);
        }
        function resetForm() {
            document.querySelector('form').reset();
            document.getElementById('doctor_id').value = '';
        }
    </script>
</body>
</html>
