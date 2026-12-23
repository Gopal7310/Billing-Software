<?php

include "includes/db.php";


$result=mysqli_query($conn,
"SELECT * FROM customers"
);


?>


<!DOCTYPE html>
<html>

<head>

<title>Customers</title>

<link rel="stylesheet" href="css/customer.css">

</head>


<body>


<div class="container">


<h2>Customer List</h2>


<a href="add_customer.php">
Add Customer
</a>


<table>


<tr>

<th>ID</th>
<th>Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result)){

?>


<tr>

<td>
<?= $row['id']; ?>
</td>


<td>
<?= $row['customer_name']; ?>
</td>


<td>
<?= $row['mobile']; ?>
</td>


<td>
<?= $row['email']; ?>
</td>


<td>
<?= $row['address']; ?>
</td>


<td>

<a href="delete_customer.php?id=<?=$row['id'];?>">
Delete
</a>


</td>


</tr>


<?php } ?>


</table>


</div>


</body>
</html>