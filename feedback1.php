<?php


$sql = "SELECT 
            f.id,
            f.rating,
            f.comment,
            f.created_at,
            s.service_name,
            c.name AS customer_name
        FROM feedback f
        INNER JOIN services s ON f.service_id = s.id
        INNER JOIN customers c ON f.customer_id = c.id
        ORDER BY f.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <h3 class="mb-4">Customer Feedback</h3>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Service</th>
                <th>Customer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                $count = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$count}</td>
                            <td>" . htmlspecialchars($row['service_name']) . "</td>
                            <td>" . htmlspecialchars($row['customer_name']) . "</td>
                            <td>" . htmlspecialchars($row['rating']) . " / 5</td>
                            <td>" . htmlspecialchars($row['comment']) . "</td>
                            <td>" . date('d M Y, h:i A', strtotime($row['created_at'])) . "</td>
                          </tr>";
                    $count++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center text-muted'>No feedback found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
