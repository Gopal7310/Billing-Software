<?php

include "../includes/auth.php";
include "../includes/db.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM customers WHERE id='$id'");

header("Location: customer_list.php");

exit;

?>