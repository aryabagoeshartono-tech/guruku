<?php 
ob_start();
session_start();

require_once 'config/database.php';
require_once 'includes/navigation.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Proteksi Keamanan: Jika user mencoba mengakses halaman admin 'kelola_siswa' tetapi bukan admin, alihkan ke dashboard
if ($page === 'kelola_siswa' && (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin')) {
    echo "<script>alert('Akses Ditolak! Halaman ini hanya untuk Administrator.'); window.location.href='index.php?page=dashboard';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduManage - Dashboard Guru Terintegrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Sembunyikan scrollbar default tapi fungsi scroll tetap aktif */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <?php if ($page === 'login' || $page === 'logout'): ?>
        <main class="w-full min-h-screen flex items-center justify-center p-4">
            <?php include "views/$page.php"; ?>
        </main>
    <?php else: ?>
        <div class="flex min-h-screen relative overflow-x-hidden">
            
            <?php render_sidebar($page); ?>

            <div class="flex-1 flex flex-col min-w-0">
                
                <header class="md:hidden bg-white border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-30">
                    <div class="flex items-center gap-2">
                        <span class="bg-blue-600 text-white p-2 rounded-xl text-xs"><i class="fas fa-graduation-cap"></i></span>
                        <span class="font-extrabold text-slate-900 text-sm tracking-tight">EduManage</span>
                    </div>
                    <button onclick="toggleSidebar()" class="text-slate-600 focus:outline-none text-xl bg-slate-100 p-2 rounded-xl hover:bg-slate-200 transition">
                        <i class="fas fa-bars"></i>
                    </button>
                </header>

                <main class="flex-1 p-4 md:p-8 lg:p-10 max-w-7xl w-full mx-auto">
                    <?php 

                    $level = isset($_SESSION['level']) ? $_SESSION['level'] : '';

                    switch ($page) {
                    case 'dashboard':
                        // Sekarang pengecekan aman dari Warning Undefined Array Key
                        if ($level === 'admin') {
                            include 'views/dashboard_admin.php'; // Jika file dipisah
                        } else {
                            include 'views/dashboard.php';
                        }
                        break;
                        case 'materi':
                            include "views/materi.php";
                            break;
                        case 'mapel':
                            include "views/mapel.php";
                            break;
                        case 'absensi':
                            include "views/absensi.php";
                            break;
                        case 'nilai':
                            include "views/nilai.php";
                            break;
                        case 'laporan':
                            include "views/laporan.php";
                            break;
                        case 'kelola_siswa':
                            include "views/kelola_siswa.php";
                            break;
                        default:
                            if (file_exists("views/$page.php")) {
                                include "views/$page.php";
                            } else {
                                include "views/dashboard.php";
                            }
                            break;
                    }
                    ?>
                </main>
            </div>
        </div>

        <script>
            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar-menu');
                const overlay = document.getElementById('sidebar-overlay');
                if (sidebar && overlay) {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                }
            }
        </script>
    <?php endif; ?>

</body>
</html>
<?php ob_end_flush(); ?>