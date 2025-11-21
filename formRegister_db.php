
<?php
 
 //print_r($_POST); //ตรวจสอบมี input อะไรบ้าง และส่งอะไรมาบ้าง 
//ถ้ามีค่าส่งมาจากฟอร์ม
   if(isset($_POST['cus_user_name']) && isset($_POST['cus_pass_word']) && isset($_POST['cus_name']) && isset($_POST['cus_phone']) && isset($_POST['cus_address']) ){
   // sweet alert 
   echo '
   <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

   //ไฟล์เชื่อมต่อฐานข้อมูล
   require_once 'connect.php';
   //ประกาศตัวแปรรับค่าจากฟอร์ม
   $id = $_POST['cus_user_name'];
   $password = $_POST['cus_pass_word'];
   $name = $_POST['cus_name'];
   $phone = $_POST['cus_phone'];
   $address =$_POST['cus_address']; //เก็บรหัสผ่านในรูปแบบ sha1 

   //check duplicat
     $stmt = $conn->prepare("SELECT cus_user_name FROM customer WHERE cus_user_name = :cus_user_name");
     //$stmt->bindParam(':username', $username , PDO::PARAM_STR);
     $stmt->execute(array(':cus_user_name' => $id));
     //ถ้า username ซ้ำ ให้เด้งกลับไปหน้าสมัครสมาชิก ปล.ข้อความใน sweetalert ปรับแต่งได้ตามความเหมาะสม
     if($stmt->rowCount() > 0){
         echo '<script>
                      setTimeout(function() {
                       swal({
                           title: "Username ซ้ำ !! ",  
                           text: "กรุณาสมัครใหม่อีกครั้ง",
                           type: "warning"
                       }, function() {
                           window.location = "formRegister.php"; //หน้าที่ต้องการให้กระโดดไป
                       });
                     }, 1000);
               </script>';
     }else{ //ถ้า username ไม่ซ้ำ เก็บข้อมูลลงตาราง
             //sql insert
             $stmt = $conn->prepare("INSERT INTO customer (cus_user_name,cus_pass_word,cus_name, cus_phone, cus_address)
             VALUES (:cus_user_name,:cus_pass_word, :cus_name, :cus_phone, :cus_address)");
             $stmt->bindParam(':cus_user_name', $id, PDO::PARAM_STR);
             $stmt->bindParam(':cus_pass_word', $password, PDO::PARAM_STR);
             $stmt->bindParam(':cus_name', $name , PDO::PARAM_STR);
             $stmt->bindParam(':cus_phone', $phone , PDO::PARAM_STR);
             $stmt->bindParam(':cus_address', $address , PDO::PARAM_STR);
             $result = $stmt->execute();
             if($result){
                 echo '<script>
                      setTimeout(function() {
                       swal({
                           title: "สมัครสมาชิกสำเร็จ",
                           text: "กรุณารอระบบ Login ใน Workshop ต่อไป",
                           type: "success"
                       }, function() {
                           window.location = "login.php"; //หน้าที่ต้องการให้กระโดดไป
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
                           window.location = "formRegister.php"; //หน้าที่ต้องการให้กระโดดไป
                       });
                     }, 1000);
                 </script>';
             }
             $conn = null; //close connect db
       } //else chk dup
   } //isset 
   //devbanban.com
   ?>