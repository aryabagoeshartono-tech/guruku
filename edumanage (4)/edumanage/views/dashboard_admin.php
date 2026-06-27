<?php
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

// Menghitung data statistik dinamis untuk Admin
$total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT id_siswa FROM siswa"));
$total_guru  = mysqli_num_rows(mysqli_query($conn, "SELECT id_guru FROM guru"));
$total_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT id_kelas FROM kelas"));
?>

<div class="space-y-6">
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 md:p-8 rounded-3xl shadow-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div>
            <p class="text-xs md:text-sm font-medium text-blue-100 mb-1 tracking-wide">Selamat datang kembali,</p>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">
                Administrator Admin
            </h1>
        </div>
        <div class="flex items-center gap-3 self-end sm:self-center">
            <button class="relative bg-white/15 hover:bg-white/20 text-white p-3 rounded-2xl transition group">
                <i class="fas fa-bell"></i>
                <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 rounded-full border border-blue-600 animate-pulse"></span>
            </button>
            <a href="index.php?page=logout" class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-2xl font-bold text-xs tracking-wide shadow-lg shadow-red-500/20 transition duration-200">
                Keluar <i class="fas fa-sign-out-alt text-xs"></i>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <span class="p-4 bg-blue-50 text-blue-600 text-xl rounded-2xl"><i class="fas fa-school"></i></span>
            <div>
                <span class="block text-2xl font-bold text-slate-800"><?= $total_kelas ?></span>
                <span class="text-xs text-slate-400 font-medium">Total Kelas Binaan</span>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <span class="p-4 bg-emerald-50 text-emerald-600 text-xl rounded-2xl"><i class="fas fa-users"></i></span>
            <div>
                <span class="block text-2xl font-bold text-slate-800"><?= $total_siswa ?></span>
                <span class="text-xs text-slate-400 font-medium">Total Siswa Aktif</span>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <span class="p-4 bg-amber-50 text-amber-600 text-xl rounded-2xl"><i class="fas fa-chalkboard-teacher"></i></span>
            <div>
                <span class="block text-2xl font-bold text-slate-800"><?= $total_guru ?></span>
                <span class="text-xs text-slate-400 font-medium">Total Guru Pengajar</span>
            </div>
        </div>
    </div>

        <div class="space-y-3">
            <h3 class="text-lg font-bold text-slate-800">Pemberitahuan Sistem</h3>
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm space-y-3 text-xs">
                <div class="p-3 bg-red-50 text-red-700 rounded-xl border border-red-100 flex gap-2">
                    <span>📌</span> 5 Lembar tugas matematika siswa kelas 7A belum diperiksa.
                </div>
                <div class="p-3 bg-yellow-50 text-yellow-700 rounded-xl border border-yellow-100 flex gap-2">
                    <span>📌</span> Batas pengisian absensi harian kelas 8B segera ditutup.
                </div>
            </div>
        </div>

    </div>
</div>