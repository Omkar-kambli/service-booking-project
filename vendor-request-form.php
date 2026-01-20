<?php
session_start();
include 'include/db.php';



$vendor_id = $_SESSION['id'];

// Check if request already exists
$query = mysqli_query($conn, "SELECT status FROM vendor_requests WHERE vendor_id = '$vendor_id' LIMIT 1");
$request = mysqli_fetch_assoc($query);

// Handle form submission only if no request yet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$request) {
    $business_name = mysqli_real_escape_string($conn, $_POST['business_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    mysqli_query($conn, "INSERT INTO vendor_requests (vendor_id, business_name, contact, status)
                         VALUES ($vendor_id, '$business_name', '$contact', 'Pending')");

    $request = ['status' => 'Pending'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vendor Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Vendor Request</h3>

    <?php if ($request): ?>
        <?php if ($request['status'] === 'Pending'): ?>
            <div class="alert alert-info">✅ Your request has been submitted and is pending approval.</div>
        <?php elseif ($request['status'] === 'Approved'): header( 'Location: v-dashboard.php'); ?>
            <div class="alert alert-success">🎉 Your vendor request has been approved! You can now access vendor features.</div>
        <?php elseif ($request['status'] === 'Rejected'): ?>
            <div class="alert alert-danger">❌ Your request was rejected. Please contact support.</div>
        <?php endif; ?>
    <?php else: ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Business Name</label>
                <input type="text" name="business_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" name="contact" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
