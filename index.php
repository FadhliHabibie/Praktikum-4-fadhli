<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>FinanceFlow — Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen pb-24 md:pb-10">

<div class="max-w-6xl mx-auto px-4 py-6 md:py-8">

    <div class="flex items-center justify-between mb-8 animate__animated animate__fadeIn">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-slate-800">
                Finance<span class="text-indigo-600">Flow</span>
            </h1>
            <p class="text-slate-500 text-xs md:text-sm italic font-medium">Monitoring Keuangan Anda</p>
        </div>

        <button onclick="toggleModal('modalTambah', true)" 
                class="hidden md:flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-bold transition-all shadow-lg shadow-indigo-100">
            <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Transaksi
        </button>
    </div>


    <!-- SUMMARY -->
    <div class="flex md:grid md:grid-cols-3 gap-4 overflow-x-auto no-scrollbar pb-4 -mx-4 px-4 md:mx-0 mb-6 animate__animated animate__fadeInUp">

        <div class="min-w-[260px] md:min-w-full glass-card p-6 rounded-[2rem] border border-white shadow-sm ring-1 ring-slate-200/50 flex-shrink-0">
            <div class="flex items-center gap-3 mb-4 text-indigo-600">
                <i data-lucide="wallet" class="w-5 h-5"></i>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Total Saldo</p>
            </div>
            <p id="saldo" class="text-2xl font-extrabold tracking-tight text-slate-800">Rp 0</p>
        </div>

        <div class="min-w-[260px] md:min-w-full glass-card p-6 rounded-[2rem] border border-white shadow-sm ring-1 ring-slate-200/50 flex-shrink-0">
            <div class="flex items-center gap-3 mb-4 text-emerald-600">
                <i data-lucide="arrow-down-left" class="w-5 h-5"></i>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Pemasukan</p>
            </div>
            <p id="masuk" class="text-2xl font-extrabold text-emerald-600 tracking-tight">Rp 0</p>
        </div>

        <div class="min-w-[260px] md:min-w-full glass-card p-6 rounded-[2rem] border border-white shadow-sm ring-1 ring-slate-200/50 flex-shrink-0">
            <div class="flex items-center gap-3 mb-4 text-rose-600">
                <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Pengeluaran</p>
            </div>
            <p id="keluar" class="text-2xl font-extrabold text-rose-600 tracking-tight">Rp 0</p>
        </div>

    </div>


    <!-- TABLE -->
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/40 overflow-hidden border border-slate-100 animate__animated animate__fadeInUp">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Riwayat Transaksi</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-400 text-[10px] uppercase tracking-[0.2em]">
                        <th class="p-6 font-bold">Info</th>
                        <th class="p-6 font-bold">Nominal</th>
                        <th class="p-6 font-bold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelTransaksi" class="divide-y divide-slate-50"></tbody>

            </table>
        </div>
    </div>

</div>


<!-- FLOAT BUTTON -->
<button onclick="toggleModal('modalTambah', true)" class="md:hidden fixed bottom-8 right-6 w-16 h-16 bg-indigo-600 text-white rounded-[1.8rem] shadow-2xl flex items-center justify-center z-40 active:scale-90 transition-transform">
<i data-lucide="plus" class="w-8 h-8"></i>
</button>


<!-- MODAL TAMBAH -->
<div id="modalTambah" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-end md:items-center justify-center p-0 md:p-4">
<div class="bg-white w-full max-w-md rounded-t-[3rem] md:rounded-[2.5rem] shadow-2xl">

<div class="p-8">
<div class="flex justify-between items-center mb-6">
<h3 class="text-xl font-bold text-slate-800">Transaksi Baru</h3>
<button onclick="toggleModal('modalTambah', false)" class="p-2 bg-slate-100 rounded-full">
<i data-lucide="x" class="w-5 h-5"></i>
</button>
</div>

<form id="formTambah" class="space-y-4">

