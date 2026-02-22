<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-image: url('images/maintain.jpeg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
      position: relative;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 0;
    }

    .register-container {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 35px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
      width: 100%;
      max-width: 420px;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    .register-container h2 {
      margin-bottom: 25px;
      color: #333;
      font-size: 28px;
      font-weight: bold;
    }

    .register-container label {
      display: block;
      text-align: left;
      margin-bottom: 8px;
      color: #555;
      font-weight: 600;
      font-size: 14px;
    }

    .register-container input,
    .register-container select {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 18px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      transition: border 0.3s;
    }

    .register-container input:focus,
    .register-container select:focus {
      outline: none;
      border: 2px solid #0e43f3;
    }

    .register-container button {
      width: 100%;
      padding: 14px;
      background: #0e43f3;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      margin-top: 10px;
      transition: background 0.3s;
    }

    .register-container button:hover {
      background: #2a8821;
    }

    .login-link {
      margin-top: 20px;
      font-size: 14px;
      color: #666;
    }

    .login-link a {
      color: #0e43f3;
      text-decoration: none;
      font-weight: bold;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    #message,
    #subscriptionMessage {
      margin-top: 10px;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 5px;
      font-size: 14px;
      display: none;
    }

    #message {
      background: #ffe6e6;
      color: #c00;
      border: 1px solid #c00;
    }

    #subscriptionMessage {
      background: #e6f7ff;
      color: #0066cc;
      border: 1px solid #0066cc;
      display: block;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .register-container {
        padding: 30px 25px;
      }
      
      .register-container h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <div class="register-container">
    <h2>Register</h2>
    
    <form id="registerForm" action="register.php" method="POST">
      
      <label for="subscription">Choose Subscription:</label>
      <select id="subscription" name="subscription" required>
        <option value="free">Free</option>
        <option value="paid">Paid</option>
      </select>
      
      <div id="subscriptionMessage"></div>

      <input type="text" id="username" name="username" placeholder="User Name" required />
      
      <input type="email" id="email" name="email" placeholder="Enter your email" required />
      
      <input type="password" id="password" name="pwd" placeholder="Password" required />
      
      <input type="text" id="car_model" name="car_model" placeholder="Car Type/Model" required />
      
      <input type="number" id="year_of_manufacture" name="year_of_manufacture" placeholder="Year of Manufacture" required />
      
      <input type="tel" id="phone" name="phone" placeholder="7XXXXXXXX" required />

      <button type="submit">Save & Preview</button>
    </form>

    <div class="login-link">
      Already have an account? <a href="login.php">Login here</a>
    </div>

    <div id="message"></div>
  </div>

  <script>
    // Form validation
    document.getElementById("registerForm").addEventListener("submit", function(e) {
      const password = document.getElementById("password").value;
      const year = parseInt(document.getElementById("year_of_manufacture").value);
      const messageDiv = document.getElementById("message");

      // Password validation
      const passwordRegex = /^(?=.*[0-9])(?=.*[!@#$%^&*]).{6,}$/;
      if (!passwordRegex.test(password)) {
        e.preventDefault();
        messageDiv.style.display = "block";
        messageDiv.textContent = "Password must be at least 6 characters with numbers and special characters.";
        return;
      }

      // Year validation
      const currentYear = new Date().getFullYear();
      if (isNaN(year) || year < 1980 || year > currentYear) {
        e.preventDefault();
        messageDiv.style.display = "block";
        messageDiv.textContent = "Please enter a valid year of manufacture (1980-" + currentYear + ").";
        return;
      }
    });

    // Subscription message
    const subscriptionSelect = document.getElementById('subscription');
    const messageDiv = document.getElementById('subscriptionMessage');

    subscriptionSelect.addEventListener('change', function() {
      messageDiv.style.display = "block";
      if (this.value === 'paid') {
        messageDiv.textContent = "✨ You have chosen a Paid Subscription.";
      } else {
        messageDiv.textContent = "✅ You have chosen a Free Subscription.";
      }
    });
  </script>
</body>
</html>