<?php
include "../config/database.php";

$sql = "SELECT * FROM orders ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Orders</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
border:1px solid #ccc;
padding:12px;
text-align:center;
}

th{
background:#007BFF;
color:white;
}

a{
text-decoration:none;
}

</style>

</head>

<body>

<h1>Customer Orders</h1>

<table>

<tr>

<th>ID</th>
<th>Product</th>
<th>Price</th>
<th>Customer</th>
<th>Email</th>
<th>Date</th>

</tr>

<?php

while($row=$result->fetch_assoc())
{

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['product_name']."</td>";

echo "<td>₹".$row['price']."</td>";

echo "<td>".$row['customer_name']."</td>";

echo "<td>".$row['customer_email']."</td>";

echo "<td>".$row['order_date']."</td>";

echo "</tr>";

}

?>

</table>

<br>

<a href="index.php">⬅ Back to Admin Dashboard</a>

</body>
</html>
