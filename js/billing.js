function calculateBill(){

    let subtotal = 0;

    document.querySelectorAll("#billTable tbody tr").forEach(function(row){

        let product = row.querySelector(".product");
        let price = row.querySelector(".price");
        let qty = row.querySelector(".qty");
        let total = row.querySelector(".total");


        if(product && product.selectedIndex > 0){

            let p = parseFloat(
                product.options[product.selectedIndex].dataset.price
            ) || 0;


            price.value = p.toFixed(2);


            let quantity = parseFloat(qty.value) || 0;


            let t = p * quantity;


            total.value = t.toFixed(2);


            subtotal += t;

        }

    });


    document.getElementById("subtotal").value =
    subtotal.toFixed(2);



    let gst =
    parseFloat(document.getElementById("gst").value) || 0;


    let discount =
    parseFloat(document.getElementById("discount").value) || 0;



    let grand =
    subtotal + (subtotal * gst / 100) - discount;



    document.getElementById("grand_total").value =
    grand.toFixed(2);

}




// Product / Quantity Change

document.addEventListener("change",function(e){

    if(
        e.target.classList.contains("product") ||
        e.target.classList.contains("qty")
    ){

        calculateBill();

    }

});




// GST Discount

document.getElementById("gst")
.addEventListener("keyup",calculateBill);


document.getElementById("discount")
.addEventListener("keyup",calculateBill);




// Add New Row

document.getElementById("addRow").onclick=function(){


    let tbody =
    document.querySelector("#billTable tbody");


    let row =
    tbody.lastElementChild.cloneNode(true);



    row.querySelector(".product").selectedIndex=0;

    row.querySelector(".price").value="";

    row.querySelector(".qty").value=1;

    row.querySelector(".total").value="";



    tbody.appendChild(row);


};




// Remove Row

document.addEventListener("click",function(e){


    if(e.target.classList.contains("remove")){


        let rows =
        document.querySelectorAll("#billTable tbody tr");


        if(rows.length > 1){


            e.target.closest("tr").remove();


            calculateBill();


        }

    }

});





// ===========================
// Barcode Scan
// ===========================


document.getElementById("barcode")
.addEventListener("keypress",function(e){


    if(e.key=="Enter"){


        e.preventDefault();



        if(this.value.trim()==""){

            return;

        }



        fetch("barcode_search.php",{


            method:"POST",


            headers:{

                "Content-Type":
                "application/x-www-form-urlencoded"

            },


            body:
            "barcode="+encodeURIComponent(this.value)


        })



        .then(res=>{


            if(!res.ok){

                throw new Error("Server Error");

            }


            return res.json();


        })



        .then(product=>{


            if(product.status=="not_found"){


                alert("Product Not Found");


                document.getElementById("barcode").value="";


                return;


            }





            let tbody =
            document.querySelector("#billTable tbody");



            let rows =
            tbody.querySelectorAll("tr");



            let found=false;





            rows.forEach(function(row){



                let select =
                row.querySelector(".product");



                if(select.value == product.id){



                    let qty =
                    row.querySelector(".qty");



                    qty.value =
                    parseInt(qty.value || 0)+1;



                    found=true;



                }


            });





            if(!found){



                let row =
                rows[rows.length-1];



                if(row.querySelector(".product").value!=""){



                    row =
                    row.cloneNode(true);



                    row.querySelector(".product").selectedIndex=0;

                    row.querySelector(".price").value="";

                    row.querySelector(".qty").value=1;

                    row.querySelector(".total").value="";



                    tbody.appendChild(row);



                }




                row =
                tbody.lastElementChild;




                let select =
                row.querySelector(".product");



                for(let i=0;i<select.options.length;i++){



                    if(select.options[i].value==product.id){


                        select.selectedIndex=i;


                        break;


                    }

                }




                row.querySelector(".price").value =
                parseFloat(product.selling_price).toFixed(2);



                row.querySelector(".qty").value=1;



                row.querySelector(".total").value =
                parseFloat(product.selling_price).toFixed(2);



            }




            calculateBill();



            document.getElementById("barcode").value="";



        })



        .catch(error=>{


            console.log(error);


            alert("Barcode Search Error");


        });



    }


});