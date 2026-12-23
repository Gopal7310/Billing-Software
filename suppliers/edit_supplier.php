<?php
include "../includes/auth.php";
include "../includes/db.php";

$id=$_GET['id'];

$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM suppliers WHERE id='$id'"));

if(isset($_POST['update'])){

$name=mysqli_real_escape_string($conn,$_POST['supplier_name']);
$mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$address=mysqli_real_escape_string($conn,$_POST['address']);

mysqli_query($conn,"UPDATE suppliers SET
supplier_name='$name',
mobile='$mobile',
email='$email',
address='$address'
WHERE id='$id'");

header("Location:supplier_list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Supplier</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>

<div class="content">

<h2>Edit Supplier</h2>

<form method="POST">

<label>Name</label>

<input type="text"
name="supplier_name"
value="<?php echo $data['supplier_name'];?>">

<label>Mobile</label>

<input type="text"
name="mobile"
value="<?php echo $data['mobile'];?>">

<label>Email</label>

<input type="email"
name="email"
value="<?php echo $data['email'];?>">

<label>Address</label>

<textarea
name="address"><?php echo $data['address'];?></textarea>

<br><br>

<button name="update">Update Supplier</button>

</form>

</div>

</body>

</html>