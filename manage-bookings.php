<?php


$sql = "SELECT 
            b.id AS booking_id,
            b.booking_date,
            b.status,
            c.name AS customer_name,
            v.name AS vendor_name,
            s.service_name,
            s.price
        FROM bookings b
        INNER JOIN customers c ON b.customer_id = c.id
        INNER JOIN services s ON b.service_id = s.id
        INNER JOIN vendors v ON b.vendor_id = v.id
        ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $sql);

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'], $_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update = "UPDATE bookings SET status='$status' WHERE id=$booking_id";
    mysqli_query($conn, $update);
    
    
    exit;
}
?>

?>
<div class="container">
    <h3 class="mb-4">View & Manage Bookings</h3>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Vendor</th>
                <th>Service</th>
                <th>Price</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['booking_id'] ?></td>
                    <td><?= $row['customer_name'] ?></td>
                    <td><?= $row['vendor_name'] ?></td>
                    <td><?= $row['service_name'] ?></td>
                    <td>₹<?= $row['price'] ?></td>
                    <td><?= $row['booking_date'] ?></td>
                    <td>
                        <form method="POST" action="">
                            <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Confirmed" <?= $row['status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="Rejected" <?= $row['status'] == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="?page=delete_booking&id=<?= $row['booking_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
