<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}



$database = "billing_software";

$date = date("Y-m-d_H-i-s");


$folder = "backup/";



if(!is_dir($folder)){

    mkdir($folder,0777,true);

}



$file = $folder.$database."_".$date.".sql";



$host = "localhost";

$user = "root";

$pass = "";



$command = "C:/xampp/mysql/bin/mysqldump.exe -h $host -u $user $database > $file";



exec($command,$output,$result);



if($result==0 && file_exists($file)){


echo "

<script>

alert('Database Backup Created Successfully');

window.location='dashboard.php';

</script>

";


}
else{


echo "

<script>

alert('Backup Failed');

window.history.back();

</script>

";


}



?>