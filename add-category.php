<?php

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name'] ?? '');

    $icon = ""; 

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "assets/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir,0777 , true);
        }
        $icon = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $icon;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $error = "Error uploading image.";
        }
    }

    if (!$error && $category_name) {
        $stmt = $conn->prepare("INSERT INTO service_categories (category_name, icon, status, created_at) VALUES (?, ?, 1, NOW())");
        $stmt->bind_param("ss", $category_name, $icon);
        if ($stmt->execute()) {
            echo "succesfully added";
            exit;
        } else {
            $error = "Database error: " . $conn->error;
        }
    } elseif (!$category_name) {
        $error = "Category name is required.";
    }
}
?>

<div class="container my-4">
  <h4>Add New Category</h4>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
      <input
        type="text"
        name="category_name"
        id="category_name"
        class="form-control"
        required
        value="<?= htmlspecialchars($_POST['category_name'] ?? '') ?>"
      >
    </div>

    <div class="mb-3">
      <label for="image" class="form-label">Category Icon (Image)</label>
      <input type="file" name="image" id="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
      <small class="form-text text-muted">Allowed types: jpg, jpeg, png, gif</small>
    </div>

    <button type="submit" class="btn btn-primary">Add Category</button>
    <a href="admin-dashboard.php?page=manage_categories" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
