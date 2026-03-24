<?php
include "connect.php";
$id = $_GET['id'];
$r = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM students WHERE id = $id")
);
if(isset($_POST['update'])){
 mysqli_query($conn,"UPDATE students SET
  name = '$_POST[name]',
  father_name = '$_POST[father_name]',
  age = '$_POST[age]',
  email = '$_POST[email]',
  class = '$_POST[class]',
  address = '$_POST[address]',
  date_of_birth = '$_POST[date_of_birth]',
  blood_group = '$_POST[blood_group]'
  WHERE id = $id");
  header("Location: view_students.php");
}
?>
<link rel="stylesheet" href="style.css">
<form method="post">
<h2 style="color: green;">Update this Student</h2>
<input name="name" value="<?= $r['name'] ?>" placeholder="Name" required>
<input name="father_name" value="<?= $r['father_name'] ?>" placeholder="Father Name" required>
<input name="age" value="<?= $r['age'] ?>" placeholder="Age" required>
<input name="email" value="<?= $r['email'] ?>" placeholder="Email" required>
<input name="class" value="<?= $r['class'] ?>" placeholder="Class" required>
<input name="address" value="<?= $r['address'] ?>" placeholder="Address" required>
<input type="date" name="date_of_birth" value="<?= $r['date_of_birth'] ?>" placeholder="Date of birh" required>
<input name="blood_group" value="<?= $r['blood_group'] ?>" placeholder="Date of birth" required>
<button name="update">Update</button>
</form>