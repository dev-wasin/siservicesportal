<?php
$json = file_get_contents('php://input');
// echo $json;
$data = json_decode($json,true);
// echo $data['customer_id'];
// print_r($data);
$id_customer = $data['customer_id'];
$suc_history = $db->gettreatment_customer($id_customer);
echo json_encode($suc_history,JSON_UNESCAPED_UNICODE)
?>