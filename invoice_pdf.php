<?php

session_start();

include "includes/db.php";

require(__DIR__.'/fpdf/fpdf.php');


if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit;

}


if(!isset($_GET['id'])){

    die("Invalid Bill");

}


$id = (int)$_GET['id'];



// Bill Data

$query=mysqli_query($conn,"

SELECT bills.*,
customers.customer_name,
customers.mobile,
customers.address

FROM bills

JOIN customers

ON bills.customer_id=customers.id

WHERE bills.id='$id'

");


if(!$query){

    die(mysqli_error($conn));

}


$data=mysqli_fetch_assoc($query);



if(!$data){

    die("Bill Not Found");

}




// Company Data

$companyQuery=mysqli_query($conn,

"SELECT * FROM company_settings LIMIT 1"

);


$company=mysqli_fetch_assoc($companyQuery);




// Items

$items=mysqli_query($conn,"

SELECT bill_items.*,
products.product_name

FROM bill_items

JOIN products

ON bill_items.product_id=products.id

WHERE bill_items.bill_id='$id'

");




// PDF

$pdf=new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',16);


// Company Header


$pdf->Cell(
190,
10,
$company['company_name'] ?? 'ABC TRADERS',
0,
1,
'C'
);


$pdf->SetFont('Arial','',10);


$pdf->Cell(
190,
7,
$company['address'] ?? '',
0,
1,
'C'
);


$pdf->Cell(
190,
7,
"Mobile : ".($company['phone'] ?? ''),
0,
1,
'C'
);


$pdf->Cell(
190,
7,
"GST : ".($company['gst'] ?? ''),
0,
1,
'C'
);



$pdf->Ln(10);




// Customer Details


$pdf->SetFont('Arial','B',12);


$pdf->Cell(95,8,"Customer Details",1,0);

$pdf->Cell(95,8,"Invoice Details",1,1);



$pdf->SetFont('Arial','',10);


$pdf->Cell(
95,
8,
"Name : ".$data['customer_name'],
1,
0
);


$pdf->Cell(
95,
8,
"Invoice : ".$data['invoice_no'],
1,
1
);



$pdf->Cell(
95,
8,
"Mobile : ".$data['mobile'],
1,
0
);


$pdf->Cell(
95,
8,
"Date : ".$data['bill_date'],
1,
1
);



$pdf->Cell(
95,
8,
"Address : ".$data['address'],
1,
0
);


$pdf->Cell(
95,
8,
"Payment : ".$data['payment_mode'],
1,
1
);



$pdf->Ln(10);





// Product Table


$pdf->SetFont('Arial','B',10);


$pdf->Cell(70,10,"Product",1,0,'C');

$pdf->Cell(30,10,"Qty",1,0,'C');

$pdf->Cell(40,10,"Price",1,0,'C');

$pdf->Cell(50,10,"Total",1,1,'C');



$pdf->SetFont('Arial','',10);



while($row=mysqli_fetch_assoc($items)){


$pdf->Cell(
70,
10,
$row['product_name'],
1
);


$pdf->Cell(
30,
10,
$row['quantity'],
1,
0,
'C'
);



$pdf->Cell(
40,
10,
number_format($row['price'],2),
1,
0,
'R'
);



$pdf->Cell(
50,
10,
number_format($row['total'],2),
1,
1,
'R'
);


}




$pdf->Ln(10);



// Total


$pdf->Cell(
140,
10,
"Subtotal",
1
);


$pdf->Cell(
50,
10,
number_format($data['subtotal'],2),
1,
1,
'R'
);



$gstAmount=($data['subtotal']*$data['gst'])/100;



$pdf->Cell(
140,
10,
"GST ".$data['gst']."%",
1
);


$pdf->Cell(
50,
10,
number_format($gstAmount,2),
1,
1,
'R'
);



$pdf->Cell(
140,
10,
"Discount",
1
);


$pdf->Cell(
50,
10,
number_format($data['discount'],2),
1,
1,
'R'
);



$pdf->SetFont('Arial','B',12);



$pdf->Cell(
140,
10,
"Grand Total",
1
);


$pdf->Cell(
50,
10,
number_format($data['grand_total'],2),
1,
1,
'R'
);





$pdf->Ln(20);


$pdf->SetFont('Arial','',11);


$pdf->Cell(
190,
10,
"Thank You For Your Purchase",
0,
1,
'C'
);




// Download

$pdf->Output(
'D',
"Invoice_".$data['invoice_no'].".pdf"
);


?>