<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mechanic on the go| Home</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url('images/maintain.jpeg');
      background-size: cover;            /* make image cover entire navbar */
      background-position: center; 
      margin: 0;
      padding: 0;
    }

    .overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      z-index: -1;
    }

    header {
      background: rgba(255,255,255,0.9);
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    header h1 {
      margin: 0;
      color: #333;
    }

    nav {
      margin-top: 10px;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #123fd3ff;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 30px;
      background: rgba(255,255,255,0.95);
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    section {
      margin-bottom: 40px;
    }

    h2 {
      color: #333;
      border-bottom: 2px solid #0f13ebff;
      padding-bottom: 5px;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    ul li {
      margin: 8px 0;
      padding: 8px;
      background: #f4f4f9;
      border-radius: 5px;
    }
.section {
      opacity: 0;
      transform: translateX(-100%);
      transition: all 0.8s ease-out;
      padding: 50px;
      background: white;
      margin: 30px auto;
      width: 80%;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .section.visible {
      opacity: 1;
      transform: translateX(0);

    .cta {
      text-align: center;
      margin-top: 30px;
    }

    .cta a {
      display: inline-block;
      padding: 12px 25px;
      background: #083ba8ff;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
    }

    .cta a:hover {
      background: #082e96ff;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: rgba(255,255,255,0.9);
      margin-top: 40px;
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <header>
    <h1>Mechanic Services On The Go</h1>
    <nav>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
      <a href="#services">Services</a>
      <a href="paiddashboard.php">Subscription</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>
  <section style="padding: 2rem; background: linear-gradient(135deg, rgba(33, 150, 243, 0.15) 0%, rgba(76, 175, 80, 0.15) 100%); border-bottom: 2px solid rgba(33, 150, 243, 0.3);">
        <div style="max-width: 900px; margin: 0 auto; text-align: center;">
            <h3 style="color: var(--text-primary); margin-bottom: 1rem; font-size: 1.3rem;">🎁 Special Launch Offers for New Users</h3>
            <div style="display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
                <div style="background: var(--bg-secondary); border: 2px solid #2196F3; border-radius: 12px; padding: 1rem 1.5rem;">
                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">25% OFF</div>
                    <div style="font-size: 1.3rem; font-weight: 700; color: #2196F3; font-family: monospace;">MECHANIC25</div>
                </div>
                <div style="background: var(--bg-secondary); border: 2px solid #ff9800; border-radius: 12px; padding: 1rem 1.5rem;">
                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">60% OFF First 3 Months</div>
                    <div style="font-size: 1.3rem; font-weight: 700; color: #ff9800; font-family: monospace;">BLACKFRIDAY</div>
                </div>
                <div style="background: var(--bg-secondary); border: 2px solid #4CAF50; border-radius: 12px; padding: 1rem 1.5rem;">
                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">50% OFF Yearly</div>
                    <div style="font-size: 1.3rem; font-weight: 700; color: #4CAF50; font-family: monospace;">LAUNCH50YEAR</div>
                </div>
            </div>
        </div>
    </section>

  <div class="container">
    <section id="services">
      <h2>Our Services</h2>
      <ul>
        <li>🚗 Skilled mechanics available anytime, anywhere</li>
        <li>🔧 On-the-go repairs and emergency support</li>
        <li>🏪 Shop deals and discounts for subscribed users</li>
        <li>💡 Preventive maintenance tips and diagnostics</li>
      </ul>
    </section>

    <section id="subscription">
      <h2>Subscription Plans</h2>
      <ul>
        <li><strong>Free Plan:</strong> Access to basic mechanics and limited shop deals</li>
        <li><strong>Paid Plan:</strong> Full access to skilled mechanics, exclusive discounts, and premium shop offers</li>
      </ul>
    </section>

    <section id="contact">
      <h2>Contact Us</h2>
      <p>Email: support@mechanicservices.com</p>
      <p>Phone: +254 700 123 456</p>
      <p>Available: 24/7 for emergencies</p>
    </section>

    <div class="cta">
      <a href="register.php">Get Started Now</a>
    </div>
  </div>
<script>
    // Reveal sections when they scroll into view
    const sections = document.querySelectorAll('.section');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.2 });

    sections.forEach(section => {
      observer.observe(section);
    });
  </script>

  <footer>
    <p>© 2026 Mechanic Services | Powered by innovation and reliability</p>
  </footer>
</body>
</html>