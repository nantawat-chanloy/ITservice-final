<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css">
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body>
        <nav>
            <div class="nav-container">
                <a href="index.php">
                    <img src="./img/spllogo.jpg" class="logonav">
                </a>
                <div class="nav-profile">
                    <?php if(isset($_SESSION['cus_user_name'])): ?>
                        👤 สวัสดี, 
                    <a href="user_service.php" class="text-info">
                    <b><?php echo htmlspecialchars($_SESSION['cus_user_name']); ?></b>
                    </a>
                    | <a href="logout.php" class="text-warning">ออกจากระบบ</a>
                    <?php elseif(isset($_SESSION['ad_name'])): ?>
                       👤 สวัสดี, 
                    <a href="admin_service.php" class="text-info">
                    <b><?php echo htmlspecialchars($_SESSION['ad_name']); ?></b>
                    </a>
                    | <a href="logout.php" class="text-warning">ออกจากระบบ</a>
                    <?php else:?>
                     <a href="login.php">เข้าสู่ระบบ</a>
                    <?php endif; ?>
                    <p class="nav-profile-name">สินค้าเครื่องครัว</p>
                    <div onclick="opencart()" class="nav-profile-cart">
                        <i class="fas fa-cart-shopping"></i>
                        <div id="cartcount" class="count-item" style="display: none;">
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <div class="container">
            <div class="sidebar">
                <input onkeyup="searching(this)" id="txt_search" type="text" class="sidebar-search" placeholder="ค้นหาสินค้า">
                <a onclick ="search_product('all')" class="sidebar-item"> All Product </a>
                <a onclick ="search_product('Box')" class="sidebar-item"> Box </a>
                <a onclick ="search_product('bottle')" class="sidebar-item"> bottle </a>
                <a onclick ="search_product('on-table')" class="sidebar-item"> on-table </a>
            </div>
            <div id="productlist" class="product">
            </div>
        </div>
        <div  id="modalcart" class="modal" style="display: none;">
            <div class="modal-bg"></div>
            <div class="modal-page">
                <h2>My Cart</h2>
                <br>
                <div id="mycart" class="cartlist">
                </div>
                <div class="btn-control">
                    <button onclick="closemodal()"  class="btn">Cancle</button>
                    <button onclick="buyCart()" class="btn btn-add">Buy</button>
                 </div>
            </div>
        </div>
        <div onclick="closemodal()"  id ="modaldesc" class="modal" style="display: none;">
            <div class="modal-bg"></div>
            <div class="modal-page">
                <h2>Detail</h2>
                <br>
                <div class="modaldesc-content">
                    <img id="mdd-img" class ="modaldesc-img" src="./img/box.png" alt="">
                    <div class="modaldesc-detail">
                        <p id="mdd-name"style="font-size: 1.5vw;"></p>
                        <p id="mdd-price"style="font-size: 1.2vw;"></p>
                        <p id="mdd-amount" style="color: #7f2929ff;"></p>
                        <br>
                        <p id="mdd-desc" style="color: #adadad;"></p>
                        <br>
                    <div class="btn-control">
                        <button onclick="closemodal()" class ="btn">
                            Close
                        </button>
                         <button onclick="addTocart()" class ="btn-add">
                            Add to Cart
                        </button>
                    </div>
            </div>
        </div>
    </body>
    <script src="indexe.js"></script>
<script>
$(document).ready(function(){
    loadcart();  // load session cart when page starts
});
</script>
<script>
$(document).ready(function() {
    // Load cart from PHP session when the page starts
    $.ajax({
        url: 'cart_show.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            cart = response;
            console.log("Cart loaded:", cart);

            // update cart count on icon
            if (cart.length > 0) {
                $("#cartcount").css('display', 'flex').text(cart.length);
            } else {
                $("#cartcount").css('display', 'none');
            }

            // render items if you're on the cart modal
            rendercart();
        },
        error: function() {
            console.error("Error loading cart");
        }
    });
});
</script>
</html>