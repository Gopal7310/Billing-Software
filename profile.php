<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}


$admin_id = $_SESSION['admin_id'];



$query = mysqli_query($conn,"
SELECT * FROM admin
WHERE id='$admin_id'
");



if(!$query){

    die("Query Error : ".mysqli_error($conn));

}



$admin = mysqli_fetch_assoc($query);



if(!$admin){

    die("Admin Profile Not Found ID : ".$admin_id);

}


?>