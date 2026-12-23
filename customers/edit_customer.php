<?php
include "../includes/auth.php";
include "../includes/db.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM customers WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$message = "";

if(isset($_POST['update'])){

    $name = mysqli_real_escape_string($conn,$_POST['customer_name']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $update = "UPDATE customers SET
                customer_name='$name',
                mobile='$mobile',
                email='$email',
                address='$address'
                WHERE id='$id'";

    if(mysqli_query($conn,$update)){
        header("Location: customer_list.php");
        exit;
    }else{
        $message = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Customer</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="content">

<h2>Edit Customer</h2>

<?php
if($message!=""){
    echo "<p style='color:red'>$message</p>";
}
?>

<form method="POST">

<label>Name</label>
<input type="text" name="customer_name"
value="<?php echo $row['customer_name']; ?>" required>

<label>Mobile</label>
<input type="text" name="mobile"
value="<?php echo $row['mobile']; ?>" required>

<label>Email</label>
<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<label>Address</label>
<textarea name="address"><?php echo $row['address']; ?></textarea>

<br><br>

<button name="update">Update Customer</button>

</form>

</div>

</body>
</html>