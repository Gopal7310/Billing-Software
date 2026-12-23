<?php
include "../includes/auth.php";
include "../includes/db.php";

$message="";

if(isset($_POST['save'])){

    $supplier_name=mysqli_real_escape_string($conn,$_POST['supplier_name']);
    $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $address=mysqli_real_escape_string($conn,$_POST['address']);

    $sql="INSERT INTO suppliers(supplier_name,mobile,email,address)
          VALUES('$supplier_name','$mobile','$email','$address')";

    if(mysqli_query($conn,$sql)){
        $message="Supplier Added Successfully.";
    }else{
        $message=mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Supplier</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="content">

<h2>Add Supplier</h2>

<?php
if($message!=""){
    echo "<p style='color:green;'>$message</p>";
}
?>

<form method="POST">

<label>Supplier Name</label>
<input type="text" name="supplier_name" required>

<label>Mobile</label>
<input type="text" name="mobile" maxlength="10" required>

<label>Email</label>
<input type="email" name="email">

<label>Address</label>
<textarea name="address"></textarea>

<br><br>

<button name="save">Save Supplier</button>

</form>

</div>

</body>
</html>