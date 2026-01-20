<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php include 'include/navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Categories</title>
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
      background-color:#E6EEF4;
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
    .category-box {
      transition: all 0.3s ease-in-out;
      background-color: #F8F9FA;
    }
    .category-box:hover {
      background-color: #F8F9FA; 
      transform: translateY(-5px) scale(1.02); 
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); 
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
.icon-circle {
  background: linear-gradient(135deg, #003566, #001d3d);
  width: 65px;
  height: 65px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.how-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
}

.how-card:hover .icon-circle {
  transform: scale(1.1);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.how-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
}
.btnbro{
 transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer; 
}
.btnbro:hover{
  color:#003566;
  transform: translateY(-6px);
}



  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  

  <!-- Start main content area -->
  

    <!-- Top Section -->
    <section class="py-5 text-center" style="background-color: #023e7d; margin-top: 100px; padding-bottom: 50px;">
      <div class="container">
        <h2 class="text-white fw-bold mb-3" data-aos="fade-up" data-aos-delay="100">
          Explore Our Categories
        </h2>
        <p class="text-light mb-0" data-aos="fade-up" data-aos-delay="200">
          Find services that match your needs – from home repairs to personal care, all in one place.
        </p>
      </div>
    </section>

    <!-- Categories Section -->
    <section class="" style ="margin-top:150px;">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3" data-aos="fade-left">
          <h5 class="fw-bold">More Categories</h5>
        </div>
        <div class="row text-center g-3">
          <?php
          $sql = "SELECT * FROM service_categories";
          $result = $conn->query($sql);
          
          if ($result->num_rows > 0) {
            $delay = 0;
            while($row = $result->fetch_assoc()) {
              ?>
              <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                <a href="services.php?category_id=<?= urlencode($row['id']) ?>" class="category-link text-decoration-none mt-1">
                  <div class="category-box p-3 rounded shadow-sm h-100 d-flex flex-column justify-content-center align-items-center">
                    <img src="assets/<?= $row['icon']; ?>" alt="<?= $row['category_name']; ?>" class="img-fluid mb-2 category-icon" style="max-height: 60px;">
                    <h6 class="fw-semibold mb-1" style="font-size: 15px;"><?= $row['category_name']; ?></h6>
                  </div>
                </a>
              </div>
              <?php
              $delay += 150;
            }
          } else {
            echo "<p>No categories found.</p>";
          }
          ?>
        </div>
      </div>
    </section>

  



 <!-- How It Works Section -->
<section class="py-5" style="margin-top: 150px;">
  <div class="container text-center">
    <h2 class="fw-bold mb-5" data-aos="fade-up">How it Works</h2>
    <div class="row g-4 justify-content-center">

      <!-- Step 1 -->
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="how-card p-4 rounded-4  shadow-sm h-100" style="background-color: #F8F9FA ;">
          <div class="icon-circle mb-3 mx-auto">
            <i class="bi bi-grid-3x3-gap-fill fs-3 text-white"></i>
          </div>
          <h6 class="fw-semibold mb-0">Choose a Category</h6>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="how-card p-4 rounded-4 shadow-sm h-100" style="background-color: #F8F9FA ;">
          <div class="icon-circle mb-3 mx-auto">
            <i class="bi bi-wrench-adjustable fs-3 text-white"></i>
          </div>
          <h6 class="fw-semibold mb-0">Select a Service</h6>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="how-card p-4 rounded-4  shadow-sm h-100" style="background-color: #F8F9FA ;">
          <div class="icon-circle mb-3 mx-auto">
            <i class="bi bi-calendar-check fs-3 text-white"></i>
          </div>
          <h6 class="fw-semibold mb-0">Pick a Date &amp; Time</h6>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="400">
        <div class="how-card p-4 rounded-4  shadow-sm h-100" style="background-color: #F8F9FA ;">
          <div class="icon-circle mb-3 mx-auto">
            <i class="bi bi-check2-circle fs-3 text-white"></i>
          </div>
          <h6 class="fw-semibold mb-0">Confirm Booking</h6>
        </div>
      </div>

    </div>
  </div>
</section>

   <!--how tit works ends -->  
<section class="why-choose-us py-5" style ="margin-top:150px;" data-aos="zoom-in" data-aos-delay="100">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Text Content -->
      <div class="col-md-6 mb-4 mb-md-0">
        <h2 class="fw-bold mb-5">Why Choose Us</h2>
        <p class="text-muted mb-2">We simplify your life by connecting you with verified, top-rated professionals in minutes.</p>
        <p class="text-muted mb-2">Instant booking, transparent pricing, and reliable service at your fingertips.</p>
        <p class="text-muted mb-5">Thousands trust us for home, tech, beauty, and repair services.</p>
        <a href="services.php" class="btn btn-success btnbro shadow-sm px-4 py-2 mb-3" style="background-color: #58d3b6; border: none;">BOOK A SERVICE</a>
      </div>

      <!-- Images Content -->
      <div class="col-md-6">
        <div class="row g-2">
          <div class="col-6">
            <div class="position-relative rounded overflow-hidden">
              <img src="assets/trusted-expert.jpg" class="img-fluid rounded" alt="Trusted Experts">
              <span class="position-absolute top-0 end-0 text-white small p-2" style="font-weight: 600;">TRUSTED EXPERTS</span>
            </div>
          </div>
          <div class="col-6">
            <div class="position-relative rounded overflow-hidden">
              <img src="assets/top-rated.jpg" class="img-fluid rounded" alt="Top Rated Results">
              <span class="position-absolute top-0 end-0 text-white small p-2" style="font-weight: 600;">TOP RATED RESULTS</span>
            </div>
          </div>
          <div class="col-6 mt-2">
            <div class="position-relative rounded overflow-hidden">
              <img src="assets/quick-and-easy.jpg" class="img-fluid rounded" alt="Quick & Easy">
              <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 py-1 rounded small fw-bold">QUICK & EASY</span>
            </div>
          </div>
          <div class="col-6 mt-2 d-flex align-items-end justify-content-end">
            <div class="bg-dark text-white p-3 rounded text-center" style="width: 120px;">
              <h4 class="mb-0">4.9 ⭐</h4>
              <small>Avg Rating</small>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


  <!-- Scripts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>AOS.init();</script>
 <?php include 'include/footer.php'; ?>
</body>

</html>
