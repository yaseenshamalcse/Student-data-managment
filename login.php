<?php
session_start();
include "connect.php";

if(isset($_POST['login'])){
 $u=$_POST['username'];
 $p=$_POST['password'];

 $q=mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
 if(mysqli_num_rows($q)>0){
   $_SESSION['user']=$u;
   header("Location: dashboard.php");
 }else{
   echo "Login Failed";
 }
}
?>

<link rel="stylesheet" href="style.css">

<h2 style="color: white;">WELLCOME TO STUDENTS MANAGEMENT SYSTEM</h2>
<form method="post">
  <img src="image/login.png" alt="#">
<h2 style="color: white;">Login</h2>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>