<?php
include_once 'class/Marine_AES-Encrypt.php';
include_once 'dbconfig/config.php';
session_start();
$marine_encrypt = new marine_encrypt('c03c4a1a1251a96ef2973d1f8bcdb92caa0e5650f333977d08bed45175781e9a');
$db = new sqloperation();
$conn = $db->connect();
$username = $_POST['username'];
$password = $marine_encrypt->encrypt($_POST['password']);
$row_infouser = $db->login($conn,$username,$password); 
if(!empty($row_infouser)){
$_SESSION['emp_name'] = $row_infouser['emp_name'];

  header('Location: admin');
}
else{
    echo "<script>alert('ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง'); window.location = '../pages/login.php';</script>";
}
?>
