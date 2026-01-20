<?php


$vendor_id = $_SESSION['id'];

// Handle actions: Confirm, Complete, Reject, Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if (in_array($action, ['Confirmed', 'Completed', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ? AND vendor_id = ?");
        $stmt->bind_param("sii", $action, $booking_id, $vendor_id);
        $stmt->execute();
    } elseif ($action === 'Delete') {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND vendor_id = ?");
        $stmt->bind_param("ii", $booking_id, $vendor_id);
        $stmt->execute();
        
    }
}

// Fetch all bookings for this vendor
$query = "
    SELECT b.*, c.name AS customer_name, s.service_name 
    FROM bookings b
    JOIN customers c ON b.customer_id = c.id
    JOIN services s ON b.service_id = s.id
    WHERE b.vendor_id = ?
    ORDER BY b.booking_date DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
?>




<div class="container">


  <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Service</th>
            <th>Date & Time</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['customer_name']) ?></td>
              <td><?= htmlspecialchars($row['service_name']) ?></td>
              <td><?= date("d M Y, h:i A", strtotime($row['booking_date'])) ?></td>
              <td>
                <span class="badge bg-<?= 
                    $row['status'] === 'Pending' ? 'warning' : 
                    ($row['status'] === 'Confirmed' ? 'primary' : 
                    ($row['status'] === 'Completed' ? 'success' : 
                    ($row['status'] === 'Rejected' ? 'danger' : 'secondary'))) ?>">
                  <?= $row['status'] ?>
                </span>
              </td>
              <td>
                <!-- Action Buttons -->
                <?php if ($row['status'] === 'Pending'): ?>
                  <!-- Confirm Button -->
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="Confirmed">
                    <button class="btn btn-sm btn-success">Confirm</button>
                  </form>
                  <!-- Reject Button -->
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="Rejected">
                    <button class="btn btn-sm btn-danger">Reject</button>
                  </form>

                <?php elseif ($row['status'] === 'Confirmed'): ?>
                  <!-- Complete Button -->
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="Completed">
                    <button class="btn btn-sm btn-info">Mark as Completed</button>
                  </form>

                <?php elseif (in_array($row['status'], ['Completed', 'Rejected'])): ?>
                  <!-- Delete Button -->
                  <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="Delete">
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-muted text-center">No bookings found.</p>
  <?php endif; ?>
</div>

