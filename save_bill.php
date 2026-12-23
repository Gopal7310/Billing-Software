<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if(isset($_POST['save'])){

    mysqli_begin_transaction($conn);

    try{

        $invoice_no = mysqli_real_escape_string($conn,$_POST['invoice_no']);
        $customer_id = (int)$_POST['customer_id'];
        $bill_date = $_POST['bill_date'];
        $subtotal = (float)$_POST['subtotal'];
        $gst = (float)$_POST['gst'];
        $discount = (float)$_POST['discount'];
        $grand_total = (float)$_POST['grand_total'];
        $payment_mode = mysqli_real_escape_string($conn,$_POST['payment_mode']);

        $billQuery = "INSERT INTO bills
        (invoice_no,customer_id,bill_date,subtotal,gst,discount,grand_total,payment_mode)

        VALUES

        ('$invoice_no',
        '$customer_id',
        '$bill_date',
        '$subtotal',
        '$gst',
        '$discount',
        '$grand_total',
        '$payment_mode')";

        if(!mysqli_query($conn,$billQuery)){
            throw new Exception(mysqli_error($conn));
        }

        $bill_id = mysqli_insert_id($conn);

        $products = $_POST['product_id'];
        $prices = $_POST['price'];
        $qtys = $_POST['qty'];
        $totals = $_POST['total'];

        for($i=0;$i<count($products);$i++){

            $product_id = (int)$products[$i];

            if($product_id==0){
                continue;
            }

            $price = (float)$prices[$i];
            $qty = (int)$qtys[$i];
            $total = (float)$totals[$i];

            $itemQuery = "INSERT INTO bill_items
            (bill_id,product_id,quantity,price,total)

            VALUES

            ('$bill_id',
            '$product_id',
            '$qty',
            '$price',
            '$total')";

            if(!mysqli_query($conn,$itemQuery)){
                throw new Exception(mysqli_error($conn));
            }

            $stockQuery = "UPDATE products
            SET quantity = quantity - $qty
            WHERE id = '$product_id'";

            if(!mysqli_query($conn,$stockQuery)){
                throw new Exception(mysqli_error($conn));
            }

        }

        mysqli_commit($conn);

        echo "<script>
        alert('Bill Saved Successfully');
        window.location='view_bill.php?id=$bill_id';
        </script>";

    }catch(Exception $e){

        mysqli_rollback($conn);

        echo "Error : ".$e->getMessage();

    }

}
?>
