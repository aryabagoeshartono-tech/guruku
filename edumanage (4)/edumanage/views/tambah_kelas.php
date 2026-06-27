<?php
// Proteksi halaman: Hanya admin yang bisa menambah kelas
if (!isset($_SESSION['login']) || $_SESSION['level'] !== 'admin') { 
    echo "<script>window.location.href='index.php?page=login';</script>"; 
    exit; 
}

// Logika pemrosesan database saat tombol Simpan ditekan
if (isset($_POST['simpan_kelas_baru'])) {
    // Mengamankan input dari karakter aneh / SQL Injection
    $nama_kelas = mysqli_real_escape_string($conn, trim($_POST['nama_kelas']));
    
    if (!empty($nama_kelas)) {
        // Cek apakah nama kelas (misal: 7A) sudah pernah dibuat sebelumnya
        $cek_duplikasi = mysqli_query($conn, "SELECT * FROM kelas WHERE nama_kelas = '$nama_kelas'");
        
        if (mysqli_num_rows($cek_duplikasi) > 0) {
            echo "<script>alert('Gagal! Kelas $nama_kelas sudah terdaftar di database.'); window.location.href='index.php?page=tambah_kelas';</script>";
        } else {
            // Jalankan query INSERT untuk menambah kelas baru
            $query_tambah = mysqli_query($conn, "INSERT INTO kelas (nama_kelas) VALUES ('$nama_kelas')");
            
            if ($query_tambah) {
                echo "<script>alert('Berhasil! Kelas $nama_kelas sukses ditambahkan.'); window.location.href='index.php?page=kelola_siswa';</script>";
            } else {
                echo "<script>alert('Terjadi kesalahan database saat menyimpan data.');</script>";
            }
        }
    } else {
        echo "<script>alert('Nama kelas tidak boleh kosong!');</script>";
    }
    exit;
}
?>

<div class="max-w-md mx-auto mt-10">
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
        <div class="border-b pb-3">
            <h3 class="text-base font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-school text-blue-500"></i> Buat Struktur Kelas Baru
            </h3>
            <p class="text-xs text-slate-400 mt-0.5">Masukkan kode atau tingkatan kelas baru ke dalam sistem.</p>
        </div>
        
        <form action="" method="POST" class="space-y-4 text-xs">
            <div>
                <label class="block text-slate-600 font-bold mb-1.5 uppercase tracking-wide">Nama / Nomor Kelas</label>
                <input type="text" name="nama_kelas" placeholder="Contoh: 7A, 7B, X-RPL, atau XI-TKJ" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition font-semibold text-slate-800" required autofocus>
            </div>
            
            <div class="flex gap-2 pt-1">
                <button type="submit" name="simpan_kelas_baru" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold p-3 rounded-xl transition shadow-md text-xs flex items-center justify-center gap-1.5">
                    <i class="fas fa-save"></i> Simpan Kelas
                </button>
                <a href="index.php?page=kelola_siswa" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold p-3 rounded-xl transition text-center min-w-[80px] flex items-center justify-center">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>