<?php
require_once __DIR__ . '/../session.php';
?>
<nav class="navbar">
  <div class="logo"><a href="index.html">MobileCare Pro</a></div>
  <ul class="nav-links">
    <li><a href="index.html">Home</a></li>
  
    <li><a href="services.html">Services</a>
  </li><li><a href="brands.html">Brands</a></li>
    <li><a href="booking.php">Book Repair</a></li>
    <li><a href="tracking.php">Track Repair</a></li>
    <li><a href="products.php">Shop</a></li>
    <li><a href="contact.html">Contact</a></li>
      <li><a href="about.html">About</a></li>
      <a href="login.php">Admin Login</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <li><a href="dashboard.php">Dashboard</a></li><li><a href="../backend-php/logout.php">Log out</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>
