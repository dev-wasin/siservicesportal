<?php

 $db->updatedata('tbl_employee','status',($_SESSION["status"]=='Register') ? 'Register' : 'Inactive','emp_id',$_SESSION["emp_id"]); 
 session_destroy();
 header('Location: /');
 ?>