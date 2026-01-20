s<?php
include 'include/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = $_POST['category_name'] ?? '';
    $icon = $_POST['icon'] ?? '';

    if ($category_name) {
        $stmt = $conn->prepare("INSERT INTO categories (category_name, icon, status, created_at) VALUES (?, ?, 1, NOW())");
        $stmt->bind_param("ss", $category_name, $icon);
        $stmt->execute();
        header("Location: admin-dashboard.php?page=manage_categories");
        exit;
    } else {
        $error = "Category name is required.";
    }
}
?>

<div class="container my-4">
  <h4>Add New Category</h4>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
      <input type="text" name="category_name" id="category_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="icon" class="form-label">Icon (Filename or class)</label>
      <input type="text" name="icon" id="icon" class="form-control" placeholder="e.g., assets/icons/cleaning.png or fa fa-icon">
      <small class="form-text text-muted">Optional: icon filename or font-awesome class</small>
    </div>

    <button type="submit" class="btn btn-primary">Add Category</button>
    <a href="admin-dashboard.php?page=manage_categories" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
