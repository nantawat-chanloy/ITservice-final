function loadcart() {
    $.ajax({
        url: 'card_Show.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            cart = response; // restore cart from session
            console.log("Loaded cart:", cart);
            rendercart(); // show it in page
        },
        error: function(xhr, status, error) {
            console.error("Error loading cart:", error);
        }
    });
}
function numberWithCommas(x) {
    if (x === undefined || x === null || x === "") return "0"; // กันค่าไม่ถูกต้อง

    x = x.toString();
    var pattern = /(-?\d+)(\d{3})/;
    while (pattern.test(x)) {
        x = x.replace(pattern, "$1,$2");
    }
    return x;
}
function searching(fac){
   var value =  $('#'+fac.id).val()
   console.log(value)
    let html = '';
            for (let i = 0; i < product.length; i++) {
                if(product[i].prod_name.includes(value)){
                html += ` 
                    <div onclick="openProduct(${i})" class="product-item ${product[i].prod_catagory}">
                        <img class="product-img" src="./img/${product[i].prod_img}" alt="">
                        <p style="font-size: 1.2vw;">${product[i].prod_name}</p>
                        <p style="font-size: .9vw;">${numberWithCommas(product[i].prod_price)} thb</p>
                        <p style="font-size: .9vw;">${numberWithCommas(product[i].prod_amount)} ชิ้น</p>
                    </div>`; 
                }
            }
            $("#productlist").html(html);
}
var product = [];
$(document).ready(async () => {
    try {
        console.log('โหลดข้อมูล...');
        let response = await fetch('getAllproduct.php');    
        let data = await response.json();

        if (data.RespCode === 200 && Array.isArray(data.Result)) {
            product = data.Result;

            let html = '';
            for (let i = 0; i < product.length; i++) {
                html += ` 
                    <div onclick="openProduct(${i})" class="product-item ${product[i].prod_catagory}">
                        <img class="product-img" src="./img/${product[i].prod_img}" alt="">
                        <p style="font-size: 1.2vw;">${product[i].prod_name}</p>
                        <p style="font-size: .9vw;">${numberWithCommas(product[i].prod_price)} thb </p>
                        <p style="font-size: .9vw;">คงเหลือ ${product[i].prod_amount} ชิ้น</p>
                    </div>`; 
            }
            $("#productlist").html(html);
        } else {
            console.warn("ไม่ได้ข้อมูลสินค้า", data);
            $("#productlist").html(`<p>ไม่พบข้อมูลสินค้า</p>`);
        }
    } catch (err) {
        console.error("เกิดข้อผิดพลาดในการโหลดสินค้า:", err);
        $("#productlist").html(`<p>เกิดข้อผิดพลาด</p>`);
    }
});
function search_product(param){
    console.log(param)
    $(".product-item").css('display','none')
    if(param == 'all') {
        $(".product-item").css('display','block')
    }
    else{
        $("."+param).css('display','block')
    }
}
var productindex = 0;

function openProduct(index){
    productindex = index;
    $("#modaldesc").css('display', 'flex');
    $("#mdd-img").attr('src', "./img/" + product[index].prod_img);
    $("#mdd-name").text(product[index].prod_name);
    $("#mdd-price").text(numberWithCommas(product[index].prod_price + " บาท"));
    $("#mdd-desc").text(product[index].prod_desc);
    $("#mdd-amount").text("คงเหลือ "+product[index].prod_amount + " ชิ้น");

}

