<?php

include "includes/db.php";


// Total Products

$product_query = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products"
);

$product = mysqli_fetch_assoc($product_query);



// Total Customers

$customer_query = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM customers"
);

$customers = mysqli_fetch_assoc($customer_query);




// Total Bills

$bill_query = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bills"
);

$bills = mysqli_fetch_assoc($bill_query);




// Total Sales

$sales_query = mysqli_query($conn,
"SELECT SUM(total_amount) AS total FROM bills"
);

$sales = mysqli_fetch_assoc($sales_query);


?>


<!DOCTYPE html>
<html>

<head>

<title>Reports</title>

<style>

body{

font-family:Arial;
background:#f4f6f9;

}


.container{

width:90%;
margin:40px auto;

}


.cards{

display:flex;
gap:20px;

}


.card{

background:white;
padding:30px;
width:220px;
text-align:center;
border-radius:10px;
box-shadow:0 0 10px #ccc;

}


.card h2{

color:#1e88e5;

}


.card p{

font-size:30px;
font-weight:bold;

}


</style>


</head>


<body>


<div class="container">


<h1>Business Reports</h1>



<div class="cards">



<div class="card">

<h2>Products</h2>

<p>

<?= $product['total']; ?>

</p>

</div>



<div class="card">

<h2>Customers</h2>

<p>

<?= $customers['total']; ?>

</p>

</div>




<div class="card">

<h2>Bills</h2>

<p>

<?= $bills['total']; ?>

</p>

</div>




<div class="card">

<h2>Total Sales</h2>

<p>

₹<?= $sales['total'] ?? 0; ?>

</p>

</div>



</div>


</div>


</body>

</html>