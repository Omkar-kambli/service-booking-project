<?php
include 'include/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger m-4'>Invalid category ID.</div>";
    exit;
}

$category_id = intval($_GET['id']);
$error = '';
$success = '';

// Fetch existing category
$query = $conn->prepare("SELECT * FROM service_categories WHERE id = ?");
$query->bind_param("i", $category_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-warning m-4'>Category not found.</div>";
    exit;
}

$category = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name'] ?? '');
    $icon = $category['icon']; // keep current icon

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "assets/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $new_icon = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $new_icon;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $icon = $new_icon;
        } else {
            $error = "Image upload failed.";
        }
    }

    if (!$error && $category_name) {
        $stmt = $conn->prepare("UPDATE service_categories SET category_name = ?, icon = ? WHERE id = ?");
        $stmt->bind_param("ssi", $category_name, $icon, $category_id);
        if ($stmt->execute()) {
            $success = "Category updated successfully.";
            $category['category_name'] = $category_name;
            $category['icon'] = $icon;
        } else {
            $error = "Database update failed.";
        }
    } elseif (!$category_name) {
        $error = "Category name is required.";
    }
}
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Category</h5>
        </div>
        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php elseif ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="category_name" id="category_name" class="form-control"
                           value="<?= htmlspecialchars($category['category_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Category Icon</label><br>
                    <?php if (!empty($category['icon'])): ?>
                        <img src="assets/<?= htmlspecialchars($category['icon']) ?>" class="mb-2 rounded" style="width: 80px; height: 80px; object-fit:cover;"><br>
                    <?php endif; ?>
                    <input type="file" name="image" id="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                    <small class="text-muted">Upload to replace current icon (optional)</small>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Update Category</button>
                    <a href="a-dashboard.php?page=manage_categories" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>
