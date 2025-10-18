<?php
include_once 'class/Marine_AES-Encrypt.php';
$marine_encrypt = new marine_encrypt('c03c4a1a1251a96ef2973d1f8bcdb92caa0e5650f333977d08bed45175781e9a');

$username = $_POST['username'];
$password = $marine_encrypt->encrypt($_POST['password']);

$row_infouser = $db->login($username,$password); 
if(!empty($row_infouser)){

  $_SESSION['emp_id'] = $row_infouser['emp_id'];
  $_SESSION['username'] = $row_infouser['username'];
  $_SESSION['emp_name'] = $row_infouser['emp_name'];
  $_SESSION['permission'] =  explode(",",$row_infouser['permission']);
  $_SESSION['status'] =  $row_infouser['status'];
  if($row_infouser['status'] == 'Inactive')
    header('Location: /');
  else if($row_infouser['status'] == 'Register')
    header('Location: /register');
  else{
    session_destroy();
    echo "<script>alert('ผู้ใช้ทำการล็อกอินอยู่ขณะนี้'); window.location = '/';</script>";
  }
}
else{
    echo "<script>alert('ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง'); window.location = '/';</script>";
}
// }
?>
