<?php
include "config/logger.php";
include 'config/database.php';
writeLog("PRODUCT_PAGE_VIEW","Products page opened");
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Products</h1>

<?php
while($row = $result->fetch_assoc()){
?>
    <div style="border:1px solid #ccc;padding:15px;margin:10px;">
        <h3><?php echo $row['name']; ?></h3>
        <p>Price: ₹<?php echo $row['price']; ?></p>
        <p><?php echo $row['description']; ?></p>
<a href="cart.php?name=<?php echo urlencode($row['name']); ?>&price=<?php echo urlencode($row['price']); ?>">
    <button>Add to Cart</button>
</a>        
    </div>
<?php
}
?>

</body>
</html>
