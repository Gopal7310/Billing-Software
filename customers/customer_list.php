<?php
include "../includes/auth.php";
include "../includes/db.php";

$result = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Customer List</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="content">

<h2>Customer List</h2>

<a href="add_customer.php" class="btn">+ Add Customer</a>

<br><br>

<table border="1" width="100%" cellspacing="0" cellpadding="10">

<tr>

<th>ID</th>
<th>Customer Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['address']; ?></td>

<td>

<a href="edit_customer.php?id=<?php echo $row['id']; ?>">Edit</a> |

<a href="delete_customer.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this customer?')">Delete</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" align="center">

No Customer Found

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>