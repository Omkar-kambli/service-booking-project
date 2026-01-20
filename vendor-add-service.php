
<?php
$vendor_id = $_SESSION['id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'];
    $service_name = $_POST['service_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $status = $_POST['status']; 

    $image_name = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "assets/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $message = "Error uploading image.";
        }
    }

    if (empty($message)) {
        $sql = "INSERT INTO services (vendor_id, category_id, service_name, description, price, duration, image, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissdssi", $vendor_id, $category_id, $service_name, $description, $price, $duration, $image_name, $status);

        if ($stmt->execute()) {
            $message = "Service request sent waiting for admin approval.";
        
        } else {
            $message = "Error: " . $stmt->error;
        }
    }
}
?>

<div class="container">
    
    <?php if (!empty($message)): ?>
        <div class="alert <?= (strpos($message, 'Error') === 0) ? 'alert-danger' : 'alert-success' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <!-- Category -->
        <div>
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                <?php
                $cat_sql = "SELECT id, category_name FROM service_categories";
                $cat_result = $conn->query($cat_sql);
                while ($row = $cat_result->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['category_name']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Service Name -->
        <div class="mb-3">
            <label class="form-label">Service Name</label>
            <input type="text" name="service_name" class="form-control" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <!-- Duration -->
        <div class="mb-3">
            <label class="form-label">Duration</label>
            <input type="text" name="duration" class="form-control" placeholder="e.g., 2 hours" required>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">Add Service</button>
        <a href="vendor-services.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
