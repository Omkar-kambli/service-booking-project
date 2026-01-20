<?php
session_start();
include 'include/db.php';
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $service_id = $_GET['id'];
    $vendor_id = $_SESSION['id'];


    $check_sql = "SELECT image FROM services WHERE id = ? AND vendor_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $service_id, $vendor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();

    if ($service) {
        
        $delete_sql = "DELETE FROM services WHERE id = ? AND vendor_id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("ii", $service_id, $vendor_id);

        if ($stmt->execute()) {
            
            if (!empty($service['image']) && file_exists($service['image'])) {
                unlink($service['image']);
            }

            echo "<div class='alert alert-success'>Service deleted successfully.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error deleting service.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Service not found or unauthorized.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Invalid request.</div>";
}
?>
