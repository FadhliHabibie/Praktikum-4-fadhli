<?php
header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$db=(new Database())->getConnection();
$trx=new Transaksi($db);

$data=json_decode(file_get_contents("php://input"));
$trx->id=$data->id;

if($trx->delete()){
    echo json_encode(["message"=>"Hapus sukses"]);
}else{
    echo json_encode(["message"=>"Gagal"]);
}
?>