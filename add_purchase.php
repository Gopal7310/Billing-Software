<?php

include "includes/db.php";

session_start();

if(!isset($_SESSION['admin_id'])){

header("Location: login.php");

exit;

}

$suppliers=mysqli_query($conn,"SELECT * FROM suppliers");

$products=mysqli_query($conn,"SELECT * FROM products");

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Purchase</title>

<link rel="stylesheet" href="CSS/purchase.css">

</head>

<body>

<div class="container">

<h2>New Purchase</h2>

<form action="save_purchase.php" method="POST">

<label>Supplier</label>

<select name="supplier_id" required>

<?php while($s=mysqli_fetch_assoc($suppliers)){ ?>

<option value="<?= $s['id']; ?>">

<?= $s['supplier_name']; ?>

</option>

<?php } ?>

</select>

<label>Invoice Number</label>

<input type="text" name="invoice_no" required>

<label>Purchase Date</label>

<input type="date" name="purchase_date" required>

<label>Product</label>

<select name="product_id">

<?php while($p=mysqli_fetch_assoc($products)){ ?>

<option value="<?= $p['id']; ?>">

<?= $p['product_name']; ?>

</option>

<?php } ?>

</select>

<label>Quantity</label>

<input type="number" name="quantity" required>

<label>Purchase Price</label>

<input type="number" name="price" required>

<button type="submit" name="save">

Save Purchase

</button>

</form>

</div>

</body>

</html>