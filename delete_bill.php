<?php

session_start();

include "includes/db.php";


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}



if(!isset($_GET['id'])){

    die("Invalid Bill");

}


$bill_id = (int)$_GET['id'];



mysqli_begin_transaction($conn);


try{


    // Bill Items Get

    $items=mysqli_query($conn,

    "SELECT product_id, quantity

    FROM bill_items

    WHERE bill_id='$bill_id'"

    );



    while($row=mysqli_fetch_assoc($items)){


        $product_id=$row['product_id'];

        $qty=$row['quantity'];



        // Restore Stock


        $stock=mysqli_query($conn,

        "UPDATE products

        SET quantity = quantity + $qty

        WHERE id='$product_id'"

        );


        if(!$stock){

            throw new Exception(mysqli_error($conn));

        }



    }




    // Delete Bill Items


    $deleteItems=mysqli_query($conn,

    "DELETE FROM bill_items

    WHERE bill_id='$bill_id'"

    );



    if(!$deleteItems){

        throw new Exception(mysqli_error($conn));

    }




    // Delete Bill


    $deleteBill=mysqli_query($conn,

    "DELETE FROM bills

    WHERE id='$bill_id'"

    );



    if(!$deleteBill){

        throw new Exception(mysqli_error($conn));

    }




    mysqli_commit($conn);



    echo "

    <script>

    alert('Bill Deleted Successfully');

    window.location='bills.php';

    </script>

    ";



}

catch(Exception $e){


    mysqli_rollback($conn);


    echo "Error : ".$e->getMessage();


}


?>