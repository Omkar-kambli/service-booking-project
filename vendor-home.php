<?php
// vendor-home.php
$vendor_id = $_SESSION['id'];

// Total Services
$totalServices = $conn->query("SELECT COUNT(*) AS total FROM services WHERE vendor_id = $vendor_id")->fetch_assoc()['total'];

// Pending Bookings
$pendingBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE vendor_id = $vendor_id AND status='Pending'")->fetch_assoc()['total'];

// Completed Bookings
$completedBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE vendor_id = $vendor_id AND status='Completed'")->fetch_assoc()['total'];

// Feedback Count
$feedbackCount = $conn->query("
    SELECT COUNT(*) AS total
    FROM feedback f
    JOIN services s ON s.id = f.service_id
    WHERE s.vendor_id = $vendor_id
")->fetch_assoc()['total'];

?>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card text-white bg-primary">
      <div class="card-body">
        <h5 class="card-title">Total Services</h5>
        <h3><?= $totalServices ?></h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-warning">
      <div class="card-body">
        <h5 class="card-title">Pending Bookings</h5>
        <h3><?= $pendingBookings ?></h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-success">
      <div class="card-body">
        <h5 class="card-title">Completed Bookings</h5>
        <h3><?= $completedBookings ?></h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-info">
      <div class="card-body">
        <h5 class="card-title">Feedback</h5>
        <h3><?= $feedbackCount ?></h3>
      </div>
    </div>
  </div>
</div>
