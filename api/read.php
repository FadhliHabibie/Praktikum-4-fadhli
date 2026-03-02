<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");

if($_SERVER['REQUEST_METHOD']!='GET'){
    http_response_code(405);
    echo json_encode(["message"=>"Method tidak diizinkan"]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$db = (new Database())->getConnection();
$trx = new Transaksi($db);

$stmt = $trx->read();

$data=[];

while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
    $data[]=$row;
}

echo json_encode($data);
?>