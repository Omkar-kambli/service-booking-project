<?php
session_start();
include 'include/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'user') {
        ?>
         <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Booking Error</title>
            <!-- Bootstrap CSS -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light">
            <div class="container mt-5">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Access Denied!</strong> Only customers can make a booking.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                

            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>
        <?php
        die();
    }

    $customer_id    = $_SESSION['id'];
    $service_id     = $_POST['service_id'];
    $booking_date   = $_POST['datetime'];
    $contact_number = $_POST['contact'];
    $address        = $_POST['address'];
    $status         = "Pending";


    $vendorStmt = $conn->prepare("SELECT vendor_id FROM services WHERE id = ?");
    $vendorStmt->bind_param("i", $service_id);
    $vendorStmt->execute();
    $vendorResult = $vendorStmt->get_result();

    if ($vendorResult->num_rows > 0) {
        $vendorRow = $vendorResult->fetch_assoc();
        $vendor_id = $vendorRow['vendor_id'];

        
        $stmt = $conn->prepare("INSERT INTO bookings 
            (customer_id, service_id, vendor_id, booking_date, status, created_at, contact_number, address)
            VALUES (?, ?, ?, ?, ?, NOW(), ?, ?)");

        $stmt->bind_param("iiissss", 
            $customer_id, 
            $service_id, 
            $vendor_id, 
            $booking_date, 
            $status, 
            $contact_number, 
            $address
        );

        if ($stmt->execute()) {
            echo "<script>alert('Booking confirmed!'); window.location.href = 'c-dashboard.php?page=my-booking.php';</script>";
        } else {
            echo "Error inserting booking: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Service not found.";
    }

    $vendorStmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
