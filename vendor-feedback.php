<?php

// Ensure vendor is logged in
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'vendor') {
    header("Location: ../login.php");
    exit();
}

$vendor_id = $_SESSION['id'];

$sql = "SELECT 
            f.rating,
            f.comment,
            f.created_at,
            c.name AS customer_name,
            s.service_name
        FROM feedback f
        JOIN services s ON f.service_id = s.id
        JOIN customers c ON f.customer_id = c.id
        WHERE s.vendor_id = ?
        ORDER BY f.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Customer Feedback</h2>

<?php if ($result->num_rows > 0): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Service</th>
            <th>Customer</th>
            <th>Rating</th>
            <th>Comment</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['service_name']); ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo $row['rating']; ?> ⭐</td>
            <td><?php echo htmlspecialchars($row['comment']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p>No feedback available.</p>
<?php endif; ?>


