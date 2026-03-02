<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$db = (new Database())->getConnection();
$trx = new Transaksi($db);

$data=json_decode(file_get_contents("php://input"));

$trx->tanggal=$data->tanggal;
$trx->keterangan=$data->keterangan;
$trx->tipe=$data->tipe;
$trx->nominal=$data->nominal;

if($trx->create()){
    echo json_encode(["message"=>"Data ditambahkan"]);
}else{
    echo json_encode(["message"=>"Gagal"]);
}
?>