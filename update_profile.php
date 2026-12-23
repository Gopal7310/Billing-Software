<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

header("Location: login.php");
exit;

}



$id=$_SESSION['admin_id'];


$name=$_POST['name'];

$email=$_POST['email'];

$password=$_POST['password'];



if(empty($password)){


$query="UPDATE admin SET

name='$name',
email='$email'

WHERE id='$id'";


}

else{


$query="UPDATE admin SET

name='$name',
email='$email',
password='$password'

WHERE id='$id'";


}



if(mysqli_query($conn,$query)){


$_SESSION['admin_name']=$name;


echo "<script>

alert('Profile Updated Successfully');

window.location='profile.php';

</script>";


}

else{


echo mysqli_error($conn);


}


?>