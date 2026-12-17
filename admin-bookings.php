<?php

include("../db.php");

$sql = "SELECT * FROM bookings ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Repair Bookings</title>

    <style>
      <link rel="stylesheet" href="../frontend/style.css">
  
    </style>

</head>
<body>

<nav class="navbar">
    <div class="logo">MobileCare Pro Admin</div>
</nav>

<section class="section">

<h1>Repair Bookings</h1>

<table class="booking-table">
...
</table>

</section>

<h1>Repair Bookings</h1>

<table>

<tr>
<th>ID</th>
<th>Brand</th>
<th>Model</th>
<th>Issue</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['brand']; ?></td>
<td><?php echo $row['model']; ?></td>
<td><?php echo $row['issue']; ?></td>
<td><?php echo $row['booking_date']; ?></td>
<td><?php echo $row['booking_time']; ?></td>
<td><?php echo $row['status']; ?></td>

</tr>

<?php
}
?>

</table>

</body>
</html>