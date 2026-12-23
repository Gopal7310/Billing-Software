<?php

include "includes/db.php";

if(isset($_POST['barcode'])){

    $barcode=mysqli_real_escape_string($conn,$_POST['barcode']);

    $sql="SELECT id,
                 product_name,
                 selling_price,
                 stock,
                 barcode
          FROM products
          WHERE barcode='$barcode'
          LIMIT 1";

    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        echo json_encode(mysqli_fetch_assoc($result));

    }else{

        echo json_encode(array(
            "status"=>"not_found"
        ));

    }

}
?>