<?php

include "includes/db.php";
session_start();


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}


if(!isset($_GET['id'])){

    die("Invalid Bill ID");

}


$bill_id = (int)$_GET['id'];



// Bill + Customer

$billQuery = mysqli_query($conn,"

SELECT bills.*, 
customers.customer_name,
customers.mobile,
customers.address

FROM bills

JOIN customers

ON bills.customer_id = customers.id

WHERE bills.id='$bill_id'

");



if(mysqli_num_rows($billQuery)==0){

    die("Bill Not Found");

}


$billData = mysqli_fetch_assoc($billQuery);




// Company Details

$companyQuery=mysqli_query($conn,

"SELECT * FROM company_settings LIMIT 1"

);


$companyData=mysqli_fetch_assoc($companyQuery);




// Items

$items=mysqli_query($conn,"

SELECT bill_items.*, 
products.product_name

FROM bill_items

JOIN products

ON bill_items.product_id=products.id

WHERE bill_items.bill_id='$bill_id'

");


?>


<!DOCTYPE html>
<html>

<head>

<title>Invoice</title>

<link rel="stylesheet" href="CSS/invoice.css">

</head>


<body>


<div class="invoice">


<div class="header">


<h1>

<?= $companyData['company_name'] ?? 'My Company'; ?>

</h1>


<p>

<?= $companyData['address'] ?? ''; ?>

</p>


<p>

Mobile :
<?= $companyData['phone'] ?? ''; ?>

</p>


<p>

GST :
<?= $companyData['gst_no'] ?? ''; ?>

</p>


</div>



<hr>



<div class="row">


<div>


<h3>Customer</h3>


<p>
<?= $billData['customer_name']; ?>
</p>


<p>
<?= $billData['mobile']; ?>
</p>


<p>
<?= $billData['address']; ?>
</p>


</div>



<div style="text-align:right">


<h3>Invoice</h3>


<p>
<?= $billData['invoice_no']; ?>
</p>


<p>
<?= $billData['bill_date']; ?>
</p>


</div>


</div>





<table>


<tr>

<th>Product</th>

<th>Qty</th>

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
₹<?= number_format($row['price'],2); ?>
</td>


<td>
₹<?= number_format($row['total'],2); ?>
</td>


</tr>


<?php } ?>


</table>





<div class="summary">


<p>
Subtotal :
₹<?= number_format($billData['subtotal'],2); ?>
</p>


<p>
GST :
<?= $billData['gst']; ?>%
</p>


<p>
Discount :
₹<?= number_format($billData['discount'],2); ?>
</p>



<h2>

Grand Total :
₹<?= number_format($billData['grand_total'],2); ?>

</h2>


<p>

Payment Mode :
<?= $billData['payment_mode']; ?>

</p>


</div>





<br>



<div class="actions">


<button onclick="window.print()">

Print Invoice

</button>



<a href="invoice_pdf.php?id=<?= $bill_id; ?>">

<button>

Download PDF

</button>

</a>



<a href="email_invoice.php?id=<?= $bill_id; ?>">

<button>

Email Invoice

</button>

</a>



<a href="bills.php">

<button>

Back

</button>

</a>


</div>



</div>


</body>

</html>