<?php

if (!isset($_SESSION['id'])) {
    header("Location: vendor-login.php");
    exit();
}

$vendor_id = $_SESSION['id'];


$categories = [];
$cat_sql = "SELECT id, category_name FROM service_categories";
$cat_result = $conn->query($cat_sql);
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}


if (isset($_GET['id'])) {
    $service_id = intval($_GET['id']);
    $sql = "SELECT * FROM services WHERE id = ? AND vendor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $service_id, $vendor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();

    if (!$service) {
        die("Service not found or you don't have permission to edit it.");
    }
} else {
    die("No service ID specified.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_name = trim($_POST['service_name']);
    $description  = trim($_POST['description']);
    $price        = floatval($_POST['price']);
    $category_id  = intval($_POST['category_id']); 
    $duration     = trim($_POST['duration']);
    $status       = trim($_POST['status']);

    
    $image_path = $service['image'];
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/services/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        } else {
            echo "<p style='color:red;'>Image upload failed. Please try again.</p>";
        }
    }

    
    $update_sql = "UPDATE services 
                   SET service_name=?, description=?, price=?, category_id=?, image=?, duration=?, status=? 
                   WHERE id=? AND vendor_id=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param(
        "ssdisssii",
        $service_name,
        $description,
        $price,
        $category_id,
        $image_path,
        $duration,
        $status,
        $service_id,
        $vendor_id
    );

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Service updated successfully.</p>";
    } else {
        echo "<p style='color:red;'>Error updating service: " . $conn->error . "</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-2">
        <label>Service Name</label>
        <input type="text" name="service_name" class="form-control" value="<?php echo htmlspecialchars($service['service_name']); ?>" required>
    </div>

    <div class="mb-2">
        <label>Description</label>
        <textarea name="description" class="form-control" required><?php echo htmlspecialchars($service['description']); ?></textarea>
    </div>

    <div class="mb-2">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($service['price']); ?>" required>
    </div>

    <div class="mb-2">
        <label>Category</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if($service['category_id'] == $cat['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-2">
        <label>Duration</label>
        <input type="text" name="duration" class="form-control" value="<?php echo htmlspecialchars($service['duration']); ?>" required>
    </div>

    <div class="mb-2">
        <label>Status</label>
        <select name="status" class="form-select" required>
            <option value="active" <?php if($service['status'] == 'active') echo 'selected'; ?>>Active</option>
            <option value="inactive" <?php if($service['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Image</label><br>
        <img src="assets/<?php echo htmlspecialchars($service['image']); ?>" width="100" alt="Service Image"><br><br>
        <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update Service</button>
    <a href="vendor-services.php" class="btn btn-secondary">Cancel</a>
</form>
