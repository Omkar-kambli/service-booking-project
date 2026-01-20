<?php


$message = "";

// Handle approve or reject action
if (isset($_GET['action'], $_GET['service_id'])) {
    $service_id = intval($_GET['service_id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $sql = "UPDATE services SET status = 1 WHERE id = ?";
    } elseif ($action === 'reject') {
        $sql = "UPDATE services SET status = 2 WHERE id = ?";
    } else {
        $sql = "";
    }

    if ($sql) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $service_id);
        if ($stmt->execute()) {
            $message = "Service " . htmlspecialchars($action) . "d successfully.";
        } else {
            $message = "Error updating service: " . $stmt->error;
        }
    }
}


$sql = "SELECT s.id, s.service_name, s.description, s.price, s.duration, s.image, s.created_at,
        v.name AS vendor_name, c.category_name
        FROM services s
        JOIN vendors v ON s.vendor_id = v.id
        JOIN service_categories c ON s.category_id = c.id
        WHERE s.status = 0
        ORDER BY s.created_at DESC";

$result = $conn->query($sql);
?>

<div class="container">
    <h3>Manage Vendor Service Requests</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Category</th>
                    <th>Vendor</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Image</th>
                    <th>Requested On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($service = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($service['service_name']) ?></td>
                        <td><?= htmlspecialchars($service['category_name']) ?></td>
                        <td><?= htmlspecialchars($service['vendor_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($service['description'])) ?></td>
                        <td><?= number_format($service['price'], 2) ?></td>
                        <td><?= htmlspecialchars($service['duration']) ?></td>
                        <td>
                            <?php if ($service['image'] && file_exists("assets/" . $service['image'])): ?>
                                <img src="assets/<?= htmlspecialchars($service['image']) ?>" alt="Service Image" style="max-width: 100px;">
                            <?php else: ?>
                                No image
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($service['created_at']) ?></td>
                        <td>
                            <a href="?page=manage_vendor_service_requests&action=approve&service_id=<?= $service['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Approve this service?')">Approve</a>
                            <a href="?page=manage_vendor_service_requests&action=reject&service_id=<?= $service['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this service?')">Reject</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pending vendor service requests found.</p>
    <?php endif; ?>
</div>
