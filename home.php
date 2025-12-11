<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>WristWorld - Wristwatch & Repairing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- INTERNAL CSS -->
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, Helvetica, sans-serif;
    }

    body {
      background-color: #f4f4f4;
      color: #222;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    /* NAVBAR */

    .navbar {
      position: sticky;
      top: 0;
      z-index: 1000;
      background-color: #111;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 40px;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .nav-links {
      display: flex;
      gap: 18px;
    }

    .nav-links a {
      font-size: 14px;
      text-transform: uppercase;
      padding: 5px 0;
      position: relative;
    }

    .nav-links a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -2px;
      width: 0;
      height: 2px;
      background-color: #f4c10f;
      transition: width 0.3s;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    .nav-actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .nav-actions input {
      padding: 5px 10px;
      border-radius: 20px;
      border: none;
      outline: none;
      font-size: 13px;
      width: 180px;
    }

    .nav-actions button {
      padding: 6px 16px;
      background-color: #f4c10f;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      font-size: 13px;
      font-weight: bold;
    }

    .nav-actions button a {
      color: #000;
    }

    /* Mobile hamburger (only icon, no JS menu here) */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 4px;
      cursor: pointer;
    }

    .hamburger span {
      width: 22px;
      height: 2px;
      background-color: #fff;
    }

    /* SECTION WRAPPER */

    section {
      padding: 25px 40px;
    }

    /* CATEGORIES (IMAGE GRID) */

    .section-title {
      font-size: 22px;
      margin-bottom: 15px;
    }

    .category-image-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
    }

    .category-image-card {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      cursor: pointer;
      background-color: #fff;
    }

    .category-image-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
    }

    .category-image-card:hover img {
      transform: scale(1.05);
    }

    .category-label {
      position: absolute;
      left: 10px;
      bottom: 10px;
      background: rgba(0,0,0,0.65);
      color: #fff;
      padding: 6px 10px;
      border-radius: 20px;
      font-size: 13px;
    }

    /* FEATURED WATCHES */

    .featured-container {
      display: flex;
      gap: 15px;
      overflow-x: auto;
      padding-bottom: 5px;
    }

    .featured-card {
      min-width: 200px;
      max-width: 220px;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      padding: 10px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .featured-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      display: block;
    }

    .badge {
      display: inline-block;
      padding: 3px 8px;
      font-size: 11px;
      border-radius: 10px;
      background-color: #111;
      color: #fff;
    }

    .featured-name {
      font-size: 14px;
      font-weight: bold;
    }

    .featured-price {
      font-size: 13px;
      color: #e65100;
    }

    .featured-actions {
      display: flex;
      justify-content: space-between;
      margin-top: 5px;
      gap: 6px;
    }

    .featured-actions button {
      flex: 1;
      padding: 6px 0;
      border-radius: 20px;
      border: none;
      font-size: 12px;
      cursor: pointer;
      background-color: #f4c10f;
      font-weight: bold;
    }

    .featured-actions .icon-btn {
      width: 32px;
      border-radius: 50%;
      background-color: #111;
      color: #fff;
      text-align: center;
      line-height: 32px;
      font-size: 14px;
      flex: 0 0 32px;
    }

    /* FOOTER */

    footer {
      margin-top: 20px;
      background-color: #111;
      color: #ccc;
      padding: 20px 40px;
      font-size: 13px;
    }

    .footer-top {
      display: flex;
      gap: 25px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    .footer-column h4 {
      color: #fff;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .footer-column a {
      display: block;
      font-size: 13px;
      margin-bottom: 4px;
      color: #aaa;
    }

    .footer-bottom {
      border-top: 1px solid #333;
      padding-top: 8px;
      text-align: center;
      font-size: 12px;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
      .navbar {
        padding: 10px 15px;
      }

      .nav-links {
        display: none; /* simple version: hide on mobile */
      }

      .nav-actions input {
        display: none;
      }

      .hamburger {
        display: flex;
      }

      section {
        padding: 20px 15px;
      }

      .category-image-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      .section-title {
        font-size: 19px;
      }

      .category-image-grid {
        grid-template-columns: 1fr;
      }

      .featured-container {
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar">
    <div class="logo">WristWorld</div>

    <nav class="nav-links">
      <a href="wristwatchproject/home.php">Home</a>
      <a href="men.html">Men</a>
      <a href="female.html">Women</a>
      <a href="smart.html">Smart</a>
      <a href="repairing.html">Stores</a>
      <a href="aboutus.html">About us</a>
      <a href="contact.html">Contact us</a>
      <a href="register.html">Register</a>
    </nav>

    <div class="nav-actions">
      <!-- SEARCH FIXED WITH JS BELOW -->
      <input type="text" id="searchInput" placeholder="Search watches...">
      
      <?php if(isset($_SESSION['email'])): ?>
        <a href="profile.php" class="profile-icon">
            <img src="images/user-icon.png" width="28">
        </a>
    <?php else: ?>
        <button><a href="Login.html">Login</a></button>
    <?php endif; ?>


      <div class="hamburger">
        <span></span><span></span><span></span>
      </div>
    </div>
  </header>

  <!-- CATEGORIES (ONLY IMAGES) -->
  <section>
    <h2 class="section-title">Shop by Category</h2>

    <div class="category-image-grid">
      <!-- Men -->
      <a href="men.html" class="category-image-card">
        <img src="men.jpg" alt="Men's Watches">
        <span class="category-label">Men's Watches</span>
      </a>

      <!-- Women -->
      <a href="female.html" class="category-image-card">
        <img src="women.jpg" alt="Women's Watches">
        <span class="category-label">Women's Watches</span>
      </a>

      <!-- Smart -->
      <a href="smart.html" class="category-image-card">
        <img src="smart.jpg" alt="Smart Watches">
        <span class="category-label">Smart Watches</span>
      </a>

      <!-- Brands -->
      <a href="Kids.html" class="category-image-card">
        <img src="kid1.png" alt="Kids">
        <span class="category-label">Kids</span>
      </a>

     <!-- Repairing -->
      <a href="repairing.html" class="category-image-card">
        <img src="repair.jpg" alt="Repairing">
        <span class="category-label">Repairing</span>
      </a>
    </div>
  </section>

  <!-- FEATURED WATCHES -->
  <section>
    <h2 class="section-title">Featured Watches</h2>
    <div class="featured-container">
      <div class="featured-card">
        <img src="menn.jpg" alt="Titan Classic Brown">
        <span class="badge">Best Seller</span>
        <div class="featured-name">Titan Classic Brown</div>
        <div class="featured-price">₹3,499</div>
        <div class="featured-actions">
          <!-- VIEW DETAILS FIXED -->
          <button onclick="window.location.href='Order.html'">View Details</button>
          <div class="icon-btn">🛒</div>
        </div>
      </div>

      <div class="featured-card">
        <img src="womenn.jpg" alt="Fossil Rose Gold">
        <span class="badge">New</span>
        <div class="featured-name">Fossil Rose Gold</div>
        <div class="featured-price">₹7,999</div>
        <div class="featured-actions">
          <button onclick="window.location.href='Order.html'">View Details</button>
          <div class="icon-btn">🛒</div>
        </div>
      </div>

      <div class="featured-card">
        <img src="smartt.jpg" alt="Noise ColorFit Pro">
        <span class="badge">-20%</span>
        <div class="featured-name">Noise ColorFit Pro</div>
        <div class="featured-price">₹1,999</div>
        <div class="featured-actions">
          <button onclick="window.location.href='Order.html'">View Details</button>
          <div class="icon-btn">🛒</div>
        </div>
      </div>

      <div class="featured-card">
        <img src="casio.jpg" alt="Casio Edifice">
        <span class="badge">Limited</span>
        <div class="featured-name">Casio Edifice</div>
        <div class="featured-price">₹6,499</div>
        <div class="featured-actions">
          <button onclick="window.location.href='Order.html'">View Details</button>
          <div class="icon-btn">🛒</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-top">
      <div class="footer-column">
        <h4>Shop</h4>
        <a href="men.html">Men</a>
        <a href="female.html">Women</a>
        <a href="smart.html">Smart</a>
        <a href="kids.html">Kids</a>
      </div>
      <div class="footer-column">
        <h4>Services</h4>
        <a href="repairing.html">Repairing</a>
        <a href="repairing.html">Stores</a>
        <a href="contact.html">Contact Us</a>
      </div>
      <div class="footer-column">
        <h4>Contact</h4>
        <div>Email: support@wristworld.com</div>
        <div>Phone: +91-98765 43210</div>
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 WristWorld. All rights reserved.
    </div>
  </footer>

  <!-- BASIC JS: SEARCH + (ICON CART FUTURE) -->
  <script>
    // SEARCH: when user presses Enter, show simple alert
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          const query = searchInput.value.trim();
          if (query) {
            alert('Searching for: ' + query);
            // later you can redirect like:
            // window.location.href = 'search.php?q=' + encodeURIComponent(query);
          } else {
            alert('Please type something to search.');
          }
        }
      });
    }
  </script>

</body>
</html>
