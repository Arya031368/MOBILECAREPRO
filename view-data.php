<?php

include("../db.php");

?>

<!DOCTYPE html>
<html>

<head>

<title>MobileCare Pro Database Records</title>

<style>

body{
font-family:Arial;
padding:20px;
background:#f4f4f4;
}

h1{
color:#0f172a;
}

h2{
background:#0f172a;
color:white;
padding:10px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
margin-bottom:30px;
}

table th,
table td{
border:1px solid #ddd;
padding:10px;
text-align:left;
}

th{
background:#ff7a00;
color:white;
}

</style>

</head>

<body>

<h1>MobileCare Pro Database Dashboard</h1>

<!-- USERS -->

<h2>Users</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Password</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM users");

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['name']."</td>

<td>".$row['email']."</td>

<td>".$row['phone']."</td>

<td>".$row['password']."</td>

</tr>";

}

?>

</table>

<!-- BOOKINGS -->

<h2>Bookings</h2>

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

$result=mysqli_query($conn,"SELECT * FROM bookings");

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['brand']."</td>

<td>".$row['model']."</td>

<td>".$row['issue']."</td>

<td>".$row['booking_date']."</td>

<td>".$row['booking_time']."</td>

<td>".$row['status']."</td>

</tr>";

}

?>

</table>

<!-- PRODUCTS -->

<h2>Products</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM products");

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['name']."</td>

<td>".$row['category']."</td>

<td>".$row['price']."</td>

<td>".$row['stock']."</td>

</tr>";

}

?>

</table>

<!-- ORDERS -->

<h2>Orders</h2>

<table>

<tr>
<th>ID</th>
<th>User ID</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM orders");

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['user_id']."</td>

<td>".$row['total']."</td>

<td>".$row['payment_method']."</td>

<td>".$row['order_status']."</td>

</tr>";

}

?>

</table>

<!-- CONTACT -->

<h2>Contact Messages</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Message</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM contact_message");

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['id']."</td>

<td>".$row['name']."</td>

<td>".$row['email']."</td>

<td>".$row['phone']."</td>

<td>".$row['message']."</td>

</tr>";

}

?>

</table>

</body>
</html>