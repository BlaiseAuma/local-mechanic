
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url('images/maintain.jpeg');
      background-size: cover;            /* make image cover entire navbar */
      background-position: center; 
       background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
}
    .overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5); /* dark overlay for readability */
      z-index: -1;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      width: 320px;
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .login-container button {
      width: 100%;
      padding: 10px;
      background: #007BFF;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    .login-container button:hover {
      background: #33b300ff;
    }

    .remember-me {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      margin: 10px 0;
      font-size: 14px;
    }

    .register-link {
      margin-top: 15px;
      font-size: 14px;
    }

    .register-link a {
      color: #007BFF;
      text-decoration: none;
    }

    .register-link a:hover {
      text-decoration: underline;
    }

    #message {
      margin-top: 15px;
      color: red;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <div class="login-container">
    <h2>Login</h2>
    <form id="loginForm" method="POST" action="loginuser.php">
      <input type="text" id="username" name="username" placeholder="Username" autocomplete="off" required>
      <input type="password" id="password" name="pwd" placeholder="Password"autocomplete="new-password" required>

      <div class="remember-me">
        <input type="checkbox" id="remember" name="remember" />
        <label for="remember">Remember this browser</label>
      </div>

      <button type="submit">Login</button>
      
    </form>

    <div class="register-link">
  Don’t have an account? <a href="register.php">Register here</a>
</div>

    <div id="message"></div>
  </div>

  <script type="module">
    document.getElementById("loginForm")!.addEventListener("submit", (e) => {
      const username = (document.getElementById("username") as HTMLInputElement).value;
      const password = (document.getElementById("password") as HTMLInputElement).value;

      if (username.length < 3) {
        e.preventDefault();
        document.getElementById("message")!.textContent = "Username must be at least 3 characters.";
      }

      // Password validation: at least 6 chars, must contain numbers + special chars
      const passwordRegex = /^(?=.*[0-9])(?=.*[!@#$%^&*]).{6,}$/;
      if (!passwordRegex.test(password)) {
        e.preventDefault();
        document.getElementById("message")!.textContent = 
          "Password must be at least 6 characters with numbers and special characters.";
      }
    });
  </script>
</body>
</html>