<div class="grid grid-cols-2 gap-4">
<input type="date" name="tanggal" class="w-full border-none rounded-2xl p-4 bg-slate-50" required>
<select name="tipe" class="w-full border-none rounded-2xl p-4 bg-slate-50">
<option value="masuk">Masuk</option>
<option value="keluar">Keluar</option>
</select>
</div>

<input type="text" name="keterangan" placeholder="Keterangan..." class="w-full border-none rounded-2xl p-4 bg-slate-50" required>
<input type="number" name="nominal" placeholder="Rp 0" class="w-full border-none rounded-2xl p-4 bg-slate-50 font-extrabold text-xl" required>

<button class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold hover:bg-indigo-700 shadow-xl mt-4">
Simpan Transaksi
</button>

</form>
</div>
</div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="modalHapus"
class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 animate__animated animate__fadeIn">
  <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl p-6 text-center">
    
    <h3 class="text-lg font-bold text-slate-800 mb-2">Yakin hapus data?</h3>
    <p class="text-slate-500 text-sm mb-5">Data yang dihapus tidak bisa dikembalikan.</p>

    <div class="flex gap-3">
      <button onclick="tutupModal()" 
        class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded-lg font-semibold">
        Batal
      </button>

      <button onclick="confirmHapus()"
class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg font-semibold">
Ya, Hapus
</button>
    </div>

  </div>
</div>



<script>
let idHapus = null;
lucide.createIcons();

function toggleModal(id, show){
    document.getElementById(id).classList.toggle("hidden", !show);
}


// =======================
// LOAD DATA
// =======================
async function loadData(){
    const res = await fetch("api/read.php");
    const data = await res.json();

    const tbody = document.getElementById("tabelTransaksi");
    tbody.innerHTML="";

    let saldo=0, masuk=0, keluar=0;

    data.forEach(d=>{

        if(d.tipe==="masuk"){
            masuk+=parseInt(d.nominal);
            saldo+=parseInt(d.nominal);
        }else{
            keluar+=parseInt(d.nominal);
            saldo-=parseInt(d.nominal);
        }

        tbody.innerHTML+=`
        <tr class="hover:bg-slate-50/50 transition-all group">
            <td class="p-6">
                <p class="font-bold text-slate-800">${d.keterangan}</p>
                <p class="text-[11px] text-slate-400 mt-1 uppercase font-bold">
                ${new Date(d.tanggal).toLocaleDateString()} • ${d.tipe}
                </p>
            </td>
            <td class="p-6">
                <p class="font-extrabold ${d.tipe=='masuk'?'text-emerald-600':'text-rose-600'}">
                ${d.tipe=='masuk'?'+':'-'} Rp ${Number(d.nominal).toLocaleString()}
                </p>
            </td>
            <td class="p-6 text-center">
                <div class="flex justify-center gap-2">
                    <a href="edit.php?id=${d.id}" class="p-2 text-indigo-500">Edit</a>
                  <button onclick="bukaModal(${d.id})" class="p-2 text-rose-500">Hapus</button>
                </div>
            </td>
        </tr>`;
    });

    document.getElementById("saldo").innerText="Rp "+saldo.toLocaleString();
    document.getElementById("masuk").innerText="Rp "+masuk.toLocaleString();
    document.getElementById("keluar").innerText="Rp "+keluar.toLocaleString();
}

loadData();


// =======================
// TAMBAH
// =======================
document.getElementById("formTambah").addEventListener("submit", async e=>{
    e.preventDefault();

    const f=e.target;

    await fetch("api/create.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({
            tanggal:f.tanggal.value,
            keterangan:f.keterangan.value,
            tipe:f.tipe.value,
            nominal:f.nominal.value
        })
    });

    toggleModal('modalTambah',false);
    loadData();
    f.reset();
});


// =======================
// DELETE
// =======================




function bukaModal(id){
    idHapus = id;
    const modal = document.getElementById('modalHapus');
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function tutupModal(){
    document.getElementById('modalHapus').classList.add("hidden");
}

async function confirmHapus(){
    if(!idHapus) return;

    await fetch("api/delete.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({id:idHapus})
    });

    tutupModal();
    loadData();
}

</script>
</body>
</html>