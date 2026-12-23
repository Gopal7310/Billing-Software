<?php
include "includes/db.php";
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['add'])){

    $product_name = mysqli_real_escape_string($conn,$_POST['product_name']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $product_code = mysqli_real_escape_string($conn,$_POST['product_code']);
    $barcode = mysqli_real_escape_string($conn,$_POST['barcode']);
    $hsn_code = mysqli_real_escape_string($conn,$_POST['hsn_code']);
    $gst_rate = $_POST['gst_rate'];
    $purchase_price = $_POST['purchase_price'];
    $selling_price = $_POST['selling_price'];
    $stock = $_POST['stock'];

    $price = $selling_price;

    $query = "INSERT INTO products
    (product_name,category,product_code,barcode,hsn_code,gst_rate,purchase_price,selling_price,price,stock)
    VALUES
    ('$product_name','$category','$product_code','$barcode','$hsn_code','$gst_rate','$purchase_price','$selling_price','$price','$stock')";

    if(mysqli_query($conn,$query)){
        echo "<script>
        alert('Product Added Successfully');
        window.location='products.php';
        </script>";
    }else{
        die("Database Error : ".mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="css/product.css">
</head>
<body>

<div class="box">

<h2>Add Product</h2>

<form method="POST">

<label>Product Name</label>
<input type="text" name="product_name" required>

<label>Category</label>
<input type="text" name="category" required>

<label>Product Code</label>
<input type="text" name="product_code" required>

<label>Barcode</label>
<input type="text" name="barcode" required>

<label>HSN Code</label>
<input type="text" name="hsn_code">

<label>GST Rate</label>
<input type="number" step="0.01" name="gst_rate" value="18">

<label>Purchase Price</label>
<input type="number" step="0.01" name="purchase_price" required>

<label>Selling Price</label>
<input type="number" step="0.01" name="selling_price" required>

<label>Opening Stock</label>
<input type="number" name="stock" required>

<button type="submit" name="add">Add Product</button>

</form>

</div>

</body>
</html>