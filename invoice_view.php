<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}


if(!isset($_GET['id'])){

    die("Invalid Invoice");

}


$bill_id = (int)$_GET['id'];



// Bill Data

$billQuery = mysqli_query($conn,"

SELECT 

bills.*,

customers.customer_name,
customers.mobile,
customers.address

FROM bills

JOIN customers

ON bills.customer_id = customers.id

WHERE bills.id='$bill_id'

");



if(!$billQuery){

    die(mysqli_error($conn));

}


$bill=mysqli_fetch_assoc($billQuery);



if(!$bill){

    die("Invoice Not Found");

}



// Company

$companyQuery=mysqli_query($conn,

"SELECT * FROM company_settings LIMIT 1"

);


$company=mysqli_fetch_assoc($companyQuery);



// Items

$itemQuery=mysqli_query($conn,"

SELECT 

bill_items.*,

products.product_name

FROM bill_items

JOIN products

ON bill_items.product_id = products.id

WHERE bill_items.bill_id='$bill_id'

");

?>


<!DOCTYPE html>

<html>

<head>

<title>
Invoice PDF
</title>


<style>


body{

font-family:Arial;

}


.invoice{

width:800px;

margin:auto;

padding:30px;

}



h2{

text-align:center;

}



table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}



td,th{

border:1px solid black;

padding:10px;

}



.total{

width:40%;

margin-left:auto;

}



.btn{

text-align:center;

margin-top:30px;

}



button{

padding:10px 20px;

background:black;

color:white;

border:0;

}



@media print{

.btn{

display:none;

}

}


</style>


</head>


<body>


<div class="invoice">


<h2>

<?php echo $company['company_name']; ?>

</h2>


<center>

<?php echo $company['address']; ?>

<br>

Mobile :
<?php echo $company['phone']; ?>

<br>

GST :
<?php echo $company['gst']; ?>

</center>



<table>

<tr>


<td>

<b>Customer</b><br>

<?php echo $bill['customer_name']; ?>

<br>

<?php echo $bill['mobile']; ?>

<br>

<?php echo $bill['address']; ?>


</td>



<td>

<b>Invoice</b><br>

<?php echo $bill['invoice_no']; ?>

<br>

<?php echo $bill['bill_date']; ?>


</td>


</tr>

</table>




<table>


<tr>

<th>Product</th>

<th>Qty</th>

<th>Price</th>

<th>Total</th>

</tr>



<?php while($item=mysqli_fetch_assoc($itemQuery)){ ?>


<tr>


<td>

<?php echo $item['product_name']; ?>

</td>


<td>

<?php echo $item['quantity']; ?>

</td>


<td>

₹<?php echo number_format($item['price'],2); ?>

</td>


<td>

₹<?php echo number_format($item['total'],2); ?>

</td>


</tr>


<?php } ?>


</table>





<table class="total">


<tr>

<td>Subtotal</td>

<td>

₹<?php echo $bill['subtotal']; ?>

</td>

</tr>



<tr>

<td>

GST <?php echo $bill['gst']; ?>%

</td>


<td>

₹<?php echo ($bill['subtotal']*$bill['gst'])/100; ?>

</td>


</tr>



<tr>

<td>

Discount

</td>


<td>

₹<?php echo $bill['discount']; ?>

</td>


</tr>




<tr>

<th>

Grand Total

</th>


<th>

₹<?php echo $bill['grand_total']; ?>

</th>


</tr>


</table>




<h3 style="text-align:center;margin-top:40px">

Thank You For Your Purchase

</h3>




<div class="btn">


<button onclick="window.print()">

Save PDF / Print

</button>


</div>



</div>


</body>

</html>