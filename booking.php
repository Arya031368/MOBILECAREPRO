<?php
require_once __DIR__ . '/../session.php';
require_login();
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$userName = $_SESSION['user_name'] ?? 'Customer';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Mobile Repair - MobileCare Pro</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header class="app-header">
  <a class="brand" href="dashboard.php"><span class="brand-mark">M</span><span>MobileCare <b>Pro</b><small>DEVICE CARE, DONE RIGHT</small></span></a>
  <nav><a href="dashboard.php">Dashboard</a><a href="booking.php">Book Repair</a><a href="tracking.php">Tracking</a><a href="products.php">Shop</a><span class="nav-user"><?php echo h($userName); ?></span><a class="btn btn-outline btn-small" href="../backend-php/logout.php">Log out</a></nav>
</header>
<section class="section">
<h1>Book Mobile Repair</h1>
<form id="bookingForm" action="../backend-php/create-booking.php" method="POST" enctype="multipart/form-data">
<select name="brand" required><option value="">Select Brand</option><option>Apple</option><option>Samsung</option><option>OnePlus</option><option>Xiaomi</option><option>Realme</option><option>Vivo</option><option>Oppo</option></select>
<!-- <input type="text" name="model" placeholder="Model Name" required> -->
<select name="issue" required><option value="">Select Issue</option><option>Screen Broken</option><option>Battery Issue</option><option>Charging Problem</option><option>Camera Problem</option><option>Speaker Issue</option><option>Water Damage</option></select>
<input type="date" name="booking-date" min="<?php echo date('Y-m-d'); ?>" required>
<input type="time" name="booking_time" required>
<label for="repair_image">Optional repair image</label><input id="repair_image" type="file" name="repair_image" accept="image/jpeg,image/png,image/webp">
<button type="submit">Book Repair</button>
</form>
</section><script src="theme.js"></script>
</body></html>
