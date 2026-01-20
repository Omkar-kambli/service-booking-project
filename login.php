<?php
session_start();
include 'include/db.php';
include 'env.php';


ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    
    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['id'] = '21';
        $_SESSION['name'] = 'Admin';
        $_SESSION['role'] = 'admin';
        header("Location: a-dashboard.php");
        exit();
    }

    
    $stmt = $conn->prepare("SELECT id, name, email, password FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $emailFromDB, $passFromDB);
        $stmt->fetch();

        if (password_verify($password, $passFromDB)) {
            $_SESSION['id']    = $id; 
            $_SESSION['name']  = $name;
            $_SESSION['email'] = $emailFromDB;
            $_SESSION['role']  = 'user';
            header("Location: /project/home.php");
            exit();
        } else {
            header("Location:login1.php?error=Incorrect+password");
            exit();
        }
    }
    $stmt->close();

    
    $stmt = $conn->prepare("SELECT id, name, email, password FROM vendors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $emailFromDB, $passFromDB);
        $stmt->fetch();

        if (password_verify($password, $passFromDB)) {
            $_SESSION['id']    = $id; 
            $_SESSION['name']  = $name;
            $_SESSION['email'] = $emailFromDB;
            $_SESSION['role']  = 'vendor';
            header("Location: /project/home.php");
            exit();
        } else {
            header("Location:login1.php?error=Incorrect+password");
            exit();
        }
    } else {
        header("Location:registration1.php?error=Account+not+found");
        exit();
    }

    $stmt->close();
}
?>
