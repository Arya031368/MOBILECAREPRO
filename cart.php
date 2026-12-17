<!DOCTYPE html>

<html>
<head>
<title>Shopping Cart</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<?php require_once __DIR__ . '/../session.php'; ?>

<nav class="navbar"><div class="logo"><a href="index.html">MobileCare Pro</a></div><ul class="nav-links"><li><a href="index.html">Home</a></li><li><a href="booking.php">Book Repair</a></li><li><a href="tracking.php">Tracking</a></li><li><a href="products.php">Shop</a></li><?php if (!empty($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><li><a href="../backend-php/logout.php">Log out</a></li><?php else: ?><li><a href="login.php">Login</a></li><?php endif; ?></ul></nav>

<section class="section">

<h1>Your Cart</h1>

<div id="cartItems"></div>

<br>

<a href="checkout.php" class="btn">
Proceed To Checkout
</a>

</section>

<script>

let cart=
JSON.parse(localStorage.getItem("mobilecare-cart"))
|| [];

let html="";

let total=0;

cart.forEach(item=>{

total+=item.price;

html+=`

<div class="card">

<h3>${item.name}</h3>

<p>₹${item.price}</p>

</div>

`;

});

html+=`<h2>Total : ₹${total}</h2>`;

document.getElementById("cartItems").innerHTML=html;

</script>
<script src="theme.js"></script>
</body>
</html>
