<?php

include 'include/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid request.";
    exit;
}

$category_id = intval($_GET['id']);

// Optional: Check if this category is used in any service
$check = $conn->prepare("SELECT COUNT(*) as total FROM services WHERE category_id = ?");
$check->bind_param("i", $category_id);
$check->execute();
$result = $check->get_result();
$row = $result->fetch_assoc();

if ($row['total'] > 0) {
    echo "Cannot delete category: it is used in services.";
    exit;
}

// Delete category
$stmt = $conn->prepare("DELETE FROM service_categories WHERE id = ?");
$stmt->bind_param("i", $category_id);

if ($stmt->execute()) {
    // Redirect back to categories management page
    
    exit;
} else {
    echo "Failed to delete category.";
}
?>
