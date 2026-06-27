<?php
// Proteksi halaman: Pastikan hanya admin yang bisa mengelola kelas & siswa
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

// =========================================================================
// 1. LOGIKA PROSES DATABASE (CRUD KELAS & SISWA)
// =========================================================================

// --- A. PROSES TAMBAH KELAS BARU (Melalui Form Kiri) ---
if (isset($_POST['tambah_kelas'])) {
    $nama_kelas = mysqli_real_escape_string($conn, trim($_POST['nama_kelas']));
    
    if (!empty($nama_kelas)) {
        // Cek dulu apakah nama kelas tersebut sudah pernah terdaftar
        $cek_kelas = mysqli_query($conn, "SELECT * FROM kelas WHERE nama_kelas = '$nama_kelas'");
        if (mysqli_num_rows($cek_kelas) > 0) {
            echo "<script>alert('Gagal! Nama kelas $nama_kelas sudah terdaftar sebelumnya.'); window.location.href='index.php?page=kelola_siswa';</script>";
        } else {
            // Jika belum ada, masukkan ke tabel kelas
            $insert_kelas = mysqli_query($conn, "INSERT INTO kelas (nama_kelas) VALUES ('$nama_kelas')");
            if ($insert_kelas) {
                echo "<script>alert('Berhasil! Kelas $nama_kelas telah ditambahkan.'); window.location.href='index.php?page=kelola_siswa';</script>";
            }
        }
    }
    exit;
}

// --- B. PROSES SIMPAN & EDIT DATA SISWA (MENGGUNAKAN INPUT TEKS KELAS MANUAL) ---
if (isset($_POST['simpan_siswa'])) {
    $nama_siswa = mysqli_real_escape_string($conn, trim($_POST['nama_siswa']));
    $nama_kelas_input = mysqli_real_escape_string($conn, trim($_POST['nama_kelas_input']));
    $id_siswa = isset($_POST['id_siswa']) ? intval($_POST['id_siswa']) : 0;
    
    if (!empty($nama_siswa) && !empty($nama_kelas_input)) {
        
        // 1. Cek secara otomatis apakah nama kelas yang diketik sudah ada di database
        $cek_kelas = mysqli_query($conn, "SELECT id_kelas FROM kelas WHERE nama_kelas = '$nama_kelas_input'");
        
        if (mysqli_num_rows($cek_kelas) > 0) {
            // Jika kelas sudah ada, ambil id_kelas-nya
            $data_kelas = mysqli_fetch_assoc($cek_kelas);
            $id_kelas = $data_kelas['id_kelas'];
        } else {
            // Jika kelas BELUM ADA (misal ngetik kelas baru), sistem otomatis membuatkannya
            mysqli_query($conn, "INSERT INTO kelas (nama_kelas) VALUES ('$nama_kelas_input')");
            $id_kelas = mysqli_insert_id($conn); // Ambil ID kelas yang baru dibuat
        }

        // 2. Jalankan aksi simpan atau update data siswa
        if ($id_siswa > 0) {
            // Mode Edit: Update data siswa yang sudah ada
            $query_siswa_action = mysqli_query($conn, "UPDATE siswa SET nama_siswa = '$nama_siswa', id_kelas = '$id_kelas' WHERE id_siswa = '$id_siswa'");
            $pesan = "Data siswa berhasil diperbarui!";
        } else {
            // Mode Baru: Masukkan siswa baru ke database
            $query_siswa_action = mysqli_query($conn, "INSERT INTO siswa (nama_siswa, id_kelas) VALUES ('$nama_siswa', '$id_kelas')");
            $pesan = "Siswa baru berhasil didaftarkan ke kelas $nama_kelas_input!";
        }
        
        if ($query_siswa_action) {
            echo "<script>alert('$pesan'); window.location.href='index.php?page=kelola_siswa';</script>";
        }
    }
    exit;
}

