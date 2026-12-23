<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}



$result = mysqli_query($conn,

"SELECT * FROM company_settings LIMIT 1"

);



if(!$result){

    die("Database Error : ".mysqli_error($conn));

}



$data = mysqli_fetch_assoc($result);



if(!$data){

    $data = [

        'company_name'   => '',
        'owner_name'     => '',
        'gst_no'         => '',
        'phone'          => '',
        'email'          => '',
        'website'        => '',
        'invoice_prefix' => 'INV',
        'currency'       => '₹',
        'gst'            => '18',
        'address'        => '',
        'logo'           => ''

    ];

}

?>


<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Company Settings</title>


<link rel="stylesheet" href="CSS/company.css">


</head>


<body>


<div class="container">


<h2>Company Settings</h2>



<form action="update_company.php" method="POST" enctype="multipart/form-data">



<label>Company Name</label>

<input 
type="text" 
name="company_name"
value="<?= htmlspecialchars($data['company_name'] ?? '') ?>"
>



<label>Owner Name</label>

<input 
type="text" 
name="owner_name"
value="<?= htmlspecialchars($data['owner_name'] ?? '') ?>"
>



<label>GST Number</label>

<input 
type="text" 
name="gst_no"
value="<?= htmlspecialchars($data['gst_no'] ?? '') ?>"
>



<label>Phone</label>

<input 
type="text" 
name="phone"
value="<?= htmlspecialchars($data['phone'] ?? '') ?>"
>



<label>Email</label>

<input 
type="email" 
name="email"
value="<?= htmlspecialchars($data['email'] ?? '') ?>"
>



<label>Website</label>

<input 
type="text" 
name="website"
value="<?= htmlspecialchars($data['website'] ?? '') ?>"
>



<label>Invoice Prefix</label>

<input 
type="text" 
name="invoice_prefix"
value="<?= htmlspecialchars($data['invoice_prefix'] ?? 'INV') ?>"
>



<label>Currency</label>

<input 
type="text" 
name="currency"
value="<?= htmlspecialchars($data['currency'] ?? '₹') ?>"
>



<label>GST (%)</label>

<input 
type="number"
step="0.01"
name="gst"
value="<?= htmlspecialchars($data['gst'] ?? '18') ?>"
>



<label>Address</label>


<textarea name="address"><?= htmlspecialchars($data['address'] ?? '') ?></textarea>




<label>Company Logo</label>


<input type="file" name="logo">



<?php

if(!empty($data['logo'])){

?>

<br><br>

<img src="uploads/logo/<?= htmlspecialchars($data['logo']) ?>" width="120">


<?php

}

?>



<br><br>


<button type="submit" name="update">

Update Company

</button>



</form>



</div>


</body>

</html>