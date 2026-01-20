<?php
include 'include/db.php';

$message = ""; 

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $query = "UPDATE vendor_requests SET status = 'Approved' WHERE id = $id";
    } elseif ($action === 'reject') {
        $query = "UPDATE vendor_requests SET status = 'Rejected' WHERE id = $id";
    }

    if (mysqli_query($conn, $query)) {
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        ✅ Vendor request has been ' . ucfirst($action) . ' successfully.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ❌ Error: ' . mysqli_error($conn) . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
    }
}

$sql = "SELECT vr.id, vr.vendor_id, vr.business_name, vr.contact, vr.status, vr.created_at, v.name
        FROM vendor_requests vr
        JOIN vendors v ON vr.vendor_id = v.id
        ORDER BY vr.id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<div class="container ">
    <h3>Manage Vendor Requests</h3>

    
    <?php if (!empty($message)) echo $message; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Vendor Name</th>
                <th>Business Name</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Requested On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['business_name']) ?></td>
                    <td><?= htmlspecialchars($row['contact']) ?></td>
                    <td>
                        <?php if ($row['status'] === 'Pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php elseif ($row['status'] === 'Approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <?php if ($row['status'] === 'Pending'): ?>
                            <a href="manage_vendor_requests.php?action=approve&id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                            <a href="manage_vendor_requests.php?action=reject&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                        <?php else: ?>
                            <em>No actions</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
