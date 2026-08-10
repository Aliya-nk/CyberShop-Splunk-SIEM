x<?php
include "config/logger.php";
include "config/database.php";
if(isset($_POST['register'])){

$fullname=$_POST['fullname'];
$email=$_POST['email'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql="INSERT INTO users(fullname,email,password)
VALUES('$fullname','$email','$password')";

if($conn->query($sql)){

    writeLog(
        "USER_REGISTERED",
        "New user registered: ".$email
    );

    echo "<script>alert('Registration Successful');</script>";

}else{

    writeLog(
        "REGISTRATION_FAILED",
        "Registration failed for ".$email
    );

    echo "<script>alert('Registration Failed');</script>";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>

<body>

<h2>CyberShop Registration</h2>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required><br><br>

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<input type="submit" name="register" value="Register">

</form>

</body>
</html>
