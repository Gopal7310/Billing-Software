<?php
include "../includes/auth.php";
include "../includes/db.php";

$result=mysqli_query($conn,"SELECT * FROM suppliers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Supplier List</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="content">

<h2>Supplier List</h2>

<a href="add_supplier.php" class="btn">+ Add Supplier</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Supplier Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['supplier_name']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['address']; ?></td>

<td>

<a href="edit_supplier.php?id=<?php echo $row['id']; ?>">Edit</a> |

<a href="delete_supplier.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Supplier?')">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>