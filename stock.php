<?php

include "includes/db.php";


$result = mysqli_query($conn,

"SELECT * FROM products"

);


if(!$result){

    die(mysqli_error($conn));

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Stock Management</title>

<link rel="stylesheet" href="css/product.css">

</head>


<body>


<div class="container">


<h2>Stock Management</h2>



<table>


<tr>

<th>ID</th>
<th>Product Name</th>
<th>Category</th>
<th>Price</th>
<th>Available Stock</th>
<th>Status</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result)){


?>


<tr>


<td>
<?= $row['id']; ?>
</td>


<td>
<?= $row['product_name']; ?>
</td>


<td>
<?= $row['category']; ?>
</td>


<td>
₹<?= $row['price']; ?>
</td>


<td>
<?= $row['quantity']; ?>
</td>



<td>


<?php

if($row['quantity']<=5){

echo "Low Stock";

}

else{

echo "Available";

}

?>


</td>


</tr>


<?php } ?>


</table>


</div>


</body>

</html>