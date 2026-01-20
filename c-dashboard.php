<?php
session_start();
include 'include/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Customer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background-color: #001F4D;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 15px;
    }
    .sidebar a:hover {
      background-color: #014182;
    }
    .content {
      padding: 30px;
    }
  </style>

</head>
<body>
<?php include 'include/navbar.php'; ?>
<div class="container-fluid" data-aos="" data-aos-duration="1000">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h4 class="text-center py-3">Dashboard</h4>
      <a href="?page=bookings">My Bookings</a>
      <a href="?page=feedback">Leave Feedback</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-9 content">
      <?php
        if (isset($_GET['page'])) {
          if ($_GET['page'] === 'bookings') {
            include 'my-booking.php';
          }  elseif ($_GET['page'] === 'feedback') {
            include 'feedback.php';
          } else {
            echo "<h4>WELOCME BACK</h4>";
          }
        } elseif (isset($_SESSION['name'])) {

            echo "<h4>Welcome, " . htmlspecialchars($_SESSION['name']) . "</h4>";
           }
        
      ?>
    </div>
  </div>
</div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
