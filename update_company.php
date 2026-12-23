<?php

include "includes/db.php";


if(isset($_POST['update'])){


$company_name = mysqli_real_escape_string($conn,$_POST['company_name']);

$owner_name = mysqli_real_escape_string($conn,$_POST['owner_name']);

$gst_no = mysqli_real_escape_string($conn,$_POST['gst_no']);

$phone = mysqli_real_escape_string($conn,$_POST['phone']);

$email = mysqli_real_escape_string($conn,$_POST['email']);

$website = mysqli_real_escape_string($conn,$_POST['website']);

$invoice_prefix = mysqli_real_escape_string($conn,$_POST['invoice_prefix']);

$currency = mysqli_real_escape_string($conn,$_POST['currency']);


// GST Fix

$gst = mysqli_real_escape_string($conn,$_POST['gst']);


$address = mysqli_real_escape_string($conn,$_POST['address']);




// Logo Upload

$logo = "";



if(isset($_FILES['logo']) && $_FILES['logo']['name']!=""){


$file = $_FILES['logo']['name'];

$tmp = $_FILES['logo']['tmp_name'];


$ext = strtolower(pathinfo($file,PATHINFO_EXTENSION));


$allowed = array(
"jpg",
"jpeg",
"png"
);



if(in_array($ext,$allowed)){


$logo = time().".".$ext;


$path="uploads/logo/".$logo;


move_uploaded_file($tmp,$path);


}


}



// Update Query


$sql="UPDATE company_settings SET


company_name='$company_name',

owner_name='$owner_name',

gst_no='$gst_no',

phone='$phone',

email='$email',

website='$website',

invoice_prefix='$invoice_prefix',

currency='$currency',

gst='$gst',

address='$address'";



if($logo!=""){


$sql.=", logo='$logo'";


}



$sql.=" WHERE id=1";





if(mysqli_query($conn,$sql)){


echo "

<script>

alert('Company Settings Updated');

window.location='company_settings.php';

</script>

";


}
else{


echo mysqli_error($conn);


}


}


?>