// --- C. PROSES HAPUS KELAS ---
if (isset($_GET['hapus_kelas'])) {
    $id_kelas_hapus = intval($_GET['hapus_kelas']);
    
    // Bersihkan data relasi siswa & nilai di dalam kelas ini agar tidak error constraint database
    mysqli_query($conn, "DELETE FROM nilai WHERE id_siswa IN (SELECT id_siswa FROM siswa WHERE id_kelas = '$id_kelas_hapus')");
    mysqli_query($conn, "DELETE FROM absensi WHERE id_kelas = '$id_kelas_hapus'");
    mysqli_query($conn, "DELETE FROM siswa WHERE id_kelas = '$id_kelas_hapus'");
    
    // Hapus kelas utama
    $delete_kelas = mysqli_query($conn, "DELETE FROM kelas WHERE id_kelas = '$id_kelas_hapus'");
    if ($delete_kelas) {
        echo "<script>alert('Kelas beserta seluruh data siswa di dalamnya berhasil dihapus!'); window.location.href='index.php?page=kelola_siswa';</script>";
    }
    exit;
}

// --- D. PROSES HAPUS SISWA ---
if (isset($_GET['hapus_siswa'])) {
    $id_siswa_hapus = intval($_GET['hapus_siswa']);
    
    mysqli_query($conn, "DELETE FROM nilai WHERE id_siswa = '$id_siswa_hapus'");
    mysqli_query($conn, "DELETE FROM absensi WHERE id_siswa = '$id_siswa_hapus'");
    
    $delete_siswa = mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa = '$id_siswa_hapus'");
    if ($delete_siswa) {
        echo "<script>alert('Data siswa berhasil dihapus dari sistem.'); window.location.href='index.php?page=kelola_siswa';</script>";
    }
    exit;
}

// =========================================================================
// 2. AMBIL DATA DARI DATABASE UNTUK TAMPILAN (READ)
// =========================================================================

// Mengambil data satu siswa jika admin mengklik tombol edit (termasuk join nama kelasnya)
$siswa_edit = null;
if (isset($_GET['edit_siswa'])) {
    $id_siswa_edit = intval($_GET['edit_siswa']);
    $query_edit = mysqli_query($conn, "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas = k.id_kelas WHERE s.id_siswa = '$id_siswa_edit'");
    $siswa_edit = mysqli_fetch_assoc($query_edit);
}

// Mengambil semua kelas & siswa untuk dimasukkan ke tabel pemantau bawah
$query_kelas_all = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$query_siswa_all = mysqli_query($conn, "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas = k.id_kelas ORDER BY s.id_siswa DESC");
?>

