<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>::CSMS::</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <style>
    html,
    body {
        height: 100%;
    }

    body {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-align: center;
        align-items: center;
        padding-top: 40px;
        padding-bottom: 40px;
    }
    </style>
</head>

<body>
    <!-- ============================================================== -->
    <!-- login page  -->
    <!-- ============================================================== -->
    <div class="splash-container">
        <div class="card ">
            <div class="card-header text-center">
                <span class="splash-description">SI Servicespotal</span>
            </div>
            <div class="card-body">
                <form action="check-res" method="POST" onsubmit="return check()" autocomplete="off">
                    <div class="form-group">
                        <label>ชื่อผู้ใช้</label>
                        <input class="form-control form-control-lg" name="username" value="<?=$_SESSION['username']?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>รหัสผ่านเดิม</label>
                        <input class="form-control form-control-lg" id="ori_password" name="ori_password" type="password"   required>
                    </div>
                    <div class="form-group">
                        <label>รหัสผ่านใหม่</label>
                        <input class="form-control form-control-lg" id="new_password" name="new_password" type="password" required>
                        <br>
                        <p class="text-danger">*ควรตั้งรหัสอย่างน้อย 8 ตัวอักษรขึ้นไป</p>
                        <p class="text-danger">*มีตัวเลข ตัวพิมเล็กพิมใหญ่อย่างน้อย 1 ตัว</p>
                    </div>
                    <div class="form-group">
                        <label>ยืนยันรหัสผ่าน</label>
                        <input class="form-control form-control-lg" id="confirm_password" name="confirm_password" type="password"  required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-block">ยืนยันการเปลี่ยนรหัสผ่าน</button>
                </form>
            </div>
            <!-- <div class="card-footer bg-white p-0  ">
                <div class="card-footer-item card-footer-item-bordered">
                    <a href="#" class="footer-link">Create An Account</a></div>
                <div class="card-footer-item card-footer-item-bordered">
                    <a href="#" class="footer-link">Forgot Password</a>
                </div>
            </div> -->
        </div>
    </div>
  
    <!-- ============================================================== -->
    <!-- end login page  -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>

    <script>  
function check() {  
  var pw = document.getElementById("ori_password").value;  
  var pw1 = document.getElementById("new_password").value;  
  var pw2 = document.getElementById("confirm_password").value;  
  const regex = new RegExp('^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9]).{8,}$');
 // var format =/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])[0-9a-zA-Z]{8,}$/;
  if(pw.value == "")
    alert("กรุณากรอกรหัสผ่านเดิม");  
  else if(pw1 != pw2)  
    alert("รหัสผ่านไม่ตรงกัน");  
  else if(!regex.test(pw1))
    alert("ควรตั้งรหัสอย่างน้อย 8 ตัวอักษรขึ้นไป และมีตัวเลข ตัวพิมเล็กพิมใหญ่ อย่างน้อย 1 ตัว");
  else {  
    return true;
  }  
return false;
}  
</script>  
  
</body>
 
</html>