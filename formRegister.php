<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>Basic Register PHP PDO by devbanban.com 2021</title>
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-8"> <br> 
          <h4>PHP PDO :: ระบบสมัครสมาชิก</h4>
          <form action="formregister_db.php" method="post">
            <div class="mb-2">
                <div class="col-sm-9">
                <input type="text" name="cus_user_name" class="form-control"  placeholder="username">
              </div>
              </div>
              <div class="mb-2">
                <div class="col-sm-9">
                  <input type="text" name="cus_pass_word" class="form-control" required minlength="3" placeholder="password">
                </div>
                </div>
                <div class="mb-2">
                <div class="col-sm-9">
                  <input type="text" name="cus_name" class="form-control" required minlength="3" placeholder="ชื่อ-สกุล">
                </div>
                </div>
                <div class="mb-3">
                <div class="col-sm-9">
                  <input type="text" name="cus_phone" class="form-control" required minlength="3" placeholder="เบอร์โทร">
                </div>
                </div>
                <div class="mb-3">
                <div class="col-sm-9">
                  <input type="text" name="cus_address" class="form-control" required minlength="3" placeholder="ที่อยู่">
                </div>
                </div>
                <div class="d-grid gap-2 col-sm-9 mb-3">
                <button type="submit" class="btn btn-primary">สมัครสมาชิก</button>
                <a href="login.php" class="btn btn-info">login</a>
              </div>
              </form>
            </div>
          </div>
        </div>
      </body>
    </html>  