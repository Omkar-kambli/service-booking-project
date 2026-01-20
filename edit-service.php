<?php

// Check if service ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid service ID.");
}

$service_id = intval($_GET['id']);

// Fetch existing service details
$stmt = $conn->prepare("
    SELECT s.id, s.service_name, s.category_id, s.price, s.duration, s.image, s.description, c.category_name
    FROM services s
    LEFT JOIN service_categories c ON s.category_id = c.id
    WHERE s.id = ?
");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Service not found.");
}

$service = $result->fetch_assoc();

// Fetch all categories for dropdown
$categories = $conn->query("SELECT id, category_name FROM service_categories ORDER BY category_name ASC");

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['service_name']);
    $category = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']);
    $description = trim($_POST['description']);
    $imageName = $service['image'];

    // Handle new image upload (optional)
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "assets/";
        $fileName = basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        // Simple image validation
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imageName = $fileName;
            } else {
                echo "<div class='alert alert-danger'>Image upload failed.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Invalid image format. Only JPG and PNG allowed.</div>";
        }
    }

    // Update query
    $updateStmt = $conn->prepare("
        UPDATE services 
        SET service_name = ?, category_id = ?, price = ?, duration = ?, description = ?, image = ?
        WHERE id = ?
    ");
    $updateStmt->bind_param("sidissi", $name, $category, $price, $duration, $description, $imageName, $service_id);

    if ($updateStmt->execute()) {
        echo "<div class='alert alert-success'>Service updated successfully.</div>";
        // Refresh data
        $service['service_name'] = $name;
        $service['category_id'] = $category;
        $service['price'] = $price;
        $service['duration'] = $duration;
        $service['description'] = $description;
        $service['image'] = $imageName;
    } else {
        echo "<div class='alert alert-danger'>Error updating service.</div>";
    }
}
?>

<div class="container mt-4">
    <h3>Edit Service</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Service Name</label>
            <input type="text" name="service_name" class="form-control" value="<?= htmlspecialchars($service['service_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $service['category_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Price (₹)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($service['price']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Duration (minutes)</label>
            <input type="number" name="duration" class="form-control" value="<?= htmlspecialchars($service['duration']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($service['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label>Image</label><br>
            <?php if (!empty($service['image'])): ?>
                <img src="assets/<?= htmlspecialchars($service['image']) ?>" width="80" height="80" style="object-fit:cover;"><br>
            <?php endif; ?>
            <input type="file" name="image" class="form-control mt-2">
            <small class="text-muted">Leave blank to keep current image</small>
        </div>

        <button type="submit" class="btn btn-success">Update Service</button>
        <a href="a-dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
