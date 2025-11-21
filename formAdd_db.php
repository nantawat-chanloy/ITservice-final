<?php
 //ถ้ามีค่าส่งมาจากฟอร์ม
    if(isset($_POST['prod_id']) && isset($_POST['sup_id']) && isset($_POST['prod_name'])&& isset($_POST['prod_catagory']) 
    && isset($_POST['prod_cost']) && isset($_POST['prod_price']) && isset($_POST['prod_amount']) && isset($_POST['prod_status'])  ){
    //ไฟล์เชื่อมต่อฐานข้อมูล
    require_once 'connect.php';
    //ประกาศตัวแปรรับค่าจากฟอร์ม
    $id = $_POST['prod_id'];
    $sup = $_POST['sup_id'];
    $name = $_POST['prod_name'];
    $catagory = $_POST['prod_catagory'];
    $cost = $_POST['prod_cost'];
    $price = $_POST['prod_price'];
    $amount = $_POST['prod_amount'];
    $status = $_POST['prod_status'];
    //sql insert
    $stmt = $conn->prepare("INSERT INTO product (prod_id, sup_id, prod_name,prod_catagory,prod_cost,prod_price,prod_amount,prod_status)
    VALUES (:prod_id, :sup_id,:prod_name, :prod_catagory, :prod_cost, :prod_price, :prod_amount, :prod_status)");
    $stmt->bindParam(':prod_id', $id, PDO::PARAM_STR);
    $stmt->bindParam(':sup_id', $sup , PDO::PARAM_STR);
    $stmt->bindParam(':prod_name', $name , PDO::PARAM_STR);
    $stmt->bindParam(':prod_catagory', $catagory , PDO::PARAM_STR);
    $stmt->bindParam(':prod_cost', $cost , PDO::PARAM_STR);
    $stmt->bindParam(':prod_price', $price , PDO::PARAM_STR);
    $stmt->bindParam(':prod_amount', $amount , PDO::PARAM_STR);
    $stmt->bindParam(':prod_status', $status , PDO::PARAM_STR);
    $result = $stmt->execute();
     // sweet alert 
    echo '
    <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';
 
    if($result){
        echo '<script>
             setTimeout(function() {
              swal({
                  title: "เพิ่มข้อมูลสำเร็จ",
                  type: "success"
              }, function() {
                  window.location = "index.php"; //หน้าที่ต้องการให้กระโดดไป
              });
            }, 1000);
        </script>';
    }else{
       echo '<script>
             setTimeout(function() {
              swal({
                  title: "เกิดข้อผิดพลาด",
                  type: "error"
              }, function() {
                  window.location = "index.php"; //หน้าที่ต้องการให้กระโดดไป
              });
            }, 1000);
        </script>';
    }
    $conn = null; //close connect db
    } //isset
    ?>