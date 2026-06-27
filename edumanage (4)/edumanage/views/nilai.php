<?php
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

$filter_kelas = isset($_GET['cari_kelas']) ? mysqli_real_escape_string($conn, trim($_GET['cari_kelas'])) : '';
$cari_nama   = isset($_GET['cari_nama']) ? mysqli_real_escape_string($conn, trim($_GET['cari_nama'])) : '';
$filter_mapel = isset($_GET['cari_mapel']) ? mysqli_real_escape_string($conn, trim($_GET['cari_mapel'])) : '';

// Query mengambil opsi daftar mata pelajaran yang unik dari tabel nilai untuk dropdown filter
$query_opt_mapel = mysqli_query($conn, "SELECT DISTINCT IFNULL(nama_mapel, 'Umum') as nama_mapel FROM nilai WHERE nama_mapel IS NOT NULL AND nama_mapel != '' ORDER BY nama_mapel ASC");

// Query disesuaikan untuk menarik data Mata Pelajaran (mapel) dengan filter pencarian lengkap
$query_string = "SELECT s.id_siswa, s.nama_siswa, k.nama_kelas, 
                        IFNULL(n.nama_mapel, 'Umum') as nama_mapel,
                        IFNULL(n.tugas1, 0) as tugas1, 
                        IFNULL(n.tugas2, 0) as tugas2, 
                        IFNULL(n.tugas3, 0) as tugas3 
                 FROM siswa s 
                 JOIN kelas k ON s.id_kelas = k.id_kelas 
                 LEFT JOIN nilai n ON s.id_siswa = n.id_siswa 
                 WHERE 1=1";

if (!empty($filter_kelas)) { $query_string .= " AND k.nama_kelas LIKE '%$filter_kelas%'"; }
if (!empty($cari_nama)) { $query_string .= " AND s.nama_siswa LIKE '%$cari_nama%'"; }
if (!empty($filter_mapel)) { $query_string .= " AND n.nama_mapel = '$filter_mapel'"; }

$query_string .= " ORDER BY s.nama_siswa ASC, n.nama_mapel ASC";
$query_nilai  = mysqli_query($conn, $query_string);

$data_nilai = [];
while ($row = mysqli_fetch_assoc($query_nilai)) { $data_nilai[] = $row; }
?>

