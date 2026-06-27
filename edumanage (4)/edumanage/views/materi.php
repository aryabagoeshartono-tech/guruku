<?php
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

$user_level = $_SESSION['level'] ?? 'guru';

// ================= LOGIKA HAPUS MATERI =================
if (isset($_GET['hapus_materi'])) {
    $id_materi_hapus = intval($_GET['hapus_materi']);
    
    // Ambil data file terlebih dahulu untuk dihapus dari folder jika ada
    $cari_file = mysqli_query($conn, "SELECT file_path FROM materi WHERE id_materi = '$id_materi_hapus'");
    $data_file = mysqli_fetch_assoc($cari_file);
    if (!empty($data_file['file_path']) && file_exists($data_file['file_path'])) {
        unlink($data_file['file_path']); // Hapus file fisik dari server
    }

    mysqli_query($conn, "DELETE FROM materi WHERE id_materi = '$id_materi_hapus'");
    echo "<script>alert('Materi berhasil dihapus!'); window.location.href='index.php?page=materi';</script>";
}

// ================= LOGIKA TAMBAH / UPDATE MATERI =================
if (isset($_POST['simpan_materi'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    $id_kelas = intval($_POST['id_kelas']);
    $id_mapel = intval($_POST['id_mapel']); // Ambil input mapel baru
    $tanggal = date('Y-m-d');
    $id_materi = isset($_POST['id_materi']) ? intval($_POST['id_materi']) : 0;

    $file_path = $_POST['file_path_lama'] ?? '';
    $ukuran = $_POST['ukuran_lama'] ?? '';

    // Proses upload file jika ada file baru yang diunggah
    if (isset($_FILES['file_materi']) && $_FILES['file_materi']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $filename = time() . '_' . basename($_FILES["file_materi"]["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["file_materi"]["tmp_name"], $target_file)) {
            // Hapus file lama jika sedang melakukan update
            if (!empty($_POST['file_path_lama']) && file_exists($_POST['file_path_lama'])) {
                unlink($_POST['file_path_lama']);
            }
            $file_path = $target_file;
            
            // Hitung ukuran file dalam MB
            $bytes = $_FILES["file_materi"]["size"];
            $ukuran = number_format($bytes / 1048576, 1) . ' MB';
        }
    }

    if ($id_materi > 0) {
        // Logika UPDATE (Menambahkan id_mapel)
        mysqli_query($conn, "UPDATE materi SET judul='$judul', tipe='$tipe', ukuran='$ukuran', id_kelas='$id_kelas', id_mapel='$id_mapel', file_path='$file_path' WHERE id_materi='$id_materi'");
        echo "<script>alert('Materi berhasil diperbarui!'); window.location.href='index.php?page=materi';</script>";
    } else {
        // Logika INSERT (Menambahkan id_mapel)
        mysqli_query($conn, "INSERT INTO materi (judul, tipe, ukuran, id_kelas, id_mapel, tanggal, file_path) VALUES ('$judul', '$tipe', '$ukuran', '$id_kelas', '$id_mapel', '$tanggal', '$file_path')");
        echo "<script>alert('Materi baru berhasil ditambahkan!'); window.location.href='index.php?page=materi';</script>";
    }
}

// Ambil data untuk Form Edit jika tombol edit diklik
$materi_edit = null;
if (isset($_GET['edit_materi'])) {
    $id_materi_edit = intval($_GET['edit_materi']);
    $query_edit = mysqli_query($conn, "SELECT * FROM materi WHERE id_materi = '$id_materi_edit'");
    $materi_edit = mysqli_fetch_assoc($query_edit);
}

// Ambil daftar kelas untuk dropdown form
$query_kelas = mysqli_query($conn, "SELECT * FROM kelas");

// Ambil daftar mata pelajaran untuk dropdown form
$query_mapel = mysqli_query($conn, "SELECT * FROM mapel ORDER BY nama_mapel ASC");

// Ambil semua data materi + JOIN kelas & JOIN mapel untuk menampilkan detail info materi
$query_materi = mysqli_query($conn, "SELECT m.*, k.nama_kelas, IFNULL(mp.nama_mapel, 'Umum') as nama_mapel 
                                     FROM materi m 
                                     JOIN kelas k ON m.id_kelas = k.id_kelas 
                                     LEFT JOIN mapel mp ON m.id_mapel = mp.id_mapel 
                                     ORDER BY m.id_materi DESC");
?>

<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800">Manajemen Materi Belajar</h2>
        <p class="text-xs text-slate-400 font-medium">Kelola dokumen, modul bacaan, materi PDF, dan video pembelajaran siswa berdasarkan mata pelajaran.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b pb-2 text-blue-600">
                <?= $materi_edit ? 'Edit Materi Pembelajaran' : 'Unggah Materi Baru' ?>
            </h3>
            
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                <?php if ($materi_edit): ?>
                    <input type="hidden" name="id_materi" value="<?= $materi_edit['id_materi'] ?>">
                    <input type="hidden" name="file_path_lama" value="<?= $materi_edit['file_path'] ?>">
                    <input type="hidden" name="ukuran_lama" value="<?= $materi_edit['ukuran'] ?>">
                <?php endif; ?>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Mata Pelajaran / Mata Kuliah</label>
                    <select name="id_mapel" required class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none font-semibold text-slate-700 focus:bg-white transition">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php 
                        mysqli_data_seek($query_mapel, 0);
                        while($mp = mysqli_fetch_assoc($query_mapel)): 
                        ?>
                            <option value="<?= $mp['id_mapel'] ?>" <?= isset($materi_edit) && $materi_edit['id_mapel'] == $mp['id_mapel'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($mp['nama_mapel']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Judul Materi / Pembahasan</label>
                    <input type="text" name="judul" value="<?= $materi_edit['judul'] ?? '' ?>" placeholder="Contoh: Persamaan Linear Satu Variabel" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white transition" required>
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Tipe Media</label>
                    <select name="tipe" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none font-semibold text-slate-700 focus:bg-white transition">
                        <option value="PDF" <?= isset($materi_edit) && $materi_edit['tipe'] == 'PDF' ? 'selected' : '' ?>>Dokumen PDF</option>
                        <option value="Video" <?= isset($materi_edit) && $materi_edit['tipe'] == 'Video' ? 'selected' : '' ?>>Video MP4 / Pembelajaran</option>
                        <option value="Link" <?= isset($materi_edit) && $materi_edit['tipe'] == 'Link' ? 'selected' : '' ?>>Tautan Luar / Website</option>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Ditujukan untuk Kelas</label>
                    <select name="id_kelas" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none font-semibold text-slate-700 focus:bg-white transition">
                        <?php 
                        mysqli_data_seek($query_kelas, 0);
                        while($k = mysqli_fetch_assoc($query_kelas)): 
                        ?>
                            <option value="<?= $k['id_kelas'] ?>" <?= isset($materi_edit) && $materi_edit['id_kelas'] == $k['id_kelas'] ? 'selected' : '' ?>>Kelas <?= htmlspecialchars($k['nama_kelas']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Pilih File Materi</label>
                    <input type="file" name="file_materi" class="w-full p-2 border border-slate-200 rounded-xl bg-slate-50 outline-none text-slate-500">
                    <?php if ($materi_edit && !empty($materi_edit['file_path'])): ?>
                        <p class="text-[10px] text-blue-500 mt-1 font-medium"><i class="fas fa-paperclip"></i> File saat ini: <?= basename($materi_edit['file_path']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" name="simpan_materi" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-xl transition shadow-md text-xs">
                        <?= $materi_edit ? 'Perbarui Materi' : 'Simpan & Publikasikan' ?>
                    </button>
                    <?php if ($materi_edit): ?>
                        <a href="index.php?page=materi" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold p-3 rounded-xl transition text-xs text-center flex items-center justify-center">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            <div class="bg-slate-50 p-3 rounded-xl font-bold text-xs text-slate-500 uppercase tracking-wider border border-slate-200/60">Semua Materi Terbuka</div>
            
            <?php if (mysqli_num_rows($query_materi) > 0): while($m = mysqli_fetch_assoc($query_materi)): 
                // Set icon berdasarkan tipe file
                $icon = 'fa-file-pdf text-red-500';
                if ($m['tipe'] == 'Video') $icon = 'fa-video text-indigo-500';
                if ($m['tipe'] == 'Link') $icon = 'fa-link text-emerald-500';
            ?>
                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-4 hover:border-blue-200 transition duration-200">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-xl shrink-0">
                            <i class="fas <?= $icon ?>"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <h4 class="text-sm font-bold text-slate-800 truncate"><?= htmlspecialchars($m['judul']) ?></h4>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400 font-medium mt-0.5">
                                <span class="bg-blue-50 text-blue-600 px-2 py-0.5 rounded-md font-bold text-[10px]"><?= htmlspecialchars($m['nama_mapel']) ?></span>
                                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-bold text-[10px]">Kelas <?= htmlspecialchars($m['nama_kelas']) ?></span>
                                <?php if(!empty($m['ukuran'])): ?>
                                    <span>• <?= $m['ukuran'] ?></span>
                                <?php endif; ?>
                                <span>• <?= date('d M Y', strtotime($m['tanggal'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <?php if(!empty($m['file_path'])): ?>
                            <a href="<?= $m['file_path'] ?>" download class="text-blue-600 hover:text-white bg-blue-50 hover:bg-blue-600 p-2 rounded-xl transition text-xs" title="Unduh File">
                                <i class="fas fa-download"></i>
                            </a>
                        <?php endif; ?>

                        <a href="index.php?page=materi&edit_materi=<?= $m['id_materi'] ?>" class="text-amber-600 hover:text-white bg-amber-50 hover:bg-amber-600 p-2 rounded-xl transition text-xs" title="Edit Materi">
                            <i class="fas fa-edit"></i>
                        </a>

                        <a href="index.php?page=materi&hapus_materi=<?= $m['id_materi'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini secara permanen?');" class="text-red-600 hover:text-white bg-red-50 hover:bg-red-600 p-2 rounded-xl transition text-xs" title="Hapus">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <div class="bg-white p-8 rounded-2xl border border-slate-100 text-center text-slate-400 font-medium text-sm shadow-sm">
                    Belum ada materi pembelajaran yang diunggah untuk kelas atau mata pelajaran manapun.
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>