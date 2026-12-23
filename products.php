<?php
include "includes/db.php";

$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>

<title>Products</title>

<link rel="stylesheet" href="css/product.css">

</head>

<body>

<div class="container">

<h2>Product List</h2>

<a href="add_product.php">Add New Product</a>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['product_name']; ?></td>

<td><?= $row['category']; ?></td>

<td>₹<?= number_format($row['price'],2); ?></td>

<td><?= $row['stock']; ?></td>

<td>
<a href="edit_product.php?id=<?= $row['id']; ?>">Edit</a> |
<a href="delete_product.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>