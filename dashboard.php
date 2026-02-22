<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f4f4f4;
    }

    .navbar {
      display: flex;
      background-image: url('images/fix.jpeg');
      background-size: cover;            
      background-position: center;       
      padding: 10px;
    }


    .navbar a {
      color: white;
      text-decoration: none;
      
      padding: 10px 20px;
    }
    .navbar a:hover {
      background: #575757;
      border-radius: 5px;
    }

    .container {
      display: flex;
      background-image: url('images/fix.jpeg');
      background-size: cover;            
      background-position: center; 
      margin: 20px;
    }

    .main {
      flex: 3;
      background: gray;
      padding: 20px;
      border-radius: 8px;
      margin-right: 20px;
    }

    .sidebar {
      flex: 1;
      background: #fff;
      background-image: url('images/oil.jpeg');
      background-size: cover;           
      background-position: center; 
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .card {
      background: #fafafa;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ddd;
    }
  </style>
</head>
<body>

  <div class="navbar">
    <a href="gas station.html" target="_blank">⛽ Gas Station</a>
    <a href="#services">🛠 Services</a>
    <a href="#payments">💳 Payments</a>
     <a href="logout.php" style="margin-left:auto; background:#c0392b; padding:10px 20px; border-radius:5px;">🚪 Logout</a>

  </div>

  <div class="container">
    <div class="main">
      <h2>Welcome to Your Dashboard</h2>
      <section id="gas">
        <h3>Gas Station</h3>
        <p>Find nearby gas stations and fuel prices.</p>
        <br>Stranded in the middle of nowhere your gas station is a click away</br>
      </section>

      <section id="services">
        <h3>Services</h3>
        <p>Car won't move <br>We've got a quick fix for you</p>
        <p>Access mechanic services, maintenance schedules, and discounts.</p>
        <p>Tow Tow Tow away......🚜</p>
      </section>

      <section id="payments">
        <h3>Payments</h3>
        <p>View your payment history and manage subscriptions.</p>
      </section>
    </div>

    <div class="sidebar">
      <h3>News & Updates</h3>
      <div class="card">
        <strong>🚗 Auto Industry Update:</strong>
        <p>New fuel efficiency standards announced this week.</p>
      </div>
      <div class="card">
        <strong>🔧 Service Tip:</strong>
        <p>Regular oil changes can extend engine life by 30%.</p>
      </div>
      <div class="card">
        <strong>💡 Update:</strong>
        <p>Discounts available for premium subscribers.</p>
      </div>
    </div>
  </div>

</body>
</html>