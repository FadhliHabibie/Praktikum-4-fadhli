<?php
require 'config/database.php';

$database = new Database();
$pdo = $database->getConnection();

$id = $_GET['id'];
$data = $pdo->prepare("SELECT * FROM transaksi WHERE id=?");
$data->execute([$id]);
$d = $data->fetch();

if(!$d){
    header("Location: index.php");
    exit;
}

if(isset($_POST['update'])){
    $sql = "UPDATE transaksi 
            SET tanggal=?, keterangan=?, tipe=?, nominal=? 
            WHERE id=?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['tanggal'],
        $_POST['keterangan'],
        $_POST['tipe'],
        $_POST['nominal'],
        $id
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Transaksi — FinanceFlow</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

<div class="bg-white w-full max-w-md rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
  <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3 text-indigo-600">
    <i data-lucide="edit-3" class="w-6 h-6"></i>
    <h2 class="text-xl font-bold text-slate-800">Edit Transaksi</h2>
  </div>

  <form method="POST" class="p-6 space-y-4">
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal</label>
        <input type="date" name="tanggal" value="<?= $d['tanggal']; ?>" class="w-full border-slate-200 rounded-xl p-3 bg-slate-50 border focus:ring-indigo-500 focus:border-indigo-500" required>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan</label>
        <input type="text" name="keterangan" value="<?= $d['keterangan']; ?>" class="w-full border-slate-200 rounded-xl p-3 bg-slate-50 border focus:ring-indigo-500 focus:border-indigo-500" required>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe</label>
            <select name="tipe" class="w-full border-slate-200 rounded-xl p-3 bg-slate-50 border focus:ring-indigo-500 focus:border-indigo-500">
                <option value="masuk" <?= $d['tipe']=='masuk'?'selected':''; ?>>Masuk</option>
                <option value="keluar" <?= $d['tipe']=='keluar'?'selected':''; ?>>Keluar</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nominal</label>
            <input type="number" name="nominal" value="<?= $d['nominal']; ?>" class="w-full border-slate-200 rounded-xl p-3 bg-slate-50 border focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
    </div>

    <div class="pt-4 flex flex-col gap-3">
        <button name="update" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
            Perbarui Data
        </button>
        <a href="index.php" class="w-full bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition-all text-center">
            Kembali
        </a>
    </div>
  </form>
</div>

<script>lucide.createIcons();</script>
</body>
</html>