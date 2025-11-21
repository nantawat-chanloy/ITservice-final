<?php

    require_once 'connect.php';
    header('Content-Type: application/json; charset=utf-8');
    try {
        if($_SERVER['REQUEST_METHOD'] == 'GET'){
            $object = new stdClass();
            $stmt = $conn->prepare('select * from product');
            if($stmt->execute()){
                $num = $stmt->rowcount();
                if($num > 0){
                    $object->Result = array();
                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        extract($row);

                        array_push($object->Result,$row);
                    } 
                    $object->RespCode = 200;
                    $object->RespMessage = 'Success';
                    http_response_code(200);
                }
                else {
                    $object->RespCode = 400;
                    $object->log = 1;
                    $object->RespMessage = 'Not found Data';
                    http_response_code(400);
                }

                header('Content-Type: application/json');
                echo json_encode($object);

            }
            else {
                $object->RespCode = 500;
                $object->log = 1;
                $object->RespMessage = 'Not found DataBase';
                http_response_code(400);
            }
        }
        else {
            http_response_code(405);
        }
    }

    catch(PDOException $e){
        http_response_code(500);
        echo $e->getMessage();
    }
?>
