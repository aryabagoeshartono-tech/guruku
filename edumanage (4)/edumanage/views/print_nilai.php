<?php
// Pastikan user sudah login
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

$filter_kelas = isset($_GET['cari_kelas']) ? mysqli_real_escape_string($conn, trim($_GET['cari_kelas'])) : '';
$cari_nama   = isset($_GET['cari_nama']) ? mysqli_real_escape_string($conn, trim($_GET['cari_nama'])) : '';

$query_string = "SELECT s.id_siswa, s.nama_siswa, k.nama_kelas, 
                        IFNULL(n.tugas1, 0) as tugas1, 
                        IFNULL(n.tugas2, 0) as tugas2, 
                        IFNULL(n.tugas3, 0) as tugas3 
                 FROM siswa s 
                 JOIN kelas k ON s.id_kelas = k.id_kelas 
                 LEFT JOIN nilai n ON s.id_siswa = n.id_siswa 
                 WHERE 1=1";

if (!empty($filter_kelas)) { $query_string .= " AND k.nama_kelas LIKE '%$filter_kelas%'"; }
if (!empty($cari_nama)) { $query_string .= " AND s.nama_siswa LIKE '%$cari_nama%'"; }
$query_string .= " ORDER BY k.nama_kelas ASC, s.nama_siswa ASC";
$query_nilai  = mysqli_query($conn, $query_string);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Raport Nilai - EduManage</title>
    <style>
        /* Sembunyikan elemen dashboard bawaan saat dicetak */
        aside, #sidebar-menu, #sidebar-overlay, header, .no-print { display: none !important; }
        
        body { font-family: 'Segoe UI', sans-serif; color: #1e293b; background: #fff; margin: 0; padding: 20px; }
        .lembar-raport { max-width: 800px; margin: 0 auto 40px auto; padding: 30px; border: 1px solid #e2e8f0; border-radius: 8px; page-break-after: always; }
        .kop-surat { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 22px; color: #1e3a8a; }
        .kop-surat p { margin: 5px 0 0 0; font-size: 11px; color: #64748b; font-weight: bold; text-transform: uppercase; }
        .biodata-table { width: 100%; font-size: 13px; margin-bottom: 20px; font-weight: 600; }
        .nilai-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
        .nilai-table th, .nilai-table td { border: 1px solid #cbd5e1; padding: 10px; }
        .nilai-table th { background-color: #f8fafc; text-align: left; font-size: 11px; color: #475569; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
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
    if (mysqli_num_rows($query_nilai) > 0):
        while($row = mysqli_fetch_assoc($query_nilai)): 
            $rata_rata = ($row['tugas1'] * 0.3) + ($row['tugas2'] * 0.3) + ($row['tugas3'] * 0.4);
            if($rata_rata >= 85) { $predikat = "SANGAT BAIK (A)"; }
            elseif($rata_rata >= 75) { $predikat = "BAIK (B)"; }
            elseif($rata_rata >= 60) { $predikat = "CUKUP (C)"; }
            else { $predikat = "KURANG (D)"; }
    ?>
    <div class="lembar-raport">
        <div class="kop-surat">
            <h2>EDUMANAGE ACADEMIC REPORT</h2>
            <p>Laporan Hasil Evaluasi Capaian Nilai Akademik Siswa</p>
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
                <td>Kelas Binaan</td>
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
                    <th class="text-center" width="8%">No</th>
                    <th width="52%">Komponen Evaluasi Penilaian</th>
                    <th class="text-center" width="15%">Bobot</th>
                    <th class="text-center" width="25%">Nilai Skor</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Nilai Tugas Harian 1</td>
                    <td class="text-center">30%</td>
                    <td class="text-center font-bold"><?= $row['tugas1'] ?></td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>Nilai Tugas Harian 2</td>
                    <td class="text-center">30%</td>
                    <td class="text-center font-bold"><?= $row['tugas2'] ?></td>
                </tr>
                <tr>
                    <td class="text-center">3</td>
                    <td>Ujian Tengah / Akhir Semester (Tugas 3)</td>
                    <td class="text-center">40%</td>
                    <td class="text-center font-bold"><?= $row['tugas3'] ?></td>
                </tr>
                <tr style="background-color: #f8fafc;">
                    <td colspan="3" class="text-right font-bold">Skor Rata-Rata Kumulatif :</td>
                    <td class="text-center font-bold" style="color: #2563eb; font-size: 15px;"><?= number_format($rata_rata, 1) ?></td>
                </tr>
                <tr style="background-color: #f1f5f9;">
                    <td colspan="3" class="text-right font-bold">Kategori Kualifikasi :</td>
                    <td class="text-center font-bold" style="color: #1e3a8a;"><?= $predikat ?></td>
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