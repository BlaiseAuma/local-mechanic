<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
</head>
<body>
  <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
 <p>Your phone: <?php echo $_SESSION['phone']; ?></p>
<p>Car Model: <?php echo $_SESSION['car_model']; ?></p>
<p>Year of Manufacture: <?php echo $_SESSION['year']; ?></p>
<p>Subscription: <?php echo ucfirst($_SESSION['subscription']); ?></p>
<a href="logout.php">Logout</a>

<hr>

<?php if ($_SESSION['subscription'] === 'free'): ?>
    <h3>Free Features</h3>
    <ul>
        <li>View petrol stations and prices</li>
        <li>Basic purchase option</li>
    </ul>
    <p>Upgrade to <strong>Paid</strong> to unlock premium features!</p>
<?php else: ?>
    <h3>Premium Features</h3>
    <ul>
        <li>Priority fuel booking</li>
        <li>Discounted rates</li>
        <li>Track purchases with location history</li>
        <li>Exclusive dashboard analytics</li>
    </ul>
<?php endif; ?>

  <div class="navbar">
    <a href="gas.html">⛽ Gas Station</a>
    <a href="#services">🛠 Services</a>
    <a href="#payments">💳 Payments</a>
    <form action="logout.php" method="post">
    <button type="submit">Logout</button>
</form>
  </div>

  <p>This is your dashboard content.</p>
</body>
</html>