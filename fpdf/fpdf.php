<?php
    
class FPDF
{

function AddPage(){}

function SetFont($family,$style='',$size=0){}

function Cell($w,$h,$txt='',$border=0,$ln=0,$align=''){}

function Output($dest='',$name=''){
    echo "PDF Generated";
}

}

?>