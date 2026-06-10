<?php
$pageTitle = 'Food Cub';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" type="image/png" href="images/circular.svg">

</head>
<body>
  <header>
    <div class="navbar">
      <a href="#home" class="brand">
        <img src="images/circular.svg" alt="Food Cub logo" />
        <div class="brand-text">
          <div class="brand-name">Food Cub</div>
        </div>
      </a>
      <nav>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#menu">Menu</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section id="home" class="hero">
    <div class="hero-slides">
      <div class="slide slide-1"></div>
      <div class="slide slide-2"></div>
      <div class="slide slide-3"></div>
    </div>
    <div class="hero-content">
      <span>Cool food vibes</span>
      <h1>Food Cub</h1>
      <p>Delivering bold street flavor with style. Fresh, fast, and always made to satisfy your cravings.</p>
      <div class="buttons">
        <a href="#menu" class="btn btn-primary">View Menu</a>
        <a href="#contact" class="btn btn-secondary">Book a table</a>
      </div>
    </div>
  </section>

  <section class="notice-section">
    <div class="notice-marquee">
      <div class="notice-track">
        <span>20 years serving good food</span>
        <span>offers discounts</span>
        <span>more than 50,000 orders</span>
        <span>20 years serving good food</span>
        <span>offers discounts</span>
        <span>more than 50,000 orders</span>
      </div>
    </div>
  </section>

  <section id="menu" class="menu-section">
    <div class="section-title">
      <h1>Our Menu</h1>
      <p>Discover the coolest dishes crafted for every craving — from spicy eats to fresh bites.</p>
    </div>
    <div class="marquee-wrap">
      <div class="marquee">
        <article class="menu-card">
          <img src="https://images.unsplash.com/photo-1604908177522-1b86b9aa1312?auto=format&fit=crop&w=800&q=80" alt="Spicy burger" />
          <div class="menu-card-content">
            <h3>Spicy Chicken Burger</h3>
            <span class="price">$12.99</span>
            <button class="btn btn-primary">Order now</button>
          </div>
        </article>
        <article class="menu-card">
          <img src="https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&fit=crop&w=800&q=80" alt="Loaded fries" />
          <div class="menu-card-content">
            <h3>Loaded Cheese Fries</h3>
            <span class="price">$8.50</span>
            <button class="btn btn-primary">Order now</button>
          </div>
        </article>
        <article class="menu-card">
          <img src="https://images.unsplash.com/photo-1555992336-c33f0f1b5827?auto=format&fit=crop&w=800&q=80" alt="Salad bowl" />
          <div class="menu-card-content">
            <h3>Rainbow Salad Bowl</h3>
            <span class="price">$10.25</span>
            <button class="btn btn-primary">Order now</button>
          </div>
        </article>
        <article class="menu-card">
          <img src="https://images.unsplash.com/photo-1562967916-eb82221dfb27?auto=format&fit=crop&w=800&q=80" alt="Pasta plate" />
          <div class="menu-card-content">
            <h3>Garlic Shrimp Pasta</h3>
            <span class="price">$14.75</span>
            <button class="btn btn-primary">Order now</button>
          </div>
        </article>
        <article class="menu-card">
          <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=800&q=80" alt="Smoothie bowl" />
          <div class="menu-card-content">
            <h3>Acai Smoothie Bowl</h3>
            <span class="price">$9.50</span>
            <button class="btn btn-primary">Order now</button>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section id="about" class="about-section">
    <div class="section-title">
      <h2>About Food Cub</h2>
      <p>Food Cub blends fresh ingredients with bold flavor, served fast in a design-forward experience.</p>
    </div>
    <div class="about-grid">
      <div>
        <p class="about-copy">We are a food brand built for people who love great taste, cool energy, and easy ordering. Every dish is handcrafted with quality ingredients and a modern vibe.</p>
      </div>
      <div class="about-card">
        <h3>Why choose us?</h3>
        <ul>
          <li><span></span>Fast and fresh delivery</li>
          <li><span></span>Bold food flavor</li>
          <li><span></span>Modern restaurant style</li>
          <li><span></span>Daily chef specials</li>
        </ul>
      </div>
    </div>
  </section>

  <footer>
    <p>Powered by DayDesigns</p>
  </footer>

  <script src="script.js"></script>
  <script src="https://storage.ko-fi.com/cdn/scripts/overlay-widget.js"></script>
  <script>
    kofiWidgetOverlay.draw('daydesignsgraphics', {
      'type': 'floating-chat',
      'floating-chat.donateButton.text': 'Support me',
      'floating-chat.donateButton.background-color': '#00b9fe',
      'floating-chat.donateButton.text-color': '#fff'
    });
  </script>
</body>
</html>
