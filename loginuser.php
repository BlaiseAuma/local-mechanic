<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $pwd      = $_POST['pwd'];

    // Check if user exists
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Plain text comparison (for testing only)
        if ($pwd === $user['pwd']) {
            // Store user info in session
            $_SESSION['username']     = $user['username'];
            $_SESSION['phone']        = $user['phone'];
            $_SESSION['car_model']    = $user['car_model'];
            $_SESSION['year']         = $user['year_of_manufacture'];
            $_SESSION['subscription'] = $user['subscription'];

            // Redirect to dashboard which i ahve saved as boarddash
            header("Location: dashboard.php");
            exit();
        } else {
            echo "❌ Invalid password";
        }
    } else {
        echo "❌ User not found";
    }
}
?>