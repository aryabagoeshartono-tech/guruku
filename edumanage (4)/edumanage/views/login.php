<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM guru WHERE email = '$email'");
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        // Cek password dummy atau password hash
        if ($password === 'password123' || $password === 'admin123' || password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_guru'] = $user['id_guru'];
            $_SESSION['nama_guru'] = $user['nama_guru'];
            $_SESSION['level'] = $user['level']; // Menyimpan status admin/guru
            
            echo "<script>window.location.href='index.php?page=dashboard';</script>";
            exit;
        } else { $error = 'Password salah!'; }
    } else { $error = 'Email tidak terdaftar!'; }
}
?>
<div class="min-h-[70vh] flex flex-col justify-center items-center w-full">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-100 p-8">
        <div class="text-center mb-6">
            <div class="inline-flex bg-blue-600 text-white p-3 rounded-2xl mb-3 shadow-lg shadow-blue-100">
                <i class="fas fa-graduation-cap text-2xl"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">EduManage Portal</h2>
            <p class="text-xs text-slate-400 mt-1 font-medium">Masuk sebagai Admin atau Guru Pengajar</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-xl mb-4 text-center text-xs font-semibold border border-red-100"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4 text-sm">
            <div>
                <label class="block text-slate-700 font-bold mb-1.5">Alamat Email</label>
                <input type="email" name="email" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition" placeholder="admin@edumanage.com / siti@edumanage.com" required>
            </div>
            <div>
                <label class="block text-slate-700 font-bold mb-1.5">Kata Sandi</label>
                <input type="password" name="password" class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:bg-white focus:border-blue-500 transition" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold p-3 rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition duration-300 mt-2">Masuk ke Sistem</button>
        </form>
    </div>
</div>