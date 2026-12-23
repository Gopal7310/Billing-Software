<?php
include "includes/db.php";
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if(isset($_POST['save'])){

    $supplier_name = mysqli_real_escape_string($conn,$_POST['supplier_name']);
    $contact_person = mysqli_real_escape_string($conn,$_POST['contact_person']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $gst_no = mysqli_real_escape_string($conn,$_POST['gst_no']);

    $query = "INSERT INTO suppliers
    (supplier_name,contact_person,mobile,email,address,gst_no)
    VALUES
    ('$supplier_name','$contact_person','$mobile','$email','$address','$gst_no')";

    if(mysqli_query($conn,$query)){
        echo "<script>
        alert('Supplier Added Successfully');
        window.location='suppliers.php';
        </script>";
    }else{
        echo mysqli_error($conn);
    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Supplier</title>
<link rel="stylesheet" href="CSS/supplier.css">
</head>
<body>

<div class="container">

<h2>Add Supplier</h2>

<form method="POST">

<input type="text" name="supplier_name" placeholder="Supplier Name" required>

<input type="text" name="contact_person" placeholder="Contact Person">

<input type="text" name="mobile" placeholder="Mobile Number">

<input type="email" name="email" placeholder="Email">

<input type="text" name="gst_no" placeholder="GST Number">

<textarea name="address" placeholder="Address"></textarea>

<button type="submit" name="save">Save Supplier</button>

</form>

</div>

</body>
</html>