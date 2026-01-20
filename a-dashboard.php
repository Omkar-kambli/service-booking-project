<?php
session_start();
include 'include/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
    min-height: 100vh; 
    background-color: #001F4D;
    color: white;
    position: sticky;
    top: 0;
    padding-top: 10px;
   }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 15px;
      font-weight: 500;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #014182;
    }
    .content {
      padding: 30px;
      min-height: 100vh;
    }
  </style>

</head>
<body>
<?php include 'include/navbar.php'; ?>

<div class="container-fluid" data-aos="" data-aos-duration="1000">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h4 class="text-center py-3">Admin Dashboard</h4>
      <a href="?page=manage_users" class="<?= (isset($_GET['page']) && $_GET['page'] === 'manage_users') ? 'active' : '' ?>">Manage Users & Vendors</a>
      <a href="?page=manage_vendor_requests" class="<?= (isset($_GET['page']) && $_GET['page'] === 'manage_vendor_requests') ? 'active' : '' ?>">Manage Vendor Requests</a>
      <a href="?page=manage_vendor_service_requests" class="<?= (isset($_GET['page']) && $_GET['page'] === 'manage_vendor_service_requests') ? 'active' : '' ?>">Manage Vendor Service Requests</a>
      <a href="?page=manage_categories" class="<?= (isset($_GET['page']) && $_GET['page'] === 'manage_categories') ? 'active' : '' ?>">Manage Categories & Services</a>
      <a href="?page=manage_bookings" class="<?= (isset($_GET['page']) && $_GET['page'] === 'manage_bookings') ? 'active' : '' ?>">View & Manage Bookings</a>
      <a href="?page=reports" class="<?= (isset($_GET['page']) && $_GET['page'] === 'reports') ? 'active' : '' ?>">Reports & Analytics</a>
      <a href="?page=feedback1" class="<?= (isset($_GET['page']) && $_GET['page'] === 'feedback') ? 'active' : '' ?>">View Feedback</a>
     </div>

    <!-- Main Content -->
    <div class="col-md-9 content">
      <?php
        if (isset($_GET['page'])) {
          $page = $_GET['page'];
        

          
            include "$page.php";
          } else{
            echo "<h4>Page not found</h4>";
               include 'admin-delete-category.php';
          }
          ?>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init();</script>

</body>
</html>
