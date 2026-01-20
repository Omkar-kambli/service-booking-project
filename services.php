<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php include 'include/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Customer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      box-sizing: border-box;
    }
      body {
      background-color: #E6EEF4;
    }
       .navbar {
      position: sticky;
      top: 0;
      z-index: 9999;
      transition: top 0.4s ease;
    }
    .navbar.nav-hidden {
      top: -100px;
    }
        footer {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
}
.footer {
  background-color: #2c1a36;
}
.footer .footer-link {
  color: #ccc;
  text-decoration: none;
  transition: color 0.3s ease;
}
.footer .footer-link:hover {
  color: #fff;
}
.service-card {
    background-color:  #F8F9FA;
   border-radius: 16px;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.service-card i {
  font-size: 48px;
  color: #007bff;
  margin-bottom: 16px;
}

.service-card h5 {
  font-weight: 600;
  font-size: 20px;
  margin-bottom: 8px;
}

.service-card .vendor-name {
  font-size: 14px;
  color: #6c757d;
  margin-bottom: 12px;
}

.service-card .btn {
  border-radius: 30px;
  padding: 6px 18px;
  font-weight: 500;
}

  </style>
</head>
  <body class="d-flex flex-column min-vh-100">

  <!--top section-->
   <section class="py-5 text-center" style="background-color: #023e7d; margin-top: 100px;">
      <div class="container">
        <h2 class="text-white fw-bold mb-3" data-aos="fade-up" data-aos-delay="100">
          Explore Our Services
        </h2>
        <p class="text-light mb-0" data-aos="fade-up" data-aos-delay="200">
          Find services that match your needs – from home repairs to personal care, all in one place.
        </p>
      </div>
    </section>
 <!--top section-->


<!--services grid-->
  <?php
include 'include/db.php';

$category_name = "All Services";


include 'include/db.php';

$category_name = "All Services";


if (isset($_GET['category_id'])) {
    $category_id = $_GET['category_id'];

    $query = "SELECT s.*, v.name AS vendor_name, c.category_name 
              FROM services s
              JOIN vendors v ON s.vendor_id = v.id
              JOIN service_categories c ON s.category_id = c.id
              WHERE s.category_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $category_name = $row['category_name'];
        $result->data_seek(0); 
    }

// 2️⃣ Case: Search query
} elseif (isset($_GET['query'])) {
    $searchTerm = trim($_GET['query']);

    if ($searchTerm === '') {
        echo "<h4 class='text-center mt-5 text-danger'>No search keyword provided.</h4>";
        exit;
    }

    $searchWildcard = "%" . $searchTerm . "%";

    $query = "SELECT s.*, v.name AS vendor_name, c.category_name 
              FROM services s
              JOIN vendors v ON s.vendor_id = v.id
              JOIN service_categories c ON s.category_id = c.id
              WHERE s.service_name LIKE ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $searchWildcard);
    $stmt->execute();
    $result = $stmt->get_result();

// 3️⃣ Case: Default view (all services)
} else {
    $query = "SELECT s.*, v.name AS vendor_name, c.category_name 
              FROM services s
              JOIN vendors v ON s.vendor_id = v.id
              JOIN service_categories c ON s.category_id = c.id
              LIMIT 6";
    
    $result = $conn->query($query);
}


?>

<!-- 🔹 Services Display Section -->
<section class="py-5" style="; margin-top: 100px;">
  <div class="container">
    <h2 class="text-center fw-bold mb-5" data-aos="fade-up"><?= htmlspecialchars($category_name) ?></h2>
    <div class="row">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="col-md-4 mb-4" data-aos="fade-up">
            <div class="card service-card text-center border-1 shadow h-100 p-4 rounded-4">
              <div class="mb-3">
                <img src="assets/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['service_name']) ?>" class="img-fluid mb-3" style="max-height: 100px; object-fit: contain;">
              </div>
              <h5 class="fw-bold"><?= htmlspecialchars($row['service_name']) ?></h5>
              <p class="text-muted mb-1">Category: <?= htmlspecialchars($row['category_name']) ?></p>
              <p class="text-muted small mb-2">By: <?= htmlspecialchars($row['vendor_name']) ?></p>
             
              <a href="service-details.php?service_id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Book Now</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p class="text-muted">No services found for this category.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<!--services grid ends-->

 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

  <script>
    let lastScrollY = window.scrollY;
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
      if (window.scrollY > lastScrollY) {
        navbar.classList.add('nav-hidden');
      } else {
        navbar.classList.remove('nav-hidden');
      }
      lastScrollY = window.scrollY;
    });
  </script>
  <script>
  document.addEventListener("DOMContentLoaded", function () {
    AOS.init({
      duration: 1000,
      once: true,
      easing: 'ease-in-out'
    });
  });
</script>

 <?php include 'include/footer.php'; ?>
</body>
</html>