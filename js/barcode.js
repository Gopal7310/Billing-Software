document.getElementById("barcode").addEventListener("keypress",function(e){

    if(e.key=="Enter"){

        e.preventDefault();

        fetch("barcode_search.php",{

            method:"POST",

            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },

            body:"barcode="+encodeURIComponent(this.value)

        })

        .then(res=>res.json())

        .then(product=>{

            if(product.status=="not_found"){

                alert("Product Not Found");

                return;

            }

            let row=document.querySelector("#billTable tbody tr");

            row.querySelector(".product").value=product.id;

            row.querySelector(".price").value=product.selling_price;

            row.querySelector(".qty").value=1;

            row.querySelector(".total").value=product.selling_price;

            document.getElementById("barcode").value="";

        });

    }

});