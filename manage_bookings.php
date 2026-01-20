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
                    <td><?= $row['status'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
