<?php

include("../db.php");

$sql = "SELECT * FROM notifications ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if(!$result)
{
    die("Database Error: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result))
{
    echo $row['message'];
    echo "<br>";
}
?>