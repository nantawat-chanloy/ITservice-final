<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>Basic CRUD PHP PDO by devbanban.com 2021</title>
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-md-4"> <br> 
          <h4>ฟอร์มเพิ่มข้อมูลสินค้า</h4>
          <form action="formAdd_db.php" method="post">
            <div class="mb-1">
              <label for="name" class="col-sm-2 col-form-label"> รหัสสินค้า:  </label>
                <div class="col-sm-10">
                <input type="text" name="prod_id" class="form-control" required minlength="3" placeholder="รหัสสินค้า">
              </div>
              </div>
              <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> รหัสคู่ค้า :  </label>
                <div class="col-sm-10">
                  <input type="text" name="sup_id" class="form-control" placeholder="supplier">
                </div>
                </div>
                <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> ชื่อสินค้า :  </label>
                <div class="col-sm-10">
                  <input type="text" name="prod_name" class="form-control" placeholder="ชื่อสินค้า">
                </div>
                </div>
                <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> ประเภทสินค้า :  </label>
                <div class="col-sm-10">
                  <input type="text" name="prod_catagory" class="form-control" placeholder="ประเภทสินค้า">
                </div>
                </div>
                <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> ราคาต้นทุน :  </label>
                <div class="col-sm-10">
                  <input type="int" name="prod_cost" class="form-control" placeholder="ราคาทุนสินค้า">
                </div>
                </div>
                <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> ราคาขายจริง :  </label>
                <div class="col-sm-10">
                  <input type="int" name="prod_price" class="form-control" placeholder="ราคาขายสินค้า">
                </div>
                </div>
                <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> จำนวน :  </label>
                <div class="col-sm-10">
                  <input type="int" name="prod_amount" class="form-control" placeholder="จำนวนสินค้า">
                </div>
                </div>
                <div class="mb-1">
                <label for="name" class="col-sm-2 col-form-label"> สถานะ :  </label>
                <div class="col-sm-10">
                  <input type="" name="prod_status" class="form-control" placeholder="สถานะสินค้า">
                </div>
                </div>
                <button type="submit" class="btn btn-primary">เพิ่มข้อมูล</button>
              </form>
            </div>
          </div>
        </div>
      </body>
    </html>