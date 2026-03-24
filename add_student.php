<?php
include "connect.php";

if(isset($_POST['save'])){

 $n = $_POST['name'];
 $fn = $_POST['father_name'];
 $a = $_POST['age'];
 $e = $_POST['email'];
 $s = $_POST['class'];
 $de = $_POST['address'];
 $d = $_POST['date_of_birth'];
 $bg = $_POST['blood_group'];

 mysqli_query($conn,"INSERT INTO students
 (name, father_name, age, email, class, address, date_of_birth,blood_group)
 VALUES ('$n','$fn','$a','$e','$s','$de','$d','$bg')");

 header("Location: view_students.php");
}
?>

<link rel="stylesheet" href="style.css">

<form method="post">
<h2 style="color:rgb(255, 255, 255) ;">Student Registeration </h2>

<input name="name" placeholder="Name" required>
<input name="father_name" placeholder="Father Name" required>
<input name="age" placeholder="Age" required>
<input name="email" placeholder="Email" required>
<input name="class" placeholder="Class" required>
<input name="address" placeholder="Address" required>
<input name="blood_group" placeholder="Blood Group" required>

<input type="date" name="date_of_birth" required>

<button name="save">Register</button>
</form>
