<?php
if (!isset($_SESSION['login'])) { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

// Prosedur Aksi (Tambah, Edit, Hapus)
if (isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];
    
    if ($aksi == 'tambah') {
        $nama_mapel = mysqli_real_escape_string($conn, trim($_POST['nama_mapel']));
        $keterangan = mysqli_real_escape_string($conn, trim($_POST['keterangan']));
        $id_guru    = !empty($_POST['id_guru']) ? mysqli_real_escape_string($conn, $_POST['id_guru']) : 'NULL';
        
        if (!empty($nama_mapel)) {
            $query = "INSERT INTO mapel (nama_mapel, keterangan, id_guru) VALUES ('$nama_mapel', '$keterangan', $id_guru)";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Mata pelajaran berhasil ditambahkan!'); window.location.href='index.php?page=mapel';</script>";
            }
        }
    }
    
    if ($aksi == 'edit') {
        $id_mapel   = mysqli_real_escape_string($conn, $_POST['id_mapel']);
        $nama_mapel = mysqli_real_escape_string($conn, trim($_POST['nama_mapel']));
        $keterangan = mysqli_real_escape_string($conn, trim($_POST['keterangan']));
        $id_guru    = !empty($_POST['id_guru']) ? mysqli_real_escape_string($conn, $_POST['id_guru']) : 'NULL';
        
        $query = "UPDATE mapel SET nama_mapel='$nama_mapel', keterangan='$keterangan', id_guru=$id_guru WHERE id_mapel='$id_mapel'";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Mata pelajaran berhasil diperbarui!'); window.location.href='index.php?page=mapel';</script>";
        }
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query = "DELETE FROM mapel WHERE id_mapel='$id_hapus'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Mata pelajaran berhasil dihapus!'); window.location.href='index.php?page=mapel';</script>";
    }
}

// Ambil data untuk form edit jika ada parameter edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $res_edit = mysqli_query($conn, "SELECT * FROM mapel WHERE id_mapel='$id_edit'");
    $edit_data = mysqli_fetch_assoc($res_edit);
}

// Ambil semua data guru untuk pilihan di Dropdown (Sesuaikan nama tabel & kolom gurumu jika berbeda)
$query_all_guru = mysqli_query($conn, "SELECT id_guru, nama_guru FROM guru ORDER BY nama_guru ASC");
$list_guru = [];
while ($g = mysqli_fetch_assoc($query_all_guru)) {
    $list_guru[] = $g;
}

// Query Tampil Data Mapel + JOIN ke tabel Guru agar muncul nama gurunya
$query_mapel = mysqli_query($conn, "SELECT m.*, g.nama_guru FROM mapel m LEFT JOIN guru g ON m.id_guru = g.id_guru ORDER BY m.nama_mapel ASC");
?>

<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800">Kelola Mata Pelajaran</h2>
        <p class="text-xs text-slate-400 font-medium">Manajemen data mata pelajaran kurikulum serta penugasan guru pengampu.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm text-xs font-bold text-slate-700">
            <h3 class="text-sm font-extrabold text-slate-800 mb-4 border-b pb-2 uppercase tracking-wider text-blue-600">
                <?= $edit_data ? '<i class="fas fa-edit mr-1"></i> Edit Mata Pelajaran' : '<i class="fas fa-plus-circle mr-1"></i> Tambah Mata Pelajaran' ?>
            </h3>
            
            <form action="index.php?page=mapel" method="POST" class="space-y-4">
                <input type="hidden" name="aksi" value="<?= $edit_data ? 'edit' : 'tambah' ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_mapel" value="<?= $edit_data['id_mapel'] ?>">
                <?php endif; ?>

                <div>
                    <label class="block text-slate-600 mb-1.5 uppercase">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" required value="<?= $edit_data ? htmlspecialchars($edit_data['nama_mapel']) : '' ?>" placeholder="Contoh: Matematika, IPA" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-medium text-slate-800">
                </div>

                <div>
                    <label class="block text-slate-600 mb-1.5 uppercase">Guru Pengampu</label>
                    <select name="id_guru" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-medium text-slate-800">
                        <option value="">-- Pilih Guru Pengampu (Opsional) --</option>
                        <?php foreach ($list_guru as $guru): ?>
                            <option value="<?= $guru['id_guru'] ?>" <?= ($edit_data && $edit_data['id_guru'] == $guru['id_guru']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($guru['nama_guru']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-600 mb-1.5 uppercase">Keterangan / Deskripsi</label>
                    <textarea name="keterangan" rows="3" placeholder="Deskripsi singkat rumpun mapel..." class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-medium text-slate-800"><?= $edit_data ? htmlspecialchars($edit_data['keterangan']) : '' ?></textarea>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-xl transition shadow-md">
                        <?= $edit_data ? 'Simpan Perubahan' : 'Daftarkan Mapel' ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="index.php?page=mapel" class="w-1/2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold p-3 rounded-xl transition text-center flex items-center justify-center">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50/50 font-bold text-xs text-slate-500 uppercase tracking-wider border-b">
                <i class="fas fa-book mr-1"></i> Daftar Mata Pelajaran & Pengampu
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold bg-slate-50/30">
                            <th class="p-4 text-center w-12">No</th>
                            <th class="p-4">Nama Mata Pelajaran</th>
                            <th class="p-4">Guru Pengampu</th>
                            <th class="p-4">Keterangan</th>
                            <th class="p-4 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($query_mapel) > 0):
                            while ($row = mysqli_fetch_assoc($query_mapel)): 
                        ?>
                        <tr class="hover:bg-slate-50/50">
                            <td class="p-4 text-center text-slate-400"><?= $no++ ?></td>
                            <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_mapel']) ?></td>
                            <td class="p-4">
                                <?php if (!empty($row['nama_guru'])): ?>
                                    <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-600 font-semibold text-[11px]">
                                        <i class="fas fa-user-tie mr-1"></i><?= htmlspecialchars($row['nama_guru']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-400 font-normal italic">Belum ada pengampu</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-slate-500 font-normal"><?= htmlspecialchars($row['keterangan'] ?: '-') ?></td>
                            <td class="p-4 text-center flex justify-center gap-1.5">
                                <a href="index.php?page=mapel&edit=<?= $row['id_mapel'] ?>" class="p-1.5 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="index.php?page=mapel&hapus=<?= $row['id_mapel'] ?>" onclick="return confirm('Hapus mapel ini? Semua data nilai terkait mungkin akan terpengaruh.')" class="p-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">Belum ada data mata pelajaran.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>