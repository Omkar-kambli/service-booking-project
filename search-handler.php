<?php
include 'include/db.php';

if (isset($_POST['query'])) {
    $search = "%" . trim($_POST['query']) . "%";

    $sql= " SELECT id , service_name, image 
              FROM services 
              WHERE service_name LIKE ?
              LIMIT 5";


    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
?>
            <a href="service-details.php?service_id=<?= $row['id'] ?>" class="text-decoration-none">
                <div class="d-flex align-items-center p-2 border-bottom search-result-item">
                    <img src="assets/<?= htmlspecialchars($row['image']) ?>" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                    <div class="fw-semibold text-dark"><?= htmlspecialchars($row['service_name']) ?></div>
                </div>
            </a>
<?php
        }
    } else {
        echo '<div class="p-2 text-muted">No services found.</div>';
    }

    $stmt->close();
}
?>
