<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'include/navbar.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Home - Service.net</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- AOS CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

 <style>
    body {
      margin: 0;
      padding: 0;
      background-color:#E9E9EF;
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

    .floating-icons::before {
      content: "";
      position: absolute;
      background-image: url('assets/icons-bg.svg');
      background-repeat: repeat;
      background-size: 120px;
      opacity: 0.07;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      animation: floatBackground 40s linear infinite;
      z-index: 0;
    }

    @keyframes floatBackground {
      0% { background-position: 0 0; }
      100% { background-position: 1000px 1000px; }
    }

    .service-hub {
      background-color: #030742;
      color: white;
      padding: 80px 20px;
      text-align: center;
    }

    .service-hub h2 {
      font-size: 32px;
      font-weight: 600;
      margin-bottom: 16px;
    }

    .service-hub p {
      font-size: 16px;
      margin-bottom: 32px;
      opacity: 0.9;
    }

    .service-hub .btn {
      min-width: 140px;
      padding: 10px 20px;
    }

    .service-hub .btn-outline-light {
      border: 1px solid white;
      color: white;
    }

    .service-hub .btn-outline-light:hover {
      background-color: white;
      color: #030742;
    }

    .btn-light.text-dark:hover {
      background-color: #e4e4e4;
      color: #002B5B;
      transform: scale(1.05);
      transition: all 0.3s ease;
    }

    .btn:hover {
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.6), 0 0 20px rgba(255, 255, 255, 0.4);
      transition: all 0.2s ease-in-out;
    }

    .category-card {
      background: linear-gradient(135deg, #001F4D 0%, #003366 100%);
      border-radius: 16px;
      transition: all 0.4s ease-in-out;
      height: 150px;
      width: 600px;
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 20px;
      box-shadow: 0 5px 15px rgba(0, 31, 77, 0.3);
    }

    .category-card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 15px 30px rgba(0, 31, 77, 0.6);
      background: linear-gradient(135deg, #014182 0%, #001F4D 100%);
    }

    .category-img {
      width: 70px;
      height: 70px;
      object-fit: contain;
      transition: transform 0.4s ease;
    }

    .category-card:hover .category-img {
      transform: scale(1.15);
    }

    .category-card h5 {
      font-size: 20px;
      font-weight: bold;
      color: #fff;
      margin-bottom: 8px;
    }

    .category-link {
      color: #b3c7f9;
      font-size: 14px;
      font-weight: 400;
      position: relative;
      display: inline-block;
      transition: all 0.3s ease-in-out;
    }

    .category-link::after {
      content: "→";
      position: absolute;
      right: -15px;
      opacity: 0;
      transition: all 0.3s ease-in-out;
    }

    .category-card:hover .category-link::after {
      right: -5px;
      opacity: 1;
    }
     .feature-card {
       background-color: #001F4D;
       border-radius: 12px;
       height: 200px;
       transition: all 0.4s ease-in-out;
        box-shadow: 0 4px 10px rgba(0, 31, 77, 0.2);
 }

 .feature-card:hover {
  background-color: #8181A0;
  transform: translateY(-10px) scale(1.05);
  box-shadow: 0 10px 25px rgba(0, 31, 77, 0.5);
 }

 .feature-card i {
  color: #fff;
  transition: transform 0.3s ease-in-out;
 }

 .feature-card:hover i {
  transform: rotate(10deg) scale(1.2);
 }

  .category-box {
  background: rgba(255, 255, 255, 0.15); 
  backdrop-filter: blur(10px);         
  -webkit-backdrop-filter: blur(10px);   
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.3); 
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);  
  transition: all 0.3s ease-in-out;
 }

 .category-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 32px rgba(0, 0, 0, 0.3);  
 }

 .category-icon {
  max-width: 80px;
  height: auto;
  transition: transform 0.3s;
 }

 .category-box:hover .category-icon {
  transform: scale(1.05);
 }

 .category-link {
  color: #007bff;
  font-weight: 500;
  transition: color 0.2s;
 }

 .category-link:hover {
  color: #0056b3;
  text-decoration: underline;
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
 .card-img-container {
        height: 160px;
        overflow: hidden;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }
    .card-img-container img {
        height: 100%;
        width: 100%;
        object-fit: contain;
        transition: transform 0.3s ease-in-out;
    }
    .card-img-container img:hover {
        transform: scale(1.05);
    }

  
    .top-rated .d-flex::-webkit-scrollbar {
        display: none;
    }
    .top-rated .d-flex {
        -ms-overflow-style: none;  
        scrollbar-width: none;     
    }
    .top-rated .card {
        transition: all 0.3s ease-in-out;
    }
    .top-rated .card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
    }

 </style>
