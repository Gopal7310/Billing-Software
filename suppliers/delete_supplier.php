<?php

include "../includes/auth.php";
include "../includes/db.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM suppliers WHERE id='$id'");

header("Location:supplier_list.php");

exit;

?>