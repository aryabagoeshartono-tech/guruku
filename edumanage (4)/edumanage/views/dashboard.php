<?php

if (!isset($_SESSION['login'])) {

    echo "<script>window.location.href='index.php?page=login';</script>";

    exit;

}



// 1. Inisialisasi variabel dengan pengecekan aman

$level    = $_SESSION['level'] ?? '';

$id_guru  = $_SESSION['id_guru'] ?? '';



// 2. Logika Query Berdasarkan Level

if ($level === 'admin') {

    $total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT id_siswa FROM siswa"));

    $total_guru  = mysqli_num_rows(mysqli_query($conn, "SELECT id_guru FROM guru"));

    $total_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT id_kelas FROM kelas"));

} else {

    // Memperbaiki Query: JOIN ke tabel mapel untuk mengambil nama mapel

    $query_jadwal = mysqli_query($conn, "SELECT j.*, k.nama_kelas, m.nama_mapel

                                         FROM jadwal j

                                         JOIN kelas k ON j.id_kelas = k.id_kelas

                                         JOIN mapel m ON j.id_mapel = m.id_mapel

                                         WHERE j.id_guru = '$id_guru'

                                         ORDER BY j.jam_mulai ASC");

    $total_jadwal = mysqli_num_rows($query_jadwal);

}

?>



<div class="space-y-6">

    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-8 rounded-3xl shadow-xl relative overflow-hidden mb-6">

        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

        <p class="text-sm font-medium text-blue-100 mb-1">Selamat datang kembali,</p>

        <h1 class="text-3xl font-extrabold tracking-tight">

            <?= ($level === 'admin') ? 'Administrator Sistem' : htmlspecialchars($_SESSION['nama_guru'] ?? 'Guru'); ?>

        </h1>

    </div>



    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <?php if ($level === 'admin'): ?>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">

                <span class="p-4 bg-blue-50 text-blue-600 text-xl rounded-2xl"><i class="fas fa-school"></i></span>

                <div><span class="block text-2xl font-bold text-slate-800"><?= $total_kelas ?></span><span class="text-xs text-slate-400">Total Kelas</span></div>

            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">

                <span class="p-4 bg-emerald-50 text-emerald-600 text-xl rounded-2xl"><i class="fas fa-users"></i></span>

                <div><span class="block text-2xl font-bold text-slate-800"><?= $total_siswa ?></span><span class="text-xs text-slate-400">Total Siswa</span></div>

            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">

                <span class="p-4 bg-amber-50 text-amber-600 text-xl rounded-2xl"><i class="fas fa-chalkboard-teacher"></i></span>

                <div><span class="block text-2xl font-bold text-slate-800"><?= $total_guru ?></span><span class="text-xs text-slate-400">Total Guru</span></div>

            </div>

        <?php else: ?>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">

                <span class="p-4 bg-blue-50 text-blue-600 text-xl rounded-2xl"><i class="fas fa-school"></i></span>

                <div><span class="block text-2xl font-bold text-slate-800"><?= $total_kelas ?? '0' ?></span><span class="text-xs text-slate-400">Total Kelas</span></div>

            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">

                <span class="p-4 bg-emerald-50 text-emerald-600 text-xl rounded-2xl"><i class="fas fa-calendar-alt"></i></span>

                <div><span class="block text-2xl font-bold text-slate-800"><?= $total_jadwal ?></span><span class="text-xs text-slate-400">Jadwal Mengajar</span></div>

            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">

                <span class="p-4 bg-amber-50 text-amber-600 text-xl rounded-2xl"><i class="fas fa-tasks"></i></span>

                <div><span class="block text-2xl font-bold text-slate-800">5</span><span class="text-xs text-slate-400">Tugas Dinilai</span></div>

            </div>

        <?php endif; ?>

    </div>



    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-3">

            <?php if ($level !== 'admin'): ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    <?php if (isset($query_jadwal) && mysqli_num_rows($query_jadwal) > 0): ?>

                        <?php while($row = mysqli_fetch_assoc($query_jadwal)): ?>

                        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-blue-200 transition">

                            <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-1 rounded-lg font-bold">

                                <?= substr($row['jam_mulai'],0,5) ?> - <?= substr($row['jam_selesai'],0,5) ?>

                            </span>

                            <h4 class="text-base font-bold text-slate-700 mt-2"><?= htmlspecialchars($row['nama_mapel']) ?></h4>

                            <p class="text-xs text-slate-400 mt-1"><i class="fas fa-door-open mr-1"></i> Kelas: <?= htmlspecialchars($row['nama_kelas']) ?></p>

                        </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                    <?php endif; ?>

                </div>

            <?php else: ?>

                <h3 class="text-lg font-bold text-slate-800">Panel Administrasi</h3>

                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm text-center text-slate-500">

                    <i class="fas fa-user-shield text-4xl mb-4 text-indigo-300"></i>

                    <p>Selamat datang, Admin. Gunakan menu navigasi di samping untuk mengelola data sekolah secara penuh.</p>

                </div>

            <?php endif; ?>

        </div>



        <div class="space-y-3">

            <h3 class="text-lg font-bold text-slate-800">Pemberitahuan</h3>

            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm space-y-3 text-xs">

                <div class="p-3 bg-red-50 text-red-700 rounded-xl border border-red-100">📌 Tugas kelas 7A belum diperiksa.</div>

                <div class="p-3 bg-yellow-50 text-yellow-700 rounded-xl border border-yellow-100">📌 Batas pengisian absensi segera ditutup.</div>

            </div>

        </div>

    </div>

</div>



