<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$customers = mysqli_query($conn,"SELECT * FROM customers ORDER BY customer_name");

$products = mysqli_query($conn,"SELECT * FROM products ORDER BY product_name");

$invoice_no = "INV-".date("Ymd")."-".rand(1000,9999);
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Bill</title>

<link rel="stylesheet" href="CSS/billing.css">

</head>

<body>

<div class="container">

<h2>Create New Bill</h2>

<form action="save_bill.php" method="POST">

<div class="row">

<div class="col">

<label>Invoice No</label>

<input type="text" name="invoice_no"
value="<?php echo $invoice_no;?>"
readonly>

</div>

<div class="col">

<label>Date</label>

<input type="date"
name="bill_date"
value="<?php echo date('Y-m-d');?>">

</div>

</div>

<label>Customer</label>

<select name="customer_id" required>

<option value="">Select Customer</option>

<?php while($c=mysqli_fetch_assoc($customers)){ ?>

<option value="<?= $c['id'];?>">

<?= $c['customer_name'];?>

</option>

<?php } ?>

</select>

<table id="billTable">

<thead>

<tr>

<th>Product</th>

<th>Price</th>

<th>Qty</th>

<th>Total</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<tr>

<td>
    <select name="product_id[]" class="product">

<option value="">Select Product</option>

<?php
mysqli_data_seek($products,0);

while($p=mysqli_fetch_assoc($products)){
?>

<option
value="<?= $p['id'];?>"
data-price="<?= $p['selling_price'];?>"
data-barcode="<?= $p['barcode'];?>">

<?= $p['product_name'];?>

</option>

<?php } ?>

</select>

</td>

<td>

<input type="number"
name="price[]"
class="price"
readonly>

</td>

<td>

<input type="number"
name="qty[]"
class="qty"
value="1">

</td>

<td>

<input type="number"
name="total[]"
class="total"
readonly>

</td>

<td>

<button type="button"
class="remove">

X

</button>

</td>

</tr>

</tbody>

</table>

<button type="button"
id="addRow">

+ Add Product

</button>

<hr>

<div class="summary">

<label>Subtotal</label>

<input type="number"
id="subtotal"
name="subtotal"
readonly>

<label>GST (%)</label>

<input type="number"
id="gst"
name="gst"
value="18">

<label>Discount</label>

<input type="number"
id="discount"
name="discount"
value="0">

<label>Grand Total</label>

<input type="number"
id="grand_total"
name="grand_total"
readonly>

</div>
<hr>

<label><b>Scan Barcode</b></label>

<input
type="text"
id="barcode"
placeholder="Scan Barcode Here"
autocomplete="off">

<br><br>

<label>Payment Mode</label>

<select name="payment_mode">

<option value="Cash">Cash</option>

<option value="UPI">UPI</option>

<option value="Card">Card</option>

<option value="Bank Transfer">Bank Transfer</option>

</select>

<br><br>

<button type="submit" name="save">

Save Bill

</button>

</form>

</div>

<script src="JS/billing.js"></script>
<script src="JS/barcode.js"></script>

</body>

</html>