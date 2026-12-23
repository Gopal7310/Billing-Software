<?php

include "includes/db.php";

$result=mysqli_query($conn,

"SELECT purchases.*,

suppliers.supplier_name

FROM purchases

JOIN suppliers

ON purchases.supplier_id=suppliers.id"

);

?>

<!DOCTYPE html>

<html>

<head>

<title>Purchase List</title>

<link rel="stylesheet" href="CSS/purchase.css">

</head>

<body>

<div class="container">

<h2>Purchase History</h2>

<a class="btn" href="add_purchase.php">

New Purchase

</a>

<table>

<tr>

<th>ID</th>

<th>Invoice</th>

<th>Supplier</th>

<th>Date</th>

<th>Total</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['invoice_no']; ?></td>

<td><?= $row['supplier_name']; ?></td>

<td><?= $row['purchase_date']; ?></td>

<td>₹<?= $row['grand_total']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>