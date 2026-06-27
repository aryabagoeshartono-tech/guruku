<?php
// Proteksi halaman: Pastikan user sudah login
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

// Mengambil parameter filter jika ada
$filter_kelas = isset($_GET['cari_kelas']) ? mysqli_real_escape_string($conn, trim($_GET['cari_kelas'])) : '';
$cari_nama   = isset($_GET['cari_nama']) ? mysqli_real_escape_string($conn, trim($_GET['cari_nama'])) : '';
$filter_mapel = isset($_GET['cari_mapel']) ? mysqli_real_escape_string($conn, trim($_GET['cari_mapel'])) : '';

// Query mengambil opsi daftar mata pelajaran unik untuk dropdown filter
$query_opt_mapel = mysqli_query($conn, "SELECT DISTINCT IFNULL(nama_mapel, 'Umum') as nama_mapel FROM nilai WHERE nama_mapel IS NOT NULL AND nama_mapel != '' ORDER BY nama_mapel ASC");

// Query utama mengambil data nilai & absensi siswa sekaligus berdasarkan mata pelajaran
$query_string = "SELECT s.id_siswa, s.nama_siswa, k.nama_kelas, 
                        IFNULL(n.nama_mapel, 'Umum') as nama_mapel,
                        IFNULL(n.tugas1, 0) as tugas1, 
                        IFNULL(n.tugas2, 0) as tugas2, 
                        IFNULL(n.tugas3, 0) as tugas3,
                        SUM(CASE WHEN a.status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                        SUM(CASE WHEN a.status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                        SUM(CASE WHEN a.status = 'izin' THEN 1 ELSE 0 END) as izin,
                        SUM(CASE WHEN a.status = 'alfa' THEN 1 ELSE 0 END) as alfa
                 FROM siswa s 
                 JOIN kelas k ON s.id_kelas = k.id_kelas 
                 LEFT JOIN nilai n ON s.id_siswa = n.id_siswa 
                 LEFT JOIN absensi a ON (s.id_siswa = a.id_siswa AND n.nama_mapel = a.nama_mapel)
                 WHERE 1=1";

if (!empty($filter_kelas)) { $query_string .= " AND k.nama_kelas LIKE '%$filter_kelas%'"; }
if (!empty($cari_nama)) { $query_string .= " AND s.nama_siswa LIKE '%$cari_nama%'"; }
if (!empty($filter_mapel)) { $query_string .= " AND n.nama_mapel = '$filter_mapel'"; }

$query_string .= " GROUP BY s.id_siswa, n.nama_mapel ORDER BY k.nama_kelas ASC, s.nama_siswa ASC, n.nama_mapel ASC";
$query_laporan = mysqli_query($conn, $query_string);

// Simpan hasil query ke array agar bisa dipakai berulang
$data_siswa_array = [];
while ($r = mysqli_fetch_assoc($query_laporan)) {
    $data_siswa_array[] = $r;
}
?>

<style>
    /* Format lembaran raport tersembunyi di layar normal */
    .area-cetak-jabaran { display: none; }

    @media print {
        /* Sembunyikan sidebar, navbar, tombol filter, dan semua ornamen bawaan aplikasi web */
        aside, #sidebar-menu, #sidebar-overlay, .bg-white.p-5, nav, button, header, .no-print, .space-y-6 > div:first-child, .bg-white.rounded-2xl {
            display: none !important;
        }
        /* Tampilkan halaman cetak jabaran raport */
        .area-cetak-jabaran { display: block !important; background: #fff; color: #000; }
        .lembar-raport { max-width: 100%; page-break-after: always; padding: 20px 0; font-family: sans-serif; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 22px; color: #1e3a8a; font-weight: bold; }
        .biodata-table { width: 100%; font-size: 13px; margin-bottom: 20px; }
        .nilai-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        .nilai-table th, .nilai-table td { border: 1px solid #000; padding: 10px; text-align: left; }
        .nilai-table th { background-color: #f1f5f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .ttd-area { margin-top: 40px; display: flex; justify-content: space-between; font-size: 13px; }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-space { height: 60px; }
    }
</style>

<div class="space-y-6 no-print">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800">Cetak Laporan Akademik</h2>
            <p class="text-xs text-slate-400 font-medium">Pusat pencetakan dokumen hasil studi (KHS/Raport) dan akumulasi presensi siswa berdasarkan subjek.</p>
        </div>
        
        <?php if (count($data_siswa_array) > 0): ?>
        <div>
            <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-md flex items-center gap-2">
                <i class="fas fa-print"></i> Cetak Jabaran Lembar Raport
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <form action="index.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end text-xs font-bold text-slate-700">
            <input type="hidden" name="page" value="laporan"> 
            <div>
                <label class="block text-slate-600 mb-1.5 uppercase">Filter Berdasarkan Kelas</label>
                <input type="text" name="cari_kelas" value="<?= htmlspecialchars($filter_kelas) ?>" placeholder="Contoh: 7A, 7B" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-medium text-slate-800">
            </div>
            <div>
                <label class="block text-slate-600 mb-1.5 uppercase">Cari Nama Siswa</label>
                <input type="text" name="cari_nama" value="<?= htmlspecialchars($cari_nama) ?>" placeholder="Ketik nama siswa..." class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-medium text-slate-800">
            </div>
            <div>
                <label class="block text-slate-600 mb-1.5 uppercase">Filter Mata Pelajaran</label>
                <select name="cari_mapel" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none font-medium text-slate-800">
                    <option value="">-- Semua Mapel --</option>
                    <?php while ($m_opt = mysqli_fetch_assoc($query_opt_mapel)): ?>
                        <option value="<?= htmlspecialchars($m_opt['nama_mapel']) ?>" <?= $filter_mapel == $m_opt['nama_mapel'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m_opt['nama_mapel']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-xl transition shadow-md flex items-center justify-center gap-1.5">
                    <i class="fas fa-search"></i> Saring Data
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-4 bg-slate-50/50 font-bold text-xs text-slate-500 uppercase tracking-wider border-b">
            <i class="fas fa-file-alt mr-1"></i> Pratinjau Ringkasan Laporan Siswa
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold bg-slate-50/30">
                        <th class="p-4 text-center w-12">No</th>
                        <th class="p-4">Nama Siswa</th>
                        <th class="p-4">Mata Pelajaran</th>
                        <th class="p-4 text-center">Kelas</th>
                        <th class="p-4 text-center">Rata-Rata Nilai</th>
                        <th class="p-4 text-center text-emerald-600">Hadir</th>
                        <th class="p-4 text-center text-amber-500">Sakit/Izin</th>
                        <th class="p-4 text-center text-red-500">Alfa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    <?php 
                    $no = 1;
                    if (count($data_siswa_array) > 0):
                        foreach ($data_siswa_array as $row): 
                            $rata_rata = ($row['tugas1'] * 0.3) + ($row['tugas2'] * 0.3) + ($row['tugas3'] * 0.4);
                            $sakit_izin = $row['sakit'] + $row['izin'];
                    ?>
                    <tr class="hover:bg-slate-50/50">
                        <td class="p-4 text-center text-slate-400"><?= $no++ ?></td>
                        <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td class="p-4 font-semibold text-slate-600"><?= htmlspecialchars($row['nama_mapel']) ?></td>
                        <td class="p-4 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                <?= htmlspecialchars($row['nama_kelas']) ?>
                            </span>
                        </td>
                        <td class="p-4 text-center font-bold text-blue-600"><?= number_format($rata_rata, 1) ?></td>
                        <td class="p-4 text-center text-emerald-600 font-semibold"><?= $row['hadir'] ?></td>
                        <td class="p-4 text-center text-amber-500 font-semibold"><?= $sakit_izin ?></td>
                        <td class="p-4 text-center text-red-500 font-semibold"><?= $row['alfa'] ?></td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr><td colspan="8" class="p-8 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="area-cetak-jabaran">
    <?php 
    if (count($data_siswa_array) > 0):
        // Mengelompokkan data berdasarkan siswa agar evaluasi multi-mapel tampil rapi dalam selembar kertas per anak
        $siswa_grouped = [];
        foreach ($data_siswa_array as $item) {
            $siswa_grouped[$item['id_siswa']]['nama'] = $item['nama_siswa'];
            $siswa_grouped[$item['id_siswa']]['kelas'] = $item['nama_kelas'];
            $siswa_grouped[$item['id_siswa']]['list'][] = $item;
        }

        foreach ($siswa_grouped as $id_s => $det_siswa):
    ?>
    <div class="lembar-raport">
        <div class="kop-surat">
            <h2>EDUMANAGE ACADEMIC REPORT</h2>
            <p>Laporan Hasil Evaluasi Capaian Belajar & Rincian Presensi Siswa</p>
        </div>

        <table class="biodata-table">
            <tr>
                <td width="20%">Nama Lengkap</td>
                <td width="2%">:</td>
                <td width="43%" style="font-size: 15px; font-weight: bold;"><?= htmlspecialchars($det_siswa['nama']) ?></td>
                <td width="15%">Tahun Ajaran</td>
                <td width="2%">:</td>
                <td width="18%">2026/2027</td>
            </tr>
            <tr>
                <td>Kelas Binaan</td>
                <td>:</td>
                <td>Kelas <?= htmlspecialchars($det_siswa['kelas']) ?></td>
                <td>Semester</td>
                <td>:</td>
                <td>Genap</td>
            </tr>
        </table>

        <table class="nilai-table">
            <thead>
                <tr>
                    <th>Mata Pelajaran</th>
                    <th class="text-center" width="12%">T1 (30%)</th>
                    <th class="text-center" width="12%">T2 (30%)</th>
                    <th class="text-center" width="12%">T3 (40%)</th>
                    <th class="text-center" width="15%">Rata-Rata</th>
                    <th class="text-center" width="18%">Presensi (H/S-I/A)</th>
                    <th class="text-center" width="15%">Kualifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($det_siswa['list'] as $m): 
                    $t1 = $m['tugas1']; $t2 = $m['tugas2']; $t3 = $m['tugas3'];
                    $total_sakit_izin = $m['sakit'] + $m['izin'];
                    $rata_rata = ($t1 * 0.3) + ($t2 * 0.3) + ($t3 * 0.4);
                    
                    if($rata_rata >= 85) { $predikat = "A (Sangat Baik)"; }
                    elseif($rata_rata >= 75) { $predikat = "B (Baik)"; }
                    elseif($rata_rata >= 60) { $predikat = "C (Cukup)"; }
                    else { $predikat = "D (Kurang)"; }
                ?>
                <tr>
                    <td class="font-bold"><?= htmlspecialchars($m['nama_mapel']) ?></td>
                    <td class="text-center"><?= $t1 ?></td>
                    <td class="text-center"><?= $t2 ?></td>
                    <td class="text-center"><?= $t3 ?></td>
                    <td class="text-center font-bold" style="color: #2563eb;"><?= number_format($rata_rata, 1) ?></td>
                    <td class="text-center font-bold" style="font-size: 11px;">
                        <?= $m['hadir'] ?> / <?= $total_sakit_izin ?> / <?= $m['alfa'] ?>
                    </td>
                    <td class="text-center font-bold"><?= $predikat ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="ttd-area">
            <div class="ttd-box">
                <p>Mengetahui,</p>
                <p style="margin-top:-10px;">Orang Tua / Wali Murid</p>
                <div class="ttd-space"></div>
                <p style="border-bottom:1px solid #000; width:160px; margin:0 auto;"></p>
            </div>
            <div class="ttd-box">
                <p>Serang, <?= date('d M 2026') ?></p>
                <p style="margin-top:-10px;">Wali Kelas</p>
                <div class="ttd-space"></div>
                <p style="border-bottom:1px solid #000; width:160px; margin:0 auto; font-weight:bold;"><?= $_SESSION['nama_guru'] ?? 'Administrator' ?></p>
            </div>
        </div>
    </div>
    <?php 
        endforeach;
    endif; 
    ?>
</div>