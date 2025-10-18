<?php 
$permission = (isset($_SESSION["permission"]) ? $_SESSION["permission"] : array("10001","10004","10005","10006"));
$user_pm = array();
 foreach($permission as $value){
   array_push($user_pm,$db->get_permission($value));
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>::SI Service Portal::</title>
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

body {
  background: url('assets/images/bg_company.jpg') no-repeat center center fixed;
  -webkit-background-size: cover;
  -moz-background-size: cover;
  background-size: cover;
  -o-background-size: cover;
  height: 100%;
}
.card-img-top{
  width:100%;
  height:150px;
}
.card{
  margin-bottom:5px;
}
@media only screen and (max-width: 600px) {
  .card-img-top{
  width:100%;
  height:auto;
}
}
  </style>
</head>
<body class="wrapper">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">SI Service Portal</a>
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
        <form class="d-flex" action="check" method="post">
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
        </form>
        <?php } else{?>
          <form class="form-inline">
            <div class="form-group">
              <label for="name"><?=$_SESSION['emp_name']?></label>
              <a href= "/logout" class="btn btn-danger">logout</a>
            </div>
          </form>
       <?php } ?>
    </div>
  </div>
</nav>
  
<div class="container">    <br>
  <h3 class="text-center text-white" >Services</h3><br>
  <div class="row">
  <?php foreach($user_pm as $pm) {?>
  <div class="col-sm-2">
    <div class="card">
      <img src="<?=$pm['sys_path']?>" class="card-img-top" alt="..."  >
      <div class="card-body">
        <!-- <h5 class="card-title">tiger ehr for enterprise</h5> -->
        <p class="card-text"><?=$pm['sys_name']?></p>
        <a href="<?=$pm['sys_link']?>" class="btn btn-primary">เข้าใช้งาน</a>
      </div>
    </div>
  </div>
  <?php } ?>
  
  
</div>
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

</body>
</html>