</head>

<body><?php 

?>


<!-- 🔹 Banner Section Start -->
<section class="position-relative py-5 " style="background: linear-gradient(90deg, #002B5B 0%, #1E3C72 100%); color: white; " data-aos="fade-right">
  <div class="floating-icons position-absolute w-100 h-100 top-0 start-0"></div>
  <div class="container position-relative">
    <div class="row align-items-center">
      <!-- Left Content -->
      <div class="col-md-6 text-center text-md-start">
        <h1 class="display-5 fw-bold">Book Services<br>at Your Doorstep</h1>
        <p class="lead mt-3 mb-5">Trusted professionals. Affordable rates.</p>
        <div class="d-flex justify-content-center justify-content-md-start gap-3">
          <a href="registration1.php" class="btn btn-primary px-4">Get Started</a>
          <a href="services.php" class="btn btn-outline-light px-4">Browse Services</a>
        </div>
      </div>

      <!-- Right Content -->
      <div class="col-md-6 text-center mt-4 mt-md-0 position-relative" data-aos="fade-left">
        <div class="d-flex justify-content-center align-items-end position-relative" style="height: 360px;">
          <img src="assets/b1.png" alt="Worker" class="img-fluid position-relative" style="max-height: 360px; z-index: 2; margin-right: -200px;" data-aos="zoom-in">
          <img src="assets/b2.png" alt="Cleaner" class="img-fluid position-relative" style="max-height: 360px; z-index: 1;" data-aos="zoom-in">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- 🔹 Banner Section End -->


<!-- 🔹 Service Hub Section Start -->
<section class="service-hub" style="margin-top:150px;" data-aos="fade-up">
  <div class="container">
    <h2>Explore Our Service Hub</h2>
    <p>Discover a variety of services tailored to your interests.</p>
    <div class="d-flex justify-content-center gap-3">
      <a href="about-us.php" class="btn btn-outline-light">Learn More</a>
      <a href="categories.php" class="btn btn-light text-dark">Browse Now</a>
    </div>
  </div>
</section>
<!-- 🔹 Service Hub Section End -->


<!-- 🔹 Popular Categories Section -->
<section class="py-5" style="margin-top:100px; margin-left:50px;" data-aos="fade-up">
  <div class="container">
    <h2 class="mb-4 fw-bold" style="padding-bottom:75px;">Popular Categories</h2>
    <div class="row">
      <?php
      include 'include/db.php'; 
      $query = "SELECT id, category_name, icon FROM service_categories WHERE status = 1 LIMIT 4"; 
      $result = $conn->query($query);

      if ($result->num_rows > 0):
        $delay = 0;
        while ($row = $result->fetch_assoc()):
      ?>
        <div class="col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="<?= $delay; ?>">
          <div class="category-card d-flex align-items-center gap-3 p-3 rounded-4">
            <img src="assets/<?= htmlspecialchars($row['icon']) ?>" alt="<?= htmlspecialchars($row['category_name']) ?>" class="category-img">
            <div>
              <h5 class="mb-1 text-white"><?= htmlspecialchars($row['category_name']) ?></h5>
              <a href="services.php?category_id=<?= urlencode($row['id']) ?>" class="category-link">Shop Now →</a>
            </div>
          </div>
        </div>
      <?php
        $delay += 200; // stagger animation for each card
        endwhile;
      else:
        echo "<p class='text-muted'>No categories available.</p>";
      endif;
      ?>
    </div>
  </div>
</section>
<!-- 🔹 Popular Categories End -->


<!-- card section Section -->
<section class="py-5 " style ="margin-top:100px;">
  <div class="container text-center">
    <h2 class="fw-bold mb-5" data-aos="fade-up">Why Choose Us</h2>
    <div class="row g-4 justify-content-center">

      <?php
      include 'include/db.php'; // DB connection

      $query = "SELECT icon, title, subtitle FROM features WHERE status = 1 LIMIT 4";
      $result = $conn->query($query);
      $delay = 100;

      if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
          <div class="feature-card text-white d-flex flex-column justify-content-center align-items-center p-4 rounded">
            <i class="<?= htmlspecialchars($row['icon']) ?> display-5 mb-3"></i>
            <h5 class="fw-bold"><?= htmlspecialchars($row['title']) ?></h5>
            <p class="mb-0"><?= htmlspecialchars($row['subtitle']) ?></p>
          </div>
        </div>
      <?php
        $delay += 200;
        endwhile;
      else:
        echo "<p class='text-muted'>No features available at the moment.</p>";
      endif;
      ?>

    </div>
  </div>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</section>
