<?php

include "includes/db.php";


$product_id=$_POST['product_id'];

$quantity=$_POST['quantity'];



$product=mysqli_query($conn,

"SELECT * FROM products WHERE id='$product_id'"

);


$data=mysqli_fetch_assoc($product);


$price=$data['price'];



mysqli_query($conn,

"INSERT INTO cart(product_id,quantity,price)

VALUES

('$product_id','$quantity','$price')"

);



header("Location: cart.php");


?>