<?php
include_once 'class/Marine_AES-Encrypt.php';
$marine_encrypt = new marine_encrypt('c03c4a1a1251a96ef2973d1f8bcdb92caa0e5650f333977d08bed45175781e9a');

$username = $_POST['username'];
$password = $marine_encrypt->encrypt($_POST['ori_password']);
$password_new = $marine_encrypt->encrypt($_POST['new_password']);
$row_infouser = $db->login($username,$password);
if(!empty($row_infouser)){
  $db->register($username,$password_new); 
  $_SESSION['emp_id'] = $row_infouser['emp_id'];
  $_SESSION['username'] = $row_infouser['username'];
  $_SESSION['emp_name'] =$row_infouser['emp_name'];
  $_SESSION['permission'] =  explode(",",$row_infouser['permission']);
  $_SESSION['status'] =  "Active";
  header('Location: /');
}
else
    echo "<script>alert('รหัสผ่านเดิมไม่ถูกต้อง'); window.location = '/';</script>";

?>
