<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);

    // Find user ID
    $sql = "SELECT id FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $user_id = $user['id'];

        // Insert payment record
        $sql2 = "INSERT INTO payments (user_id, amount, status, transaction_id) VALUES (?, ?, ?, ?)";
        $stmt2 = $conn->prepare($sql2);
        $amount = 1000.00; // example amount
        $status = "success"; // simulated success
        $transaction_id = uniqid("MPESA_"); // dummy transaction ID
        $stmt2->bind_param("idss", $user_id, $amount, $status, $transaction_id);
        $stmt2->execute();

        // Update subscription to paid
        $sql3 = "UPDATE subscriptions SET plan = 'paid' WHERE user_id = ?";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->bind_param("i", $user_id);
        $stmt3->execute();

        // Redirect to homepage or login
        header("Location: login.php?msg=Payment successful, please log in");
        exit();
    } else {
        echo "User not found.";
    }

    $stmt->close();
    $conn->close();
}
?>