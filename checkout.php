<?php
include 'config/logger.php';
include 'config/database.php';

$product = $_GET['name'] ?? '';
$price = $_GET['price'] ?? '';

if(isset($_POST['place_order']))
{
writeLog("CHECKOUT_STARTED","Checkout form submitted");
    $product = $_POST['product'];
    $price = $_POST['price'];
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];

    $sql = "INSERT INTO orders(product_name,price,customer_name,customer_email)
            VALUES('$product','$price','$customer_name','$customer_email')";

    if(mysqli_query($conn,$sql))
    {
writeLog(
    "ORDER_PLACED",
    "Customer=".$customer_name.
    " Product=".$product.
    " Price=".$price
);
        echo "<h2>Order Placed Successfully!</h2>";
        echo "<a href='products.php'>Back to Products</a>";
        exit();
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
</head>
<body>

<h1>Checkout</h1>

<p><b>Product:</b> <?php echo $product; ?></p>
<p><b>Price:</b> ₹<?php echo $price; ?></p>

<form method="POST">

<input type="hidden" name="product" value="<?php echo $product; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">

<label>Your Name</label><br>
<input type="text" name="customer_name" required><br><br>

<label>Email</label><br>
<input type="email" name="customer_email" required><br><br>

<input type="submit" name="place_order" value="Place Order">

</form>

</body>
</html>
