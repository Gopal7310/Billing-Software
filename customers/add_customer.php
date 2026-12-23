<?php
include "../includes/auth.php";
include "../includes/db.php";

$msg = "";

if(isset($_POST['save']))
{
    $name = mysqli_real_escape_string($conn,$_POST['customer_name']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $sql = "INSERT INTO customers(customer_name,mobile,email,address)
            VALUES('$name','$mobile','$email','$address')";

    if(mysqli_query($conn,$sql))
    {
        $msg = "Customer Added Successfully.";
    }
    else
    {
        $msg = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="content">

<h2>Add Customer</h2>

<?php
if($msg!="")
{
    echo "<p style='color:green;'>$msg</p>";
}
?>

<form method="POST">

<label>Customer Name</label><br>
<input type="text" name="customer_name" required><br><br>

<label>Mobile</label><br>
<input type="text" name="mobile" maxlength="10" required><br><br>

<label>Email</label><br>
<input type="email" name="email"><br><br>

<label>Address</label><br>
<textarea name="address"></textarea><br><br>

<button type="submit" name="save">Save Customer</button>

</form>

</div>

</body>
</html>