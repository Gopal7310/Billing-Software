<?php

include "includes/db.php";


$bill_id = $_GET['id'];



$bill = mysqli_query($conn,

"SELECT bills.*,customers.*

FROM bills

JOIN customers

ON bills.customer_id=customers.id

WHERE bills.id=$bill_id"

);



$data=mysqli_fetch_assoc($bill);



$items=mysqli_query($conn,

"SELECT bill_items.*,products.product_name

FROM bill_items

JOIN products

ON bill_items.product_id=products.id

WHERE bill_id=$bill_id"

);


?>


<!DOCTYPE html>
<html>

<head>

<title>Invoice</title>

<link rel="stylesheet" href="css/invoice.css">

</head>


<body>


<div class="invoice">


<h1>
Traders Billing Software
</h1>


<hr>


<h3>Customer Details</h3>

<p>
Name:
<?= $data['customer_name']; ?>
</p>


<p>
Mobile:
<?= $data['mobile']; ?>
</p>


<p>
Email:
<?= $data['email']; ?>
</p>



<h3>Products</h3>



<table>


<tr>

<th>Product</th>

<th>Quantity</th>

<th>Price</th>

<th>Total</th>

</tr>



<?php while($row=mysqli_fetch_assoc($items)){ ?>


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
₹<?= $row['quantity']*$row['price']; ?>
</td>


</tr>


<?php } ?>


</table>



<h2>

Total Amount:
₹<?= $data['total_amount']; ?>

</h2>



<button onclick="window.print()">

Print Invoice

</button>


</div>



</body>

</html>