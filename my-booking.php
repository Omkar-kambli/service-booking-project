<?php
?>
<!doctype html>
<html lang="en">
    <head></head>
  <body>
<h4 class="mb-4">My Bookings</h4>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Service</th>
        <th>Vendor name</th>
        <th>Price</th>
        <th>Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
$customer_id = $_SESSION['id'];

$sql = "SELECT b.*, s.service_name, s.price, v.name AS vendor_name
        FROM bookings b
        JOIN services s ON b.service_id = s.id
        JOIN vendors v ON b.vendor_id = v.id
        WHERE b.customer_id = ? 
        ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0):
  while ($row = $result->fetch_assoc()):
?>
    <tr>
      <td><?= htmlspecialchars($row['service_name']) ?></td>
      <td><?= htmlspecialchars($row['vendor_name']) ?></td>
      <td>₹<?= htmlspecialchars($row['price']) ?></td>
      <td><?= date("d M Y", strtotime($row['booking_date'])) ?></td>
      <td>
        <span class="badge bg-<?= 
              $row['status'] === 'Confirmed' ? 'success' : 
              ($row['status'] === 'Pending' ? 'warning' : 
              ($row['status'] === 'Completed' ? 'primary' : 
              ($row['status'] === 'Rejected' ? 'danger' : 'secondary')))
      ?>">
      <?= htmlspecialchars($row['status']) ?>
       </span>

      </td>
    </tr>
<?php
  endwhile;
else:
  echo "<tr><td colspan='5' class='text-center'>No bookings found.</td></tr>";
endif;
?>

    </tbody>
  </table>
</div>
