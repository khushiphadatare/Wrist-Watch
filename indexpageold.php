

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
.hero-slider {
  position: relative;
  width: 100%;
  height: 420px;
  overflow: hidden;
  background: #000;
}

.slides {
  position: relative;
  width: 100%;
  height: 100%;
}

.slide {
  position: absolute;
  width: 100%;
  height: 100%;
  opacity: 0;
  transition: opacity 0.7s ease-in-out;
}

.slide.active {
  opacity: 1;
}

.slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.slide-content {
  position: absolute;
  right: 60px;
  top: 50%;
  transform: translateY(-50%);
  text-align: right;
  color: white;
}

.slide-content h3 {
  font-size: 18px;
  letter-spacing: 2px;
  margin-bottom: 10px;
}

.slide-content h1 {
  font-size: 42px;
  font-weight: bold;
}

.slide-content h1 span {
  background: #0d6efd;
  padding: 2px 6px;
  border-radius: 4px;
  color: #fff;
}

.slide-btn {
  margin-top: 15px;
  display: inline-block;
  padding: 10px 22px;
  background: #fff;
  color: #000;
  border-radius: 25px;
  font-weight: bold;
  font-size: 14px;
}

/* ARROWS */
.arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  font-size: 40px;
  color: white;
  padding: 10px;
  cursor: pointer;
  z-index: 10;
}
.prev { left: 20px; }
.next { right: 20px; }

/* DOTS */
.dots {
  position: absolute;
  bottom: 15px;
  width: 100%;
  text-align: center;
}

.dots span {
  height: 10px;
  width: 10px;
  background: #bbb;
  display: inline-block;
  margin: 0 5px;
  border-radius: 50%;
  cursor: pointer;
}

.dots .active-dot {
  background: #0d6efd;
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
      <a href="kids.html">Kids</a>
      <a href="repairing.html">Repairing</a>
      <a href="aboutus.html">About us</a>
      <a href="contact.html">Contact us</a>
      <a href="register.html">Register</a>
    </nav>

    <div class="nav-actions">
      <!-- SEARCH FIXED WITH JS BELOW -->
      <input type="text" id="searchInput" placeholder="Search watches...">
      
              <button><a href="Login.html">Login</a></button>
    

      <div class="hamburger">
        <span></span><span></span><span></span>
      </div>
    </div>
  </header>

  <!-- CATEGORIES (ONLY IMAGES) -->
  <section>
    <h2 class="section-title">Shop by Category</h2>

    <!-- HERO SLIDER -->
<div class="hero-slider">

  <div class="slides">
    <!-- SLIDE 1 -->
    <div class="slide active">
      <img src="homemen.jpg">
      <div class="slide-content">
        <h3>FOR THOSE WHO DREAM OF THEIR TIME</h3>
        <h1>THE NEW <span>Titan</span></h1>
        <a href="men.html" class="slide-btn">Shop Now</a>
      </div>
    </div>

    <!-- SLIDE 2 -->
    <div class="slide">
      <img src="womenhome.jpg">
      <div class="slide-content">
        <h3>TIME THAT MATCHES YOUR STYLE</h3>
        <h1>PREMIUM WATCHES</h1>
        <a href="female.html" class="slide-btn">Explore</a>
      </div>
    </div>

    <!-- SLIDE 3 -->
    <div class="slide">
      <img src="smarthome.jpg">
      <div class="slide-content">
        <h3>SMART & FUTURISTIC</h3>
        <h1>SMART WATCH SERIES</h1>
        <a href="smart.html" class="slide-btn">Buy Now</a>
      </div>
    </div>
  </div>

<!-- SLIDE 4 -->
    <div class="slide">
  <img src="img/small1.jpg" alt="Kids Watches">

  <div class="caption">
    <h2>Kids Collection</h2>
    <p>Colorful, fun, and durable watches for kids!</p>
    <a href="kids.php" class="btn">Shop Now</a>
  </div>
</div>

<!-- SLIDE 5 -->
<div class="slide">
  <img src="repair.jpg" alt="Watch Repairing">
  <div class="caption">
    <h2>Watch Repairing</h2>
    <p>Professional & quick watch repair service.</p>
    <a href="repairing.php" class="btn">Get Service</a>
  </div>
</div>


  <div class="arrow prev">&#10094;</div>
  <div class="arrow next">&#10095;</div>

  <div class="dots"></div>
</div>


 
  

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

let slides = document.querySelectorAll('.slide');
let dotsContainer = document.querySelector('.dots');
let currentIndex = 0;

/* Create dots dynamically */
slides.forEach((_, i) => {
  let dot = document.createElement("span");
  dot.addEventListener("click", () => showSlide(i));
  dotsContainer.appendChild(dot);
});

let dots = dotsContainer.querySelectorAll("span");

function showSlide(index) {
  slides.forEach(s => s.classList.remove("active"));
  dots.forEach(d => d.classList.remove("active-dot"));

  slides[index].classList.add("active");
  dots[index].classList.add("active-dot");

  currentIndex = index;
}

document.querySelector('.next').onclick = () => {
  currentIndex = (currentIndex + 1) % slides.length;
  showSlide(currentIndex);
};

document.querySelector('.prev').onclick = () => {
  currentIndex = (currentIndex - 1 + slides.length) % slides.length;
  showSlide(currentIndex);
};

setInterval(() => {
  currentIndex = (currentIndex + 1) % slides.length;
  showSlide(currentIndex);
}, 3500);

showSlide(0);


  </script>

</body>
</html>
