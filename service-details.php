<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'include/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(90deg, #F3E2F1, #2D33A0) !important;
      font-family: 'Segoe UI', sans-serif;
    }

    .booking-section {
      margin-top: 100px;
      padding: 50px 0;
    }

    .booking-img {
      width: 100%;
      height: 320px;
      object-fit: contain;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .info-wrapper {
      background: #ffffff;
      color: #333;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .form-wrapper {
      background: linear-gradient(135deg, #606be4ff, #220b67ff);
      color: #ffffff;
      padding: 35px;
      border-radius: 12px;
      height: 100%;
    }

    .form-wrapper h4 {
      font-weight: 600;
    }

    .form-label {
      color: #ffffff;
    }

    .form-control:focus {
      border-color: #66afe9;
      box-shadow: none;
    }

    .btn-custom {
      background-color: #9cd54cff !important;
      color: #b2e966ff;
      font-weight: bold;
      transition: all 0.3s ease !important;
    }

    .btn-custom:hover {
         transform: scale(0.95);
      background-color: #e4e4e4;
      color: #001a35;
    }

    @media (max-width: 768px) {
      .form-wrapper, .info-wrapper {
        margin-top: 30px;
      }
    }
  </style>
</head>
<body>

<?php include 'include/navbar.php'; ?>

<?php
if (isset($_GET['service_id'])) {
    $service_id = $_GET['service_id'];

    
    $query = "SELECT s.service_name, s.description, s.image, s.price, s.duration, 
                     c.category_name, v.name as name,
                     ROUND(AVG(f.rating),1) AS avg_rating,
                     COUNT(f.id) AS review_count
              FROM services s
              JOIN vendors v ON s.vendor_id = v.id
              JOIN service_categories c ON s.category_id = c.id
              LEFT JOIN feedback f ON s.id = f.service_id
              WHERE s.id = ?
              GROUP BY s.id";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<section class="booking-section">
  <div class="container">
    <div class="row">
      <?php if ($result && $row = $result->fetch_assoc()): ?>
        
        <div class="col-lg-6" data-aos="fade-right">
          <div class="info-wrapper">
            <img src="assets/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['service_name']) ?>" class="booking-img mb-4">
            <h3 class="fw-bold mb-1"><?= htmlspecialchars($row['service_name']) ?></h3>

            
            <?php if ($row['avg_rating']): ?>
              <p class="text-warning mb-1">
                ⭐ <?= $row['avg_rating'] ?> / 5 
                <small class="text-muted">(<?= $row['review_count'] ?> reviews)</small>
              </p>
            <?php else: ?>
              <p class="text-muted mb-1">No ratings yet</p>
            <?php endif; ?>

            <p class="text-muted mb-1"><strong>Category:</strong> <?= htmlspecialchars($row['category_name']) ?></p>
            <p class="text-muted mb-1"><strong>Vendors name:</strong> <?= htmlspecialchars($row['name']) ?></p>
            <p class="text-muted mb-1"><strong>Price:</strong> ₹<?= htmlspecialchars($row['price']) ?> | <strong>Duration:</strong> <?= htmlspecialchars($row['duration']) ?> mins</p>
            <p class=""><?= nl2br(htmlspecialchars($row['description'])) ?></p>
          </div>
        </div>

        
        <div class="col-lg-6" data-aos="fade-left">
          <form action="service-details1.php" method="POST">
            <div class="form-wrapper">
              <h4 class="text-center mb-4">Book This Service</h4>

              <input type="hidden" name="service_id" value="<?= $service_id ?>">

              <div class="mb-4">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($_SESSION['name'] ?? '') ?>" required>
              </div>

              <div class="mb-4">
                <label for="datetime" class="form-label">Preferred Date & Time</label>
                <input type="datetime-local" class="form-control" id="datetime" name="datetime" required>
              </div>

              <div class="mb-4">
                <label for="contact" class="form-label">Contact Number</label>
                <input type="tel" class="form-control" id="contact" name="contact" required>
              </div>

              <div class="mb-4">
                <label for="address" class="form-label">Your Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
              </div>
              <?php if (isset($_SESSION['name']) && $_SESSION['role'] === 'user'): ?>
                <button type="submit " class="btn btn-custom w-100 mt-2">Confirm Booking</button>
              <?php else: ?>
                <button type="submit " class="btn btn-custom w-100">Only Customer Can Book</button>
              <?php endif; ?>
            </div>
          </form>
        </div>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-danger text-center">Service not found or invalid ID.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>
</body>
</html>
