<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Paid Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .dashboard {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      width: 400px;
      text-align: center;
    }

    .dashboard h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .btn {
      display: inline-block;
      padding: 12px 20px;
      background: #28a745;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      cursor: pointer;
    }

    .btn:hover {
      background: #218838;
    }

    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      width: 300px;
    }

    .status {
      margin-top: 15px;
      font-weight: bold;
      color: #00ff6aff;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <h2>Welcome to Paid Dashboard</h2>
    <p>Access all premium mechanic services and shop deals.</p>
    <button class="btn" id="payBtn">Pay to Access All Services</button>
    <div class="status" id="status"></div>
  </div>

  <!-- Dummy STK Push Modal -->
  <div class="modal" id="stkModal">
    <div class="modal-content">
      <h3>M-Pesa STK Push</h3>
      <p>Check your phone and input PIN</p>
      <button class="btn" id="confirmBtn">Confirm</button>
    </div>
  </div>

  <script>
    const payBtn = document.getElementById("payBtn");
    const stkModal = document.getElementById("stkModal");
    const confirmBtn = document.getElementById("confirmBtn");
    const status = document.getElementById("status");

    payBtn.addEventListener("click", () => {
      stkModal.style.display = "flex"; // show modal
    });

    confirmBtn.addEventListener("click", () => {
      stkModal.style.display = "none"; // hide modal
      status.textContent = "Payment Status: Pending...";
      // Simulate delay before success
      setTimeout(() => {
        status.textContent = "Payment Status: Success ✅";
        status.classList.add("success");

        //after success message redirect to homepage
        setTimeout(() => {
            window.location.href = "homepage.php";
            status.textContent = "Redirecting..";
        }, 2000);// 2 seconds delay
      }, 5000); // 5 seconds delay
    });
  </script>
</body>
</html>