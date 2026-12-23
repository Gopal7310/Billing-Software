<?php
session_start();

include "includes/db.php";
include "config/mail_config.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    die("Invalid Bill ID");
}

$bill_id = (int)$_GET['id'];

$sql = "SELECT bills.*, customers.customer_name, customers.email
        FROM bills
        INNER JOIN customers
        ON bills.customer_id = customers.id
        WHERE bills.id = '$bill_id'";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Database Error : " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

if(!$data){
    die("Bill Not Found");
}

if(empty($data['email'])){
    die("Customer Email Not Found");
}

try{

    $mail->clearAddresses();

    $mail->addAddress($data['email'], $data['customer_name']);

    $mail->isHTML(true);

    $mail->Subject = "Invoice - ".$data['invoice_no'];

    $mail->Body = "
    <h2>Thank You For Shopping</h2>

    <p>Dear <b>".$data['customer_name']."</b>,</p>

    <p>Your invoice has been generated successfully.</p>

    <table border='1' cellpadding='8' cellspacing='0'>
        <tr>
            <td><b>Invoice No</b></td>
            <td>".$data['invoice_no']."</td>
        </tr>

        <tr>
            <td><b>Bill Date</b></td>
            <td>".$data['bill_date']."</td>
        </tr>

        <tr>
            <td><b>Grand Total</b></td>
            <td>₹ ".number_format($data['grand_total'],2)."</td>
        </tr>
    </table>

    <br>

    <p>Regards,<br><b>Traders Billing Software</b></p>
    ";

    // PDF attach karni ho to yahan addAttachment() use kar sakte hain.

    if($mail->send()){

        echo "<script>
        alert('Invoice Email Sent Successfully');
        window.location='invoice.php?id=".$bill_id."';
        </script>";

    }else{

        die("Mail Send Failed");

    }

}catch(Exception $e){

    die("Mail Error : ".$mail->ErrorInfo);

}
?>