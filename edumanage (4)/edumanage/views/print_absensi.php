<?php
// Pastikan user sudah login
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

$filter_kelas = isset($_GET['cari_kelas']) ? mysqli_real_escape_string($conn, trim($_GET['cari_kelas'])) : '';
$cari_nama   = isset($_GET['cari_nama']) ? mysqli_real_escape_string($conn, trim($_GET['cari_nama'])) : '';

$query_string = "SELECT s.id_siswa, s.nama_siswa, k.nama_kelas, 
                        SUM(CASE WHEN a.status = 'hadir' THEN 1 ELSE 0 END) as hadir,
                        SUM(CASE WHEN a.status = 'sakit' THEN 1 ELSE 0 END) as sakit,
                        SUM(CASE WHEN a.status = 'izin' THEN 1 ELSE 0 END) as izin,
                        SUM(CASE WHEN a.status = 'alfa' THEN 1 ELSE 0 END) as alfa
                 FROM siswa s 
                 JOIN kelas k ON s.id_kelas = k.id_kelas 
                 LEFT JOIN absensi a ON s.id_siswa = a.id_siswa 
                 WHERE 1=1";

if (!empty($filter_kelas)) { $query_string .= " AND k.nama_kelas LIKE '%$filter_kelas%'"; }
if (!empty($cari_nama)) { $query_string .= " AND s.nama_siswa LIKE '%$cari_nama%'"; }
$query_string .= " GROUP BY s.id_siswa ORDER BY k.nama_kelas ASC, s.nama_siswa ASC";
$query_absensi = mysqli_query($conn, $query_string);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Presensi - EduManage</title>
    <style>
        aside, #sidebar-menu, #sidebar-overlay, header, .no-print { display: none !important; }
        
        body { font-family: 'Segoe UI', sans-serif; color: #1e293b; background: #fff; margin: 0; padding: 20px; }
        .lembar-raport { max-width: 800px; margin: 0 auto 40px auto; padding: 30px; border: 1px solid #e2e8f0; border-radius: 8px; page-break-after: always; }
        .kop-surat { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 22px; color: #0284c7; }
        .kop-surat p { margin: 5px 0 0 0; font-size: 11px; color: #64748b; font-weight: bold; text-transform: uppercase; }
        .biodata-table { width: 100%; font-size: 13px; margin-bottom: 20px; font-weight: 600; }
        .nilai-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        .nilai-table th, .nilai-table td { border: 1px solid #cbd5e1; padding: 12px; text-align: center; }
        .nilai-table th { background-color: #f8fafc; font-size: 11px; color: #475569; text-transform: uppercase; }
        .text-left { text-align: left; }
        .font-bold { font-weight: 700; }
        .ttd-area { margin-top: 40px; display: flex; justify-content: space-between; font-size: 13px; }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-space { height: 60px; }

        @media print {
            body { padding: 0; }
            .lembar-raport { border: none; padding: 0; margin-bottom: 0; }
        }
    </style>
</head>
<body onload="window.print();">

    <?php 
    if (mysqli_num_rows($query_absensi) > 0):
        while($row = mysqli_fetch_assoc($query_absensi)): 
            $total_sesi = $row['hadir'] + $row['sakit'] + $row['izin'] + $row['alfa'];
            $persentase = ($total_sesi > 0) ? ($row['hadir'] / $total_sesi) * 100 : 0;
    ?>
    <div class="lembar-raport">
        <div class="kop-surat">
            <h2>EDUMANAGE ATTENDANCE REPORT</h2>
            <p>Rekapitulasi Dan Rincian Presensi Kehadiran Siswa</p>
        </div>

        <table class="biodata-table">
            <tr>
                <td width="20%">Nama Siswa</td>
                <td width="2%">:</td>
                <td width="43%" style="font-size: 14px; color: #0f172a;"><?= htmlspecialchars($row['nama_siswa']) ?></td>
                <td width="15%">Tahun Ajaran</td>
                <td width="2%">:</td>
                <td width="18%">2026/2027</td>
            </tr>
            <tr>
                <td>Kelas Presensi</td>
                <td>:</td>
                <td>Kelas <?= htmlspecialchars($row['nama_kelas']) ?></td>
                <td>Semester</td>
                <td>:</td>
                <td>Genap</td>
            </tr>
        </table>

        <table class="nilai-table">
            <thead>
                <tr>
                    <th>Hadir (H)</th>
                    <th>Sakit (S)</th>
                    <th>Izin (I)</th>
                    <th>Tanpa Keterangan (A)</th>
                    <th>Total Sesi Kelas</th>
                    <th>Persentase Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="font-bold" style="color: #10b981; font-size: 16px;"><?= $row['hadir'] ?></td>
                    <td class="font-bold" style="color: #f59e0b; font-size: 16px;"><?= $row['sakit'] ?></td>
                    <td class="font-bold" style="color: #2563eb; font-size: 16px;"><?= $row['izin'] ?></td>
                    <td class="font-bold" style="color: #ef4444; font-size: 16px;"><?= $row['alfa'] ?></td>
                    <td class="font-bold" style="font-size: 16px;"><?= $total_sesi ?></td>
                    <td class="font-bold" style="color: #0384c7; font-size: 16px;"><?= number_format($persentase, 1) ?>%</td>
                </tr>
            </tbody>
        </table>

        <div class="ttd-area">
            <div class="ttd-box">
                <p>Mengetahui,</p>
                <p style="margin-top:-10px;">Orang Tua / Wali</p>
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
        endwhile;
    else:
        echo "<p class='text-center'>Data tidak ditemukan.</p>";
    endif; 
    ?>
</body>
</html>