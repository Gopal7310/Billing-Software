<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}



$query = "

SELECT bills.*, 
customers.customer_name

FROM bills

JOIN customers

ON bills.customer_id = customers.id

ORDER BY bills.id DESC

";



$result=mysqli_query($conn,$query);



if(!$result){

    die("Query Error : ".mysqli_error($conn));

}

?>


<!DOCTYPE html>
<html>

<head>

<title>All Bills</title>


<style>


body{

font-family:Arial;

background:#f4f6f9;

}



.container{

width:90%;

margin:40px auto;

background:white;

padding:20px;

border-radius:10px;

}



table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}



th,td{

border:1px solid #ddd;

padding:12px;

text-align:center;

}



th{

background:#1e88e5;

color:white;

}



a{

background:#1e88e5;

color:white;

padding:7px 10px;

text-decoration:none;

border-radius:5px;

margin:2px;

display:inline-block;

}



.delete{

background:red;

}


.create{

margin-bottom:15px;

display:inline-block;

}



</style>


</head>


<body>


<div class="container">


<h2>All Bills</h2>



<a class="create" href="create_bill.php">

Create New Bill

</a>




<table>


<tr>

<th>ID</th>

<th>Invoice No</th>

<th>Customer</th>

<th>Grand Total</th>

<th>Date</th>

<th>Payment</th>

<th>Action</th>

</tr>




<?php


if(mysqli_num_rows($result)>0){



while($row=mysqli_fetch_assoc($result)){



?>



<tr>


<td>

<?= $row['id']; ?>

</td>



<td>

<?= $row['invoice_no']; ?>

</td>



<td>

<?= $row['customer_name']; ?>

</td>



<td>

₹<?= number_format($row['grand_total'],2); ?>

</td>



<td>

<?= $row['bill_date']; ?>

</td>



<td>

<?= $row['payment_mode']; ?>

</td>



<td>


<a href="view_bill.php?id=<?= $row['id']; ?>">

View

</a>



<a href="invoice_pdf.php?id=<?= $row['id']; ?>">

PDF

</a>




<a class="delete"

href="delete_bill.php?id=<?= $row['id']; ?>"

onclick="return confirm('Delete this bill?')">

Delete

</a>



</td>


</tr>



<?php

}

}

else{


echo "

<tr>

<td colspan='7'>

No Bills Found

</td>

</tr>

";


}


?>


</table>



</div>


</body>

</html>