<?php



$catResult = $conn->query("SELECT id, category_name, icon FROM service_categories ORDER BY created_at DESC");


$svcResult = $conn->query(" SELECT s.id, s.service_name, s.price, s.duration, s.image, c.category_name 
    FROM services s 
    LEFT JOIN service_categories c ON s.category_id = c.id
    ORDER BY s.created_at DESC
");
?>

<div class="container my-4">

  <!-- Categories Section -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manage Categories</h4>
    <a href="a-dashboard.php?page=add-category" class="btn btn-primary">+ Add Category</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Icon</th>
        <th>Category Name</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($catResult && $catResult->num_rows > 0): ?>
        <?php while ($cat = $catResult->fetch_assoc()): ?>
          <tr>
            <td><img src="assets/<?= htmlspecialchars($cat['icon']) ?>" style="width:50px; height: 50px;"></td>
            <td><?= htmlspecialchars($cat['category_name']) ?></td>
            <td>
              <div class="dropdown">
                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                  Actions
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="a-dashboard.php?page=edit-category&id=<?= $cat['id'] ?>">Edit</a></li>
                    <a class="dropdown-item text-danger" href="a-dashboard.php?page=admin-delete-category&id=<?= $cat['id'] ?>" onclick="return confirm('Delete this category?')">Delete</a>

                </ul>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="3" class="text-center">No categories found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <hr>

  <!-- Services Section -->
  <div class="d-flex justify-content-between align-items-center mb-3 mt-5">
    <h4>Manage Services</h4>
    
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Image</th>
        <th>Service Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Duration (hours)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($svcResult && $svcResult->num_rows > 0): ?>
        <?php while ($svc = $svcResult->fetch_assoc()): ?>
          <tr>
            <td>
              <?php if (!empty($svc['image'])): ?>
                <img src="assets/<?= htmlspecialchars($svc['image']) ?>" width="60" height="60" style="object-fit:cover;">
              <?php else: ?>
                <span class="text-muted">No image</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($svc['service_name']) ?></td>
            <td><?= htmlspecialchars($svc['category_name']) ?></td>
            <td>₹<?= number_format($svc['price'], 2) ?></td>
            <td><?= intval($svc['duration']) ?></td>
            <td>
              <div class="dropdown">
                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                  Actions
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="a-dashboard.php?page=edit-service&id=<?= $svc['id'] ?>">Edit</a></li>
                  <li><a class="dropdown-item text-danger" href="a-dashboard.php?page=admin-delete-service&id=<?= $svc['id'] ?>" onclick="return confirm('Delete this service?')">Delete</a></li>
                </ul>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">No services found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

</div>
