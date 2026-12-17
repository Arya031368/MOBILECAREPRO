<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<?php require_once __DIR__ . '/../session.php'; require_login(); ?>

<nav class="navbar"><div class="logo"><a href="index.html">MobileCare Pro</a></div><ul class="nav-links"><li><a href="dashboard.php">Dashboard</a></li><li><a href="booking.php">Book Repair</a></li><li><a href="tracking.php">Tracking</a></li><li><a href="products.php">Shop</a></li><li><a href="../backend-php/logout.php">Log out</a></li></ul></nav>

<section class="section">

<h1>Checkout</h1>

<form action="../backend-php/create-order.php" method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="text"
name="address"
placeholder="Address"
required>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<input
type="number"
name="total"
placeholder="Total Amount"
value="1500"
required>

<select name="payment" required>

<option value="">Select Payment Method</option>

<option value="COD">Cash On Delivery</option>

<option value="UPI">UPI</option>

<option value="Credit Card">Credit Card</option>

</select>

<button type="submit">
Place Order
</button>

</form>

</section>
<script src="theme.js"></script>
</body>
</html>