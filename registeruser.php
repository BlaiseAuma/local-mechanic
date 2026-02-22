<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php'; // Make sure filename matches!

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Debug: Check if data is received
    var_dump($_POST); // Remove this after testing
    
    $username     = trim($_POST['username']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);
    $car_model    = trim($_POST['car_model']);
    $year         = intval($_POST['year_of_manufacture']); // Ensure integer
    $subscription = trim($_POST['subscription']);
    $pwd          = password_hash($_POST['pwd'], PASSWORD_DEFAULT); // Hash password!

    $sql = "INSERT INTO users (username, email, phone, car_model, year_of_manufacture, subscription, pwd) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssiss", $username, $email, $phone, $car_model, $year, $subscription, $pwd);

    if ($stmt->execute()) {
        echo "✅ Registration successful!";
        header("Location: login.php?msg=Registration successful, please log in");
        exit();
    } else {
        echo "❌ Error inserting: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>