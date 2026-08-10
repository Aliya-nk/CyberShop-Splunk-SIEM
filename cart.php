<?php
include "config/logger.php";
$name = isset($_GET['name']) ? $_GET['name'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>

<h2>Your Cart</h2>

<?php
if($name != "" && $price != "")
{
    echo "<p><strong>Product:</strong> $name</p>";
writeLog("ADD_TO_CART","Product=".$name);
    echo "<p><strong>Price:</strong> ₹$price</p>";
}
else
{
    echo "<p>Your cart is empty.</p>";
}
?>
<a href="checkout.php?name=<?php echo urlencode($name); ?>&price=<?php echo urlencode($price); ?>">
    <button>Proceed to Checkout</button>
</a>

<br><br>

<a href="products.php">Continue Shopping</a>

</body>
</html>
