<?php
include "../config/database.php";

$sql = "SELECT id, fullname, email FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Registered Users</title>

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
background:#28a745;
color:white;
}

a{
text-decoration:none;
}

</style>

</head>

<body>

<h1>Registered Users</h1>

<table>

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
</tr>

<?php
while($row = $result->fetch_assoc())
{
echo "<tr>";
echo "<td>".$row['id']."</td>";
echo "<td>".$row['fullname']."</td>";
echo "<td>".$row['email']."</td>";
echo "</tr>";
}
?>

</table>

<br>

<a href="index.php">⬅ Back to Admin Dashboard</a>

</body>
</html>
