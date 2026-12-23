<?php

include "includes/db.php";


$result=mysqli_query($conn,

"SELECT cart.*,products.product_name

FROM cart

JOIN products

ON cart.product_id=products.id"

);


?>


<!DOCTYPE html>
<html>

<head>

<title>Cart</title>

</head>


<body>


<h2>Billing Cart</h2>


<table border="1">


<tr>

<th>Product</th>
<th>Quantity</th>
<th>Price</th>
<th>Total</th>
<th>Action</th>

</tr>



<?php

$grand_total=0;


while($row=mysqli_fetch_assoc($result)){


$total=$row['quantity']*$row['price'];

$grand_total += $total;


?>


<tr>

<td>
<?= $row['product_name']; ?>
</td>


<td>
<?= $row['quantity']; ?>
</td>


<td>
₹<?= $row['price']; ?>
</td>


<td>
₹<?= $total; ?>
</td>


<td>

<a href="remove_cart.php?id=<?=$row['id'];?>">
Remove
</a>

</td>


</tr>



<?php } ?>


</table>


<h2>

Grand Total:
₹<?= $grand_total; ?>

</h2>


<a href="checkout.php">
Generate Bill
</a>


</body>

</html>