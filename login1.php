<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign Up</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      
       
    }
    .container-box {
      display: flex;
      height: 100vh;
    }
    
        .left {
            flex: 1;
             background: url('assets/2.jpg') center center no-repeat;
             background-size: cover;
              position: relative;
}
    .right {
      flex: 1;
       background: linear-gradient(100deg, rgba(249,250,252,0.6), rgba(236,228,255,0.6));
      display: flex;
      align-items: center;
      justify-content: center;
    
    }
   .form-box {
  background: rgba(255, 255, 255, 0.6); 
  padding: 40px;
  border-radius: 20px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(10px);  /* ✅ Fixed: No space in value */
  -webkit-backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}


    .form-box h2 {
      text-align: center;
      color: #4b0082;
      margin-bottom: 1.5rem;
    }
    .btn-primary {
      background-color: #00b894;
      border: none;
    }
    .social-btn {
      width: 100%;
      margin-bottom: 10px;
    }
    .form-footer {
      text-align: center;
      margin-top: 15px;
    }
      #care{
      padding-top:400px;
    }
  </style>
</head>
<body>

<div class="container-box">
  <div class="left">
     <div class="left d-flex align-items-center justify-content-center position-relative" id = "care">
  <img src="assets/12.png" alt="Overlay" class="position-absolute" style="max-width: 80%; z-index: 2;">
</div>
  </div>
  <div class="right">
    <div class="form-box">
      <h2>Sign in</h2>
            <?php
if (isset($_GET['error'])) {
    echo '<div class="alert alert-danger" role="alert">'
       . htmlspecialchars($_GET['error']) .
       '</div>';
}
?>
      <form action="login.php" method="POST">
     
        <div class="mb-3">
            <label>Enter your email</label>
          <input type="email" class="form-control" name="email"required>
        </div>
        <div class="mb-3">
            <label>Enter your password</label>
          <input type="password" class="form-control" name="password" required>
        </div>
         <button type="submit" class="btn btn-primary w-100">Sign in</button>
      </form>
      <div class="text-center my-3">or</div>
      <button class="btn btn-outline-secondary social-btn">Sign in with Google</button>
      <button class="btn btn-dark social-btn">Sign in with Apple</button>
      <div class="form-footer">
        Dont have an account <a href="registration1.php">Sign up</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
