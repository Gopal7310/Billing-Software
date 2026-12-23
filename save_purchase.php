<?php

include "includes/db.php";

$supplier_id=$_POST['supplier_id'];

$invoice_no=$_POST['invoice_no'];

$purchase_date=$_POST['purchase_date'];

$product_id=$_POST['product_id'];

$quantity=$_POST['quantity'];

$price=$_POST['price'];

$total=$quantity*$price;

mysqli_query($conn,

"INSERT INTO purchases

(supplier_id,invoice_no,purchase_date,grand_total)

VALUES

('$supplier_id','$invoice_no','$purchase_date','$total')"

);

$purchase_id=mysqli_insert_id($conn);

mysqli_query($conn,

"INSERT INTO purchase_items

(purchase_id,product_id,quantity,price,total)

VALUES

('$purchase_id','$product_id','$quantity','$price','$total')"

);

mysqli_query($conn,

"UPDATE products

SET quantity=quantity+$quantity

WHERE id='$product_id'"

);

echo "<script>

alert('Purchase Saved Successfully');

window.location='purchases.php';

</script>";

?>