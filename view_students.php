<?php
include "connect.php";
$data = mysqli_query($conn,"SELECT * FROM students");
?>
<link rel="stylesheet" href="style.css">
<h2>Registered Students List</h2>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Father Name</th>
<th>Age</th>
<th>Email</th>
<th>Class</th>
<th>Address</th>
<th>Date of Birth</th>
<th>Blood Group</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['father_name'] ?></td>
<td><?= $row['age'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['class'] ?></td>
<td><?= $row['address'] ?></td>
<td><?= $row['date_of_birth'] ?></td>
<td><?= $row['blood_group'] ?></td>
<td>
<a id="act" href="edit_student.php?id=<?= $row['id'] ?>">Edit</a>
<a id="act" href="delete_student.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
