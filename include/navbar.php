<?php

include 'db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Service.net</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f7fb;
    }

    .navbar {
      background-color: #0f0f10ff;
    }

    .navbar-brand, .nav-link, .navbar-text {
      color: #ffffff !important;
    }

    .nav-link:hover {
      color: #a4c8f0 !important;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #014182;
    }

    #searchResult {
      max-height: 300px;
      overflow-y: auto;
    }

    .search-result-item:hover {
      background-color: #f1f1f1;
      cursor: pointer;
    }

    .search-container {
      position: relative;
    }

    #searchInput {
      width: 500px;
      max-width: 100%;
      margin-left: 50px;
    }

    @media (max-width: 768px) {
      #searchInput {
        margin-left: 0;
        width: 100%;
      }
    }
    .navbar {
  position: relative;
  z-index: 1050;
}



.dropdown-menu {
  z-index: 1100;
}

section {
  position: relative;
  z-index: 1;
}

  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg px-4 fixed-top">
  <a class="navbar-brand" href="#">Service.net</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon bg-light"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
      <li class="nav-item"><a class="nav-link" href="categories.php">Categories</a></li>



      <li class="nav-item"><a class="nav-link" href="about-us.php">About</a></li>

      <?php if (isset($_SESSION['role'])): ?>
        <?php if ($_SESSION['role'] === 'vendor'): ?>
          <li class="nav-item"><a class="nav-link" href="vendor-request-form.php">Vendor Panel</a></li>
        <?php elseif ($_SESSION['role'] === 'user'): ?>
          <li class="nav-item"><a class="nav-link" href="c-dashboard.php">Customer Dashboard</a></li>
        <?php elseif ($_SESSION['role'] === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="a-dashboard.php">Admin Panel</a></li>
        <?php endif; ?>
      <?php endif; ?>
    </ul>

    <!-- Search Bar -->
    <form class="d-flex search-container position-relative" id="searchform" role="search" action="services.php" method="GET">
      <input class="form-control me-2" type="search" id="searchInput" name="query" placeholder="Search services..." aria-label="Search">
      <div id="searchResult" class="position-absolute bg-white shadow rounded w-100" style="top: 100%; z-index: 10;"></div>
    </form>

    <!-- Right Side -->
    <ul class="navbar-nav ms-auto">
      <?php if (isset($_SESSION['name'])): ?>
        <li class="nav-item text-white mt-2 me-2">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></li>
        <li class="nav-item"><a href="logout.php" class="btn btn-outline-light">Logout</a></li>
      <?php else: ?>
        <li class="nav-item"><a href="login1.php" class="btn btn-light">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
  $('#searchInput').on('keyup', function(e) {
    let query = $(this).val().trim();

    if (query !== '') {
      $.ajax({
        url: 'search-handler.php',
        method: 'POST',
        data: { query: query },
        success: function(data) {
          $('#searchResult').fadeIn().html(data);
        }
      });
    } else {
      $('#searchResult').fadeOut();
    }

    if (e.key === 'Enter') {
      e.preventDefault();
      $('#searchform').submit();
    }
  });

  $(document).click(function(e) {
    if (!$(e.target).closest('#searchform').length) {
      $('#searchResult').fadeOut();
    }
  });
});
</script>

</body>
</html>
