<?php

include "includes/db.php";

session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}


if(isset($_POST['add'])){


$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$address = $_POST['address'];


$query="INSERT INTO customers
(customer_name,mobile,email,address)
VALUES
('$name','$mobile','$email','$address')";


if(mysqli_query($conn,$query)){

echo "<script>
alert('Customer Added Successfully');
window.location='customers.php';
</script>";

}

else{

echo mysqli_error($conn);

}


}

?>


<!DOCTYPE html>
<html>

<head>

<title>Add Customer</title>

<link rel="stylesheet" href="css/customer.css">

</head>


<body>


<div class="box">

<h2>Add Customer</h2>


<form method="post">


<input type="text"
name="name"
placeholder="Customer Name"
required>


<input type="text"
name="mobile"
placeholder="Mobile Number"
required>


<input type="email"
name="email"
placeholder="Email">


<textarea name="address"
placeholder="Address"></textarea>


<button name="add">
Add Customer
</button>


</form>


</div>


</body>
</html>