<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800">Manajemen Data Kelas & Siswa</h2>
        <p class="text-xs text-slate-400">Panel Khusus Administrator untuk menambah struktur ruang kelas serta registrasi siswa terintegrasi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b pb-2">
                <i class="fas fa-school text-blue-500 mr-1.5"></i> Tambah Ruang Kelas Baru
            </h3>
            <form action="" method="POST" class="space-y-3 text-xs">
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Nama / Kode Ruang Kelas</label>
                    <input type="text" name="nama_kelas" placeholder="Ketik kelas di sini (Contoh: 7A atau 7B)" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-medium text-slate-800" required>
                </div>
                <button type="submit" name="tambah_kelas" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-xl transition shadow-md text-xs">
                    <i class="fas fa-plus-circle mr-1"></i> Simpan Kelas Baru
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b pb-2">
                <i class="fas fa-user-plus text-indigo-500 mr-1.5"></i> 
                <?= $siswa_edit ? 'Modifikasi Data Siswa' : 'Registrasi Masuk Siswa Baru' ?>
            </h3>
            <form action="" method="POST" class="space-y-3 text-xs">
                <?php if ($siswa_edit): ?>
                    <input type="hidden" name="id_siswa" value="<?= $siswa_edit['id_siswa'] ?>">
                <?php endif; ?>

                <div>
                    <label class="block text-slate-600 font-bold mb-1">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" value="<?= $siswa_edit['nama_siswa'] ?? '' ?>" placeholder="Masukkan nama lengkap siswa baru..." class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-indigo-500 transition font-medium text-slate-800" required>
                </div>
                
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Ketik Nama Kelas Penempatan</label>
                    <input type="text" name="nama_kelas_input" value="<?= $siswa_edit['nama_kelas'] ?? '' ?>" placeholder="Contoh: 7A, 7B, atau 8A" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-indigo-500 transition font-bold text-slate-800" required>
                </div>
                
                <div class="flex gap-2 pt-1">
                    <button type="submit" name="simpan_siswa" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold p-3 rounded-xl transition shadow-md text-xs">
                        <i class="fas fa-save mr-1"></i> <?= $siswa_edit ? 'Simpan Perubahan' : 'Daftarkan Siswa' ?>
                    </button>
                    <?php if ($siswa_edit): ?>
                        <a href="index.php?page=kelola_siswa" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold p-3 rounded-xl transition text-center flex items-center justify-center">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50/50 font-bold text-xs text-slate-500 uppercase tracking-wider border-b"><i class="fas fa-th-list mr-1"></i> Daftar Kelas Aktif</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold bg-slate-50/30">
                            <th class="p-3 text-center w-12">ID</th>
                            <th class="p-3">Nama Kelas</th>
                            <th class="p-3 text-center w-20">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        <?php 
                        mysqli_data_seek($query_kelas_all, 0);
                        if(mysqli_num_rows($query_kelas_all) > 0):
                            while($k = mysqli_fetch_assoc($query_kelas_all)): 
                        ?>
                        <tr class="hover:bg-slate-50/50">
                            <td class="p-3 text-center text-slate-400"><?= $k['id_kelas'] ?></td>
                            <td class="p-3 font-bold text-slate-800">Kelas <?= htmlspecialchars($k['nama_kelas']) ?></td>
                            <td class="p-3 text-center">
                                <a href="index.php?page=kelola_siswa&hapus_kelas=<?= $k['id_kelas'] ?>" onclick="return confirm('PERINGATAN: Menghapus kelas akan menghapus semua siswa & nilai di dalamnya secara permanen! Tetap hapus?');" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded-lg transition inline-block">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr><td colspan="3" class="p-4 text-center text-slate-400">Belum ada data kelas terbuka.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50/50 font-bold text-xs text-slate-500 uppercase tracking-wider border-b"><i class="fas fa-users mr-1"></i> Data Siswa Terdaftar</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold bg-slate-50/30">
                            <th class="p-3 text-center w-12">No</th>
                            <th class="p-3">Nama Lengkap Siswa</th>
                            <th class="p-3 text-center">Penempatan Kelas</th>
                            <th class="p-3 text-center w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        <?php 
                        $no = 1;
                        if(mysqli_num_rows($query_siswa_all) > 0):
                            while($s = mysqli_fetch_assoc($query_siswa_all)): 
                        ?>
                        <tr class="hover:bg-slate-50/50">
                            <td class="p-3 text-center text-slate-400"><?= $no++ ?></td>
                            <td class="p-3 font-bold text-slate-800"><?= htmlspecialchars($s['nama_siswa']) ?></td>
                            <td class="p-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                    Kelas <?= htmlspecialchars($s['nama_kelas']) ?>
                                </span>
                            </td>
                            <td class="p-3 text-center space-x-1">
                                <a href="index.php?page=kelola_siswa&edit_siswa=<?= $s['id_siswa'] ?>" class="text-amber-500 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 p-1.5 rounded-lg transition inline-block" title="Ubah Data">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="index.php?page=kelola_siswa&hapus_siswa=<?= $s['id_siswa'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini dari sistem?');" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded-lg transition inline-block" title="Hapus Siswa">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr><td colspan="4" class="p-4 text-center text-slate-400">Belum ada siswa yang diinputkan ke sistem.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>