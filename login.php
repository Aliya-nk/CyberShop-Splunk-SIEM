<?php
session_start();
include "config/logger.php";
include "config/database.php";
writeLog("LOGIN_PAGE_OPENED","login.php loaded");
if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";
$result=$conn->query($sql);

if($result->num_rows>0){

$user=$result->fetch_assoc();

if(password_verify($password,$user['password'])){

$_SESSION['user']=$user['fullname'];
writeLog(
    "LOGIN_SUCCESS",
    "User ".$email." logged in successfully"
);
header("Location: dashboard.php");
exit();

}else{
writeLog(
    "LOGIN_FAILED_WRONG_PASSWORD",
    "User ".$email." entered wrong password"
);
echo "<script>alert('Wrong Password');</script>";
}

}else{
 writeLog(
    "LOGIN_FAILED_USER_NOT_FOUND",
    "User ".$email." does not exist"
);
echo "<script>alert('User Not Found');</script>";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>

<body>

<h2>CyberShop Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<input type="submit" name="login" value="Login">

</form>

</body>
</html>
