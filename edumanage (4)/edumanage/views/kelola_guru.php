<?php
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

// ================= LOGIKA HAPUS GURU =================
if (isset($_GET['hapus_guru'])) {
    $id_guru_hapus = intval($_GET['hapus_guru']);
    
    // Cegah admin menghapus dirinya sendiri yang sedang login
    if ($id_guru_hapus == $_SESSION['id_guru']) {
        echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif!'); window.location.href='index.php?page=kelola_guru';</script>";
    } else {
        mysqli_query($conn, "DELETE FROM guru WHERE id_guru = '$id_guru_hapus'");
        echo "<script>alert('Data pengajar berhasil dihapus!'); window.location.href='index.php?page=kelola_guru';</script>";
    }
}

// Proses Tambah Guru Baru
if (isset($_POST['tambah_guru'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass_input = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = mysqli_real_escape_string($conn, $_POST['level']);

    mysqli_query($conn, "INSERT INTO guru (nama_guru, email, password, level) VALUES ('$nama', '$email', '$pass_input', '$level')");
    echo "<script>alert('Data staf guru baru berhasil didaftarkan!'); window.location.href='index.php?page=kelola_guru';</script>";
}

// Ambil semua daftar guru
$query_guru = mysqli_query($conn, "SELECT * FROM guru ORDER BY id_guru DESC");
?>
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800">Manajemen Pengajar & Staf</h2>
        <p class="text-xs text-slate-400">Hak Akses Admin: Tambah, modifikasi, dan hapus akun pengajar</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b pb-2">Registrasi Guru Baru</h3>
            <form action="" method="POST" class="space-y-3 text-xs">
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" name="nama_guru" placeholder="Contoh: Ahmad Subarjo, S.Kom" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white transition" required>
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Alamat Email Resmi</label>
                    <input type="email" name="email" placeholder="ahmad@edumanage.com" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white transition" required>
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Kata Sandi Akun</label>
                    <input type="password" name="password" placeholder="Buat password default" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white transition" required>
                </div>
                <div>
                    <label class="block text-slate-600 font-bold mb-1">Hak Akses Tingkat Sesi</label>
                    <select name="level" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none font-semibold text-slate-700">
                        <option value="guru">Guru Pengajar</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <button type="submit" name="tambah_guru" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-xl transition shadow-md shadow-blue-100 text-xs mt-2">Daftarkan Akun Pengajar</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50/50 font-bold text-xs text-slate-500 uppercase tracking-wider border-b">Daftar Akun yang Aktif</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold bg-slate-50/30">
                            <th class="p-3 w-12 text-center">ID</th>
                            <th class="p-3">Nama Pengajar</th>
                            <th class="p-3">Email Akun</th>
                            <th class="p-3 text-center">Hak Akses</th>
                            <th class="p-3 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        <?php while($g = mysqli_fetch_assoc($query_guru)): ?>
                        <tr class="hover:bg-slate-50/50">
                            <td class="p-3 text-center text-slate-400"><?= $g['id_guru'] ?></td>
                            <td class="p-3 font-bold text-slate-800"><?= $g['nama_guru'] ?></td>
                            <td class="p-3 font-mono text-slate-500"><?= $g['email'] ?></td>
                            <td class="p-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?= $g['level'] === 'admin' ? 'bg-amber-50 text-amber-600 border border-amber-200':'bg-blue-50 text-blue-600 border border-blue-200' ?>">
                                    <?= strtoupper($g['level']) ?>
                                </span>
                            </td>
                            <td class="p-3 text-center">
                                <a href="index.php?page=kelola_guru&hapus_guru=<?= $g['id_guru'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pengajar ini? Semua riwayat mengajar terkait mungkin akan terpengaruh.');" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-xl transition inline-block">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>