function closemodal(){
    $(".modal").css('display', 'none')
}
var cart = [];
function addTocart() {
    var pass = true;

    for (let i = 0; i < cart.length; i++) {
        if( productindex == cart[i].index ) {
            console.log('found same product')
            cart[i].count++;
            pass = false;
        }
    }

    if(pass) {
        var obj = { 
            index: productindex,
            id: product[productindex].prod_id,
            name: product[productindex].prod_name,
            price: product[productindex].prod_price,
            img: product[productindex].prod_img,
            count: 1
        };
        //console.log(obj)
        cart.push(obj)
    }
    console.log(cart)

    Swal.fire({
        icon: 'success',
        title: 'Add ' + product[productindex].prod_name + ' to cart !'
    })
    $("#cartcount").css('display','flex').text(cart.length)
     $.ajax({
        url: 'cart_add.php',
        method: 'POST',
        data: { cart: JSON.stringify(cart) },
        success: function(response) {
            console.log("Cart saved:", response);
        }
    });
}
function opencart() {
    $('#modalcart').css('display', 'flex');

    // Load the latest cart data from session before rendering
    $.ajax({
        url: 'cart_show.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            cart = response;          // update JS cart with session data
            console.log("Cart loaded:", cart);
            rendercart();             // render it in the modal
        },
        error: function(xhr, status, error) {
            console.error("Error loading cart:", error);
            $("#mycart").html("<p>Error loading cart data</p>");
        }
    });
}

function rendercart() {
    if (cart.length > 0) {
        var html = '';
        var total = 0;

        for (let i = 0; i < cart.length; i++) {
            let subtotal = cart[i].price * cart[i].count;
            total += subtotal;

            html += `
                <div class="cartlist-items">
                    <div class="cartlist-left">
                        <img src="./img/${cart[i].img}" alt="">
                        <div class="cartlist-detail">
                            <p style="font-size: 1.5vw;">${cart[i].name}</p>
                            <p style="font-size: 1.2vw;">${numberWithCommas(subtotal)} THB</p>
                        </div>
                    </div>
                    <div class="cartlist-right">
                        <p onclick="alterproduct('-', ${i})" class="btnc">-</p>
                        <p id="CountItems${i}" style="margin: 0 20px;">${cart[i].count}</p>
                        <p onclick="alterproduct('+', ${i})" class="btnc">+</p>
                    </div>
                </div>`;
        }

        // ✅ Add total and checkout button
        html += `
            <div class="cart-total">
                <hr>
                <p style="font-size:1.5vw;">Total: <b>${numberWithCommas(total)} THB</b></p>
                <button onclick="checkout()" class="checkout-btn">Checkout</button>
            </div>
        `;

        $("#mycart").html(html);
    } else {
        $("#mycart").html(`<p>Not Found Product List</p>`);
    }
}

function alterproduct(action, index){
    if (action === '+') {
        cart[index].count++;
    } else if (action === '-' && cart[index].count > 1) {
        cart[index].count--;
    }
    else if (action === '-' && cart[index].count === 1) {
    if (confirm("Remove this product from cart?")) {
        cart.splice(index, 1);
    }
    }

    // re-render cart
    rendercart();

    // save to session
    savecart();
}
function savecart() {
    $.ajax({
        url: 'cart_add.php',
        method: 'POST',
        data: { cart: JSON.stringify(cart) },
        success: function(response) {
        console.log("Cart saved:", response);
        $("#cartcount").css('display', 'flex').text(cart.length);
        },
        error: function(xhr, status, error) {
            console.error("Error saving cart:", error);
        }
    });
    
}

function checkout() {
    if (cart.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Your cart is empty!'
        });
        return;
    }

    Swal.fire({
        title: 'Confirm Checkout?',
        text: 'Do you want to checkout these items?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Checkout',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'checkout.php',
                method: 'POST',
                success: function(response) {
                    console.log(response);
                    cart = []; // clear JS cart
                    rendercart();
                    Swal.fire({
                        icon: 'success',
                        title: 'Checkout complete!',
                        text: 'Thank you for your purchase.'
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Checkout error:", error);
                }
            });
        }
    });
}

// ❌ เอา goToBuy เดิมออกไป

// ✅ ฟังก์ชัน Buy ส่ง cart ไป buying.php
function buyCart(){
    if(cart.length === 0){
        alert("Cart is empty");
        return;
    }
    // สร้าง form ส่งข้อมูลไป buying.php
    let form = document.createElement("form");
    form.method = "POST";
    form.action = "selling.php";
    
    let input = document.createElement("input");
    input.type = "hidden";
    input.name = "cartData";
    input.value = JSON.stringify(cart);

    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}
