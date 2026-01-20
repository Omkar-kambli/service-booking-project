<?php
if (!isset($_SESSION['id'])) {
    echo "<p>Please login to leave feedback.</p>";
    exit;
}

$customer_id = $_SESSION['id'];


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $booking_id = intval($_POST['booking_id']);
    $service_id = intval($_POST['service_id']);
    $rating     = intval($_POST['rating']);
    $review     = trim($_POST['review']);

    if ($rating >= 1 && $rating <= 5 && !empty($review)) {
        $stmt = $conn->prepare("INSERT INTO feedback (booking_id, customer_id, service_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiss", $booking_id, $customer_id, $service_id, $rating, $review);

        if ($stmt->execute()) {
            echo '<div class="alert alert-success">Thank you for your feedback!</div>';
        } else {
            echo '<div class="alert alert-danger">Error submitting feedback. Please try again.</div>';
        }
        $stmt->close();
    } else {
        echo '<div class="alert alert-warning">Please provide a valid rating and review.</div>';
    }
}


$sql = "SELECT b.id AS booking_id, s.id AS service_id, s.service_name
        FROM bookings b
        JOIN services s ON b.service_id = s.id
        LEFT JOIN feedback f ON f.booking_id = b.id
        WHERE b.customer_id = ?
          AND b.status = 'Completed'
          AND f.id IS NULL";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h4 class="mb-4">Leave Feedback</h4>

<?php if ($result->num_rows > 0): ?>
<form method="POST" action="">
    <div class="mb-3">
        <label for="booking_id" class="form-label">Select Booking</label>
        <select name="booking_id" id="booking_id" class="form-select" required onchange="updateServiceId(this)">
            <option value="">-- Select Booking --</option>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?= $row['booking_id'] ?>" data-service-id="<?= $row['service_id'] ?>">
                    <?= htmlspecialchars($row['service_name']) ?> 
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <input type="hidden" name="service_id" id="service_id">

    <div class="mb-3">
        <label for="rating" class="form-label">Rating (1-5)</label>
        <select name="rating" id="rating" class="form-select" required>
            <option value="5">5 - Excellent</option>
            <option value="4">4 - Good</option>
            <option value="3">3 - Okay</option>
            <option value="2">2 - Poor</option>
            <option value="1">1 - Terrible</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="review" class="form-label">Review</label>
        <textarea name="review" id="review" class="form-control" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Submit Feedback</button>
</form>

<script>
    function updateServiceId(select) {
        let serviceId = select.options[select.selectedIndex].getAttribute('data-service-id');
        document.getElementById('service_id').value = serviceId;
    }
</script>

<?php else: ?>
    <p>No completed bookings available for feedback.</p>
<?php endif; ?>
