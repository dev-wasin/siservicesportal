<?php 
// $permission = (isset($_SESSION["permission"]) ? $_SESSION["permission"] : array("10001","10004","10005","10006"));
// $user_pm = array();
//  foreach($permission as $value){
//    array_push($user_pm,$db->get_permission($value));
//  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>::Sharktank - Login::</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  <style>
    /* Remove the navbar's default margin-bottom and rounded borders */ 
    .navbar {
      margin-bottom: 0;
      border-radius: 0;
    }
.show{
    /* css you want */
    color: blue
}
.hide{
    /* css you want */
    color: red
}
body {
  background: url('https://www.sharktankthailand.com/wp-content/uploads/2020/11/B-scaled.jpg') no-repeat center center fixed;
  -webkit-background-size: cover;
  -moz-background-size: cover;
  background-size: cover;
  -o-background-size: cover;
  height: 100%;
}
/* .card{
  margin : 200px 250px;
} */
  </style>
</head>
<body class="wrapper">
<nav class="navbar navbar-expand-lg navbar-dark shadow-5-strong">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img class="site-logo hidden-xs" src="https://www.sharktankthailand.com/wp-content/uploads/2022/11/SharkTankTH_Logo-1.png" alt="Shark Tank Thailand"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled">Disabled</a>
        </li> -->
      </ul>
      <?php
        if(empty($_SESSION['permission'])){?>
        <!-- <form class="d-flex" action="check" method="post">
          <div class="row">
            <div class="col">
              <input type="text" class="form-control" placeholder="username" name="username">
            </div>
          <div class="col">
              <input type="password" class="form-control" placeholder="password" name="password">
          </div>
          <div class="col">
          <button class="btn btn-outline-success" type="submit">login</button>
          </div>
          </div>
        </form> -->
        <?php } else{?>
          <form class="form-inline">
            <div class="form-group">
              <label for="name" class="text-white"><?=$_SESSION["name_emp"]?></label>
              <a href= "/logout" class="btn btn-danger">LOGOUT</a>
            </div>
          </form>
       <?php } ?>
    </div>
  </div>
</nav>
  
<!-- <div class="container"> 
 <section class="vh-100" style="background-color: #9A616D;"> -->
  <div class="container  h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col col-xl-10">
        <div class="card" style="border-radius: 1rem;">
          <div class="row g-0">
            <div class="col-md-6 col-lg-5 d-none d-md-block">
              <img src="https://www.sharktankthailand.com/wp-content/uploads/2020/11/3-1.jpg"
                alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
            </div>
            <div class="col-md-6 col-lg-7 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

               <form action="/new_register" method="POST" onsubmit="return check()" autocomplete="off">

                  <div class="d-flex align-items-center mb-3 pb-1 ">
                    <i class="fas fa-cubes fa-2x me-3" style="color: #ff6219;"></i>
                    <span class="h1 fw-bold mb-0">Register</span>
                  </div>

                  <!-- <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign into your account</h5> -->

                  <!-- <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example17">รหัสพนักงาน</label> -->
                    <input type="hidden" id="form2Example17" class="form-control form-control-lg" name="id_emp" value="<?=$_SESSION['id_emp']?>" readonly>
                  <!-- </div> -->

                  <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example27">Username</label>
                    <input type="text" id="form2Example27" class="form-control form-control-lg" name="username" value="<?=$_SESSION['username']?>" readonly>
                  </div>
                   <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example27">Old Password</label>
                    <input type="password" id="form2Example27" class="form-control form-control-lg" id="ori_password" name="ori_password" type="password"   required>
                  </div>
                   <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example27">New Password</label>
                    <input  type="password" id="form2Example27" class="form-control form-control-lg" name="new_password" type="password" required>
                  </div>
                   <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example27">Comfirm Password</label>
                    <input  type="password" id="form2Example27" class="form-control form-control-lg" id="confirm_password" name="confirm_password" type="password"  required>
                  </div>
                  <div class="pt-1 mb-4">
                    <button class="btn btn-dark btn-lg btn-block" type="submit">Submit</button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<!-- </section>
</div> -->
<!-- <form action="/new_register" method="POST" onsubmit="return check()" autocomplete="off">
                <div class="form-group">
                        <label>รหัสพนักงาน</label>
                        <input class="form-control form-control-lg" name="id_emp" value="<?=$_SESSION['id_emp']?>" readonly>
                    </div>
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
                </form> -->

 
<!-- <div class="row row-cols-1 row-cols-md-4 g-4">
  <div class="col">
    <div class="card">
      <img src="assets/images/menu_hr.png" class="card-img-top" alt="..." width="100px">
      <div class="card-body">
        <h5 class="card-title">revones  platform</h5>
        <p class="card-text">โปรแกรม POS</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card">
      <img src="assets/images/logo_csms.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">clinic.revones</h5>
        <p class="card-text">โปรแกรม POS</p>
      </div>
    </div>
  </div>
</div> -->
</div>

<!-- <footer class="container-fluid text-center">
  <p>Footer Text</p>
</footer> -->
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
$('.showOrHide').click(function(e){
    var target = e.currentTarget
    $(target).hasClass('show')?hidePassword($(target)):showPassword($(target))
})
function hidePassword(e){
    e.removeClass('show').addClass('hide')
    e.prev('input').attr('type','password')
}
function showPassword(e){
    e.removeClass('hide').addClass('show')
    e.prev('input').attr('type','text')
}
</script>  
</body>
</html>
