<?php
header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Transaksi.php';

$db=(new Database())->getConnection();
$trx=new Transaksi($db);

$data=json_decode(file_get_contents("php://input"));

$trx->id=$data->id;
$trx->tanggal=$data->tanggal;
$trx->keterangan=$data->keterangan;
$trx->tipe=$data->tipe;
$trx->nominal=$data->nominal;

if($trx->update()){
    echo json_encode(["message"=>"Update sukses"]);
}else{
    echo json_encode(["message"=>"Gagal"]);
}
?>