<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Paid Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: <img src="../image/change tyre" alt="change tyre" class="responsive-img">
      margin: 0;
      padding: 0;
    }

    .dashboard {
      max-width: 600px;
      margin: 50px auto;
      background: #ffffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      text-align: center;
    }

    .btn {
      display: inline-block;
      padding: 12px 20px;
      background: #0d0ad1ff;
      color: #fff;
      border-radius: 5px;
      text-decoration: italic;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
    }

    .btn:hover {
      background: #218838;
    }

    .payment-section {
      display: none;
      margin-top: 30px;
      padding: 20px;
      background: #f9f9f9;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    .status {
      margin-top: 15px;
      font-weight: bold;
      color: #007BFF;
    }

    .success {
      color: #28a745;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <h2>Welcome to Purchase Subscription</h2>
    <p>Unlock premium mechanic services and shop deals.</p>
    <br>Some of the features to explore are:</br>
    <br>Professional Mechanics with proovenexperience and high ratings a click away </br>
    <br>Priority issue sorting</br>
    <br> Unmatched Discounts </br>
    <br> Unlimited access to customer support </br>

    <button class="btn" id="payBtn">Pay to Access All Services</button>

    <!-- Payment Section -->
    <div class="payment-section" id="paymentSection">
      <h3>M-Pesa STK Push</h3>
      <p>Check your phone and input PIN</p>
      <p>Once paid click confirm button below</p>
      <button class="btn" id="confirmBtn">Confirm</button>
      <div class="status" id="status"></div>
    </div>
  </div>

  <script>
    const payBtn = document.getElementById("payBtn");
    const paymentSection = document.getElementById("paymentSection");
    const confirmBtn = document.getElementById("confirmBtn");
    const status = document.getElementById("status");

    // When user clicks Pay, show payment section
    payBtn.addEventListener("click", () => {
      paymentSection.style.display = "block";
    });

    // When user clicks Confirm, show Pending then Success
    confirmBtn.addEventListener("click", () => {
      status.textContent = "Payment Status: Pending...";
      status.classList.remove("success");

      // Simulate delay before success
      setTimeout(() => {
        status.textContent = "Payment Status: Success ✅";
        status.classList.add("success");

        //after success message redirect to homepage
        setTimeout(() => {
            window.location.href = "register.php";
            
            status.textContent = "Redirecting..";
        }, 2000);// 2 seconds delay
      }, 5000); // 5 seconds delay
    });
    
  </script>
</body>
</html>