<?php
session_start();
include 'include/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role     = $_POST['role'];

    
    if ($role === 'user') {
        $stmt = $conn->prepare("INSERT INTO customers (name, email, password) VALUES (?, ?, ?)");
    } elseif ($role === 'vendor') {
        $stmt = $conn->prepare("INSERT INTO vendors (name, email, password) VALUES (?, ?, ?)");
    } else {
        die("Invalid role selected.");
    }

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;

      
        $_SESSION['id'] = $user_id;
        $_SESSION['name'] = $name;
        $_SESSION['role'] = $role;

        
        header("Location: home.php");
        exit();
    } else {
        echo "Error during execution: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
