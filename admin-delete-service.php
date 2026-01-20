<?php

include 'include/db.php'; 


if (isset($_GET['id'])) {
    $service_id = intval($_GET['id']);


    $stmt = $conn->prepare("SELECT image FROM services WHERE id = ?");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();

    if ($service) {
        $imagePath = 'assets/' . $service['image'];

        
        $deleteStmt = $conn->prepare("DELETE FROM services WHERE id = ?");
        $deleteStmt->bind_param("i", $service_id);

        if ($deleteStmt->execute()) {
            
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            $_SESSION['success'] = "Service deleted successfully.";
        } else {
            $_SESSION['error'] = "Error deleting service.";
        }

        $deleteStmt->close();
    } else {
        $_SESSION['error'] = "Service not found.";
    }

    $stmt->close();
}



exit();
?>
