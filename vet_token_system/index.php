<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<div class="p-5 mb-4 bg-light rounded-3 shadow-sm text-center" style="background: linear-gradient(135deg, #e0f7fa 0%, #ffffff 100%);">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold text-primary">Veterinary Hospital Token Booking</h1>
        <p class="col-md-8 fs-4 mx-auto text-muted">Quality care for your pets and livestock. Book OPD tokens online and avoid waiting in long queues.</p>
        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="book_token.php" class="btn btn-primary btn-lg px-4 gap-3"><i class="fas fa-calendar-check"></i> Book Token</a>
            <a href="token_status.php" class="btn btn-outline-secondary btn-lg px-4"><i class="fas fa-clock"></i> Check Queue</a>
            <a href="emergency.php" class="btn btn-danger btn-lg px-4"><i class="fas fa-phone-alt"></i> Emergency</a>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="row align-items-md-stretch">
    <div class="col-md-6 mb-4">
        <div class="h-100 p-5 text-white bg-success rounded-3 shadow">
            <h2><i class="fas fa-user-md"></i> Expert Doctors</h2>
            <p>Our team of experienced veterinarians is available to treat all kinds of animals including dogs, cats, cows, goats, and birds.</p>
            <a href="doctors.php" class="btn btn-outline-light">View Doctors</a>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="h-100 p-5 bg-warning border rounded-3 shadow">
            <h2><i class="fas fa-bullhorn"></i> Today's Updates</h2>
            <ul class="list-unstyled mt-3">
                <li><i class="fas fa-check-circle text-success"></i> Dr. Smith is available (9 AM - 1 PM)</li>
                <li><i class="fas fa-check-circle text-success"></i> General OP is Open</li>
                <li><i class="fas fa-exclamation-circle text-danger"></i> Emergency services 24/7</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