<style>
    .print-layout { display: none; }
    @media print {
        aside, nav, header, form, button, .no-print, .bg-white, input { display: none !important; }
        .print-layout { display: block !important; background: #fff; }
        .page-siswa { max-width: 800px; margin: 0 auto; padding: 30px 0; page-break-after: always; font-family: sans-serif; color: #000; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h2 { margin: 0; font-size: 22px; color: #1e3a8a; font-weight: bold; }
        .table-bio { width: 100%; font-size: 13px; margin-bottom: 15px; font-weight: bold; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 10px; }
        .table-data th { background-color: #f1f5f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .ttd-row { margin-top: 50px; display: flex; justify-content: space-between; font-size: 13px; }
        .ttd-item { text-align: center; width: 200px; }
        .ttd-gap { height: 60px; }
    }
</style>

<div class="space-y-6 no-print">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800">Pusat Rekapitulasi Nilai Siswa</h2>
            <p class="text-xs text-slate-400 font-medium">Pemantauan nilai akademik siswa berdasarkan mata pelajaran.</p>
        </div>
        <?php if (count($data_nilai) > 0): ?>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-md flex items-center gap-2">
                <i class="fas fa-print"></i> Cetak Laporan Nilai Jabaran
            </button>
        <?php endif; ?>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <form action="index.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end text-xs font-bold text-slate-700">
            <input type="hidden" name="page" value="nilai">
            <div>
                <label class="block text-slate-600 mb-1.5 uppercase">Cari Berdasarkan Kelas</label>
                <input type="text" name="cari_kelas" value="<?= htmlspecialchars($filter_kelas) ?>" placeholder="Ketik Kelas (Contoh: 7A, 7B)" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none font-medium text-slate-800">
            </div>
            <div>
                <label class="block text-slate-600 mb-1.5 uppercase">Cari Nama Siswa</label>
                <input type="text" name="cari_nama" value="<?= htmlspecialchars($cari_nama) ?>" placeholder="Ketik nama siswa..." class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none font-medium text-slate-800">
            </div>
            <div>
                <label class="block text-slate-600 mb-1.5 uppercase">Pilihan Mata Pelajaran</label>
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
                    <i class="fas fa-search"></i> Cari & Filter Data
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold bg-slate-50/30">
                        <th class="p-4 text-center w-12">No</th>
                        <th class="p-4">Nama Lengkap Siswa</th>
                        <th class="p-4">Mata Pelajaran</th>
                        <th class="p-4 text-center">Kelas</th>
                        <th class="p-4 text-center">Tugas 1</th>
                        <th class="p-4 text-center">Tugas 2</th>
                        <th class="p-4 text-center">Tugas 3</th>
                        <th class="p-4 text-center">Rata-Rata</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    <?php 
                    $no = 1;
                    if (count($data_nilai) > 0):
                        foreach ($data_nilai as $row): 
                            $rata = ($row['tugas1'] * 0.3) + ($row['tugas2'] * 0.3) + ($row['tugas3'] * 0.4);
                    ?>
                    <tr class="hover:bg-slate-50/50">
                        <td class="p-4 text-center text-slate-400"><?= $no++ ?></td>
                        <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td class="p-4 font-semibold text-slate-600"><?= htmlspecialchars($row['nama_mapel']) ?></td>
                        <td class="p-4 text-center"><span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600"><?= htmlspecialchars($row['nama_kelas']) ?></span></td>
                        <td class="p-4 text-center"><?= $row['tugas1'] ?></td>
                        <td class="p-4 text-center"><?= $row['tugas2'] ?></td>
                        <td class="p-4 text-center"><?= $row['tugas3'] ?></td>
                        <td class="p-4 text-center font-bold text-blue-600"><?= number_format($rata, 1) ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="8" class="p-8 text-center text-slate-400">Siswa tidak ditemukan atau data rekap kosong.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="print-layout">
    <?php 
    // Mengelompokkan data berdasarkan siswa agar satu siswa dicetak dalam satu lembar penuh berseri mapelnya
    $siswa_grouped = [];
    foreach ($data_nilai as $item) {
        $siswa_grouped[$item['id_siswa']]['nama'] = $item['nama_siswa'];
        $siswa_grouped[$item['id_siswa']]['kelas'] = $item['nama_kelas'];
        $siswa_grouped[$item['id_siswa']]['mapel_list'][] = $item;
    }

    foreach ($siswa_grouped as $id_s => $det_siswa):
    ?>
    <div class="page-siswa">
        <div class="kop">
            <h2>EDUMANAGE ACADEMIC REPORT</h2>
            <p>Laporan Hasil Evaluasi Hasil Studi Komponen Nilai Siswa</p>
        </div>
        <table class="table-bio">
            <tr>
                <td width="20%">Nama Lengkap</td><td width="2%">:</td><td width="43%"><?= htmlspecialchars($det_siswa['nama']) ?></td>
                <td width="15%">Tahun Ajaran</td><td width="2%">:</td><td width="18%">2026/2027</td>
            </tr>
            <tr>
                <td>Kelas Binaan</td><td>:</td><td>Kelas <?= htmlspecialchars($det_siswa['kelas']) ?></td>
                <td>Semester</td><td>:</td><td>Genap</td>
            </tr>
        </table>
        <table class="table-data">
            <thead>
                <tr>
                    <th>Mata Pelajaran</th>
                    <th class="text-center">Tugas 1 (30%)</th>
                    <th class="text-center">Tugas 2 (30%)</th>
                    <th class="text-center">Tugas 3 (40%)</th>
                    <th class="text-center">Rata-Rata</th>
                    <th class="text-center">Kualifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($det_siswa['mapel_list'] as $m): 
                    $rata = ($m['tugas1'] * 0.3) + ($m['tugas2'] * 0.3) + ($m['tugas3'] * 0.4);
                    $predikat = ($rata >= 85) ? "A" : (($rata >= 75) ? "B" : (($rata >= 60) ? "C" : "D"));
                ?>
                <tr>
                    <td class="font-bold"><?= htmlspecialchars($m['nama_mapel']) ?></td>
                    <td class="text-center"><?= $m['tugas1'] ?></td>
                    <td class="text-center"><?= $m['tugas2'] ?></td>
                    <td class="text-center"><?= $m['tugas3'] ?></td>
                    <td class="text-center font-bold" style="color:#2563eb;"><?= number_format($rata, 1) ?></td>
                    <td class="text-center font-bold"><?= $predikat ?></td>
                </tr>
                <?php endforeach; // Perbaikan syntax dari endmapel menjadi endforeach ?>
            </tbody>
        </table>
        <div class="ttd-row">
            <div class="ttd-item"><p>Mengetahui,</p><p style="margin-top:-10px;">Orang Tua / Wali</p><div class="ttd-gap"></div><p style="border-bottom:1px solid #000; width:160px; margin:0 auto;"></p></div>
            <div class="ttd-item"><p>Serang, <?= date('d M 2026') ?></p><p style="margin-top:-10px;">Wali Kelas</p><div class="ttd-gap"></div><p style="border-bottom:1px solid #000; width:160px; margin:0 auto; font-weight:bold;"><?= $_SESSION['nama_guru'] ?? 'Administrator' ?></p></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>