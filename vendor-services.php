<?php
if (!isset($_SESSION['id'])) {
    header("Location: vendor-login.php");
    exit;
}

$vendor_id = $_SESSION['id'];

// Fetch vendor's services
$sql = "SELECT id, service_name, price, image FROM services WHERE vendor_id = $vendor_id AND status=1 ORDER BY id DESC ";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>My Services</h4>
    <!-- Add Service Button -->
    <a href="v-dashboard.php?page=add-service" class="btn btn-primary">+ Add Service</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Image</th>
            <th>Service Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="assets/<?= htmlspecialchars($row['image']) ?>" width="60" height="60" style="object-fit:cover;">
                        <?php else: ?>
                            <span class="text-muted">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td>₹<?= number_format($row['price'], 2) ?></td>
                    <td>
                        <!-- Dropdown Actions -->
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Actions
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="v-dashboard.php?page=edit-service&id=<?= $row['id'] ?>">Edit Service</a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="vendor-delete-service.php?id=<?=$row['id'] ?>" 
                                       onclick="return confirm('Are you sure you want to delete this service?')">Delete Service</a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center">No services found</td></tr>
        <?php endif; ?>
    </tbody>
</table>
