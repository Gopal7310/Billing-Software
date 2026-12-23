<?php
include "includes/db.php";

session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn,"SELECT * FROM suppliers");

if(!$result){
    die("Database Error : ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Suppliers</title>

<link rel="stylesheet" href="CSS/supplier.css">

</head>

<body>

<div class="container">

<h2>Supplier List</h2>

<a class="btn" href="add_supplier.php">+ Add Supplier</a>

<table border="1" cellpadding="10" cellspacing="0">

<tr>

<th>ID</th>
<th>Supplier</th>
<th>Contact Person</th>
<th>Mobile</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['supplier_name']; ?></td>

<td><?= $row['contact_person']; ?></td>

<td><?= $row['mobile']; ?></td>

<td><?= $row['email']; ?></td>

<td><?= $row['address']; ?></td>

<td>

<a href="edit_supplier.php?id=<?= $row['id']; ?>">Edit</a> |

<a href="delete_supplier.php?id=<?= $row['id']; ?>"
onclick="return confirm('Delete Supplier?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>