<!-- card section Section ends -->


 <section class="promo-section py-3"  style = "margin-top:100px;">
  <div class="container">
    <div class="row">
       <div class="col-md-6" data-aos="zoom-in">
         <img src="assets/promo.png" alt="Promotion Banner" class="img-fluid rounded" data-aos="fade-left">
       </div>
       <div class="col-md-6" data-aos="fade-left">
          <div class="text-white p-5 " style="background-color:#001F4D; height:100%;">
              <p class="text-uppercase small mb-2" style="color:#4da3ff; margin-top:50px;">SALE UP TO 35% OFF</p>
             <h2 class="fw-bold mb-3"  style="margin-top:50px;">HUNDREDS of <br> New Houses prices!</h2>
             <p class="mb-4">It’s more affordable than ever to find a place for you or your family.</p>
             <a href="services.php" class="btn btn-light text-dark px-4 " style="margin-top:20px;">Shop Now →</a>
          </div>

       </div>
    </div>
  </div>
 </section>
 <!-- statice section promotion banner -->


<!--more categories section -->
<section class="my-5" style="margin-top:150px !important;">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-left">
      <h4 class="fw-bold">More categories</h4>
      <a href="categories.php" class="category-link text-decoration-none text-muted small">More here →</a>
    </div>

    <div class="row text-center g-4">
      <?php
      $sql = "SELECT * FROM service_categories LIMIT 3 OFFSET 4";
      $result = $conn->query($sql);
      

      if ($result->num_rows > 0) {
         $delay = 0;
        while($row = $result->fetch_assoc()) {
          ?>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="category-box p-4 rounded shadow-sm  h-100 d-flex flex-column justify-content-center align-items-center">
              <img src="assets/<?= $row['icon']; ?>" alt="<?= $row['category_name']; ?>" class="img-fluid mb-3 category-icon">
              <h6 class="fw-semibold mb-2"><?= $row['category_name']; ?></h6>
              <a href="services.php?category_id=<?= urlencode($row['id']) ?>" class="category-link text-decoration-none mt-2">Shop Now →</a>
            </div>
          </div>
          <?php
           $delay += 200;
        }
      } else {
        echo "<p>No categories found.</p>";
      }
      ?>
    </div>

  </div>
</section>
<!--more categories section ends-->


<!--most rated services-->
<?php
$sql = "SELECT 
        s.id,
        s.service_name,
        s.description,
        s.price,
        s.image,
        v.name AS vendor_name,
        AVG(f.rating) AS avg_rating
    FROM services s
    INNER JOIN vendors v ON s.vendor_id = v.id
    LEFT JOIN feedback f ON s.id = f.service_id
    GROUP BY s.id
    ORDER BY avg_rating DESC
    LIMIT 15";

$result = $conn->query($sql);
?>

<section class="top-rated my-5" style="margin-top:150px !important; ">
    <div class="container">
        <h2 class="mb-4 fw-bold">Top Rated Services</h2>
        <div class="d-flex overflow-auto" style="gap: 20px; scroll-behavior: smooth;">
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $rating = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
            ?>
                <div class="card shadow-sm border-0 rounded-3" style="min-width: 230px; flex: 0 0 auto; background-color: #002B5B; margin-top: 20px;">
                    <div class="card-img-container">
                        <img src="assets/<?php echo htmlspecialchars($row['image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($row['service_name']); ?>">
                    </div>
                    <div class="card-body " style=" background-color:#002B5B;">
                        <h6 class="card-title fw-semibold text-truncate text-white"><?php echo htmlspecialchars($row['service_name']); ?></h6>
                        <p class=" small mb-1 text-white">By: <?php echo htmlspecialchars($row['vendor_name']); ?></p>
                        <p class="fw-bold text-primary mb-2">₹<?php echo htmlspecialchars($row['price']); ?></p>
                        <div class="stars mb-3 text-warning">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating ? '★' : '☆';
                            }
                            ?>
                            <span class="text-white small">(<?php echo $rating; ?>)</span>
                        </div>
                        <a href="service-details.php?service_id=<?php echo $row['id']; ?>" class="btn btn-outline-light btn-sm w-100 ">View Details</a>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p>No top-rated services found.</p>";
            }
            ?>
        </div>
    </div>
</section>
<!--most rated services-->


<!-- Bootstrap Bundle JS -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<!-- Navbar Scroll Logic -->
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



<!-- AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    AOS.init({
      duration: 1000,
      once: true,
      easing: 'ease-in-out'
    });
  });
</script>
<?php include 'include/footer.php' ?>
</body>
</html>
