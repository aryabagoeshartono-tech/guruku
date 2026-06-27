<?php
function render_sidebar($active_page) {
    $level = isset($_SESSION['level']) ? $_SESSION['level'] : 'guru';
    
    // Menu dasar untuk Guru
    $menu_guru = [
        'dashboard' => ['icon' => 'fas fa-th-large', 'label' => 'Dashboard Utama'],
        'materi'    => ['icon' => 'fas fa-book', 'label' => 'Materi Belajar'],
        'absensi'   => ['icon' => 'fas fa-user-check', 'label' => 'Absensi Siswa'],
        'nilai'     => ['icon' => 'fas fa-award', 'label' => 'Lihat & Input Nilai'],
        'laporan'   => ['icon' => 'fas fa-chart-bar', 'label' => 'Cetak Laporan']
    ];

    // Menu tambahan jika login sebagai Admin
    $menu_admin = [
        'dashboard'   => ['icon' => 'fas fa-th-large', 'label' => 'Dashboard Admin'],
        'kelola_guru' => ['icon' => 'fas fa-user-tie', 'label' => 'Kelola Data Guru'],
        'mapel' => ['icon' => 'fas fa-user-tie', 'label' => 'Kelola Data Mata Pelajaran'],
        'kelola_siswa'=> ['icon' => 'fas fa-user-graduate', 'label' => 'Kelola Data Siswa'],
        'nilai'       => ['icon' => 'fas fa-award', 'label' => 'Pantau Nilai Semua'],
    ];

    $menus = ($level === 'admin') ? $menu_admin : $menu_guru;
    ?>
    
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-40 hidden md:hidden backdrop-blur-sm"></div>

    <aside id="sidebar-menu" class="fixed md:sticky top-0 left-0 h-screen w-72 bg-slate-900 text-slate-400 flex flex-col border-r border-slate-800 z-50 transition-transform duration-300 transform -translate-x-full md:translate-x-0">
        
        <div class="p-6 border-b border-slate-800 flex items-center justify-between b-b">
            <div class="flex items-center gap-3">
                <span class="bg-blue-600 text-white p-2.5 rounded-2xl shadow-lg"><i class="fas fa-graduation-cap text-lg"></i></span>
                <div class="flex flex-col">
                    <span class="font-black text-white text-lg tracking-wider">EduManage</span>
                    <span class="text-[10px] text-blue-400 font-bold uppercase tracking-widest"><?= strtoupper($level) ?> PANEL</span>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="md:hidden text-slate-500 hover:text-white bg-slate-800 p-1.5 rounded-xl"><i class="fas fa-times text-sm"></i></button>
        </div>

        <div class="p-4 flex-1 overflow-y-auto min-h-0">
            <nav class="space-y-1.5">
                <?php foreach ($menus as $key => $data): 
                    $is_active = ($active_page == $key);
                    $class = $is_active ? 'bg-blue-600 text-white font-semibold rounded-xl shadow-md shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-slate-200 rounded-xl transition-all';
                ?>
                    <a href="index.php?page=<?= $key ?>" class="flex items-center gap-3.5 px-4 py-3 text-sm <?= $class ?>">
                        <i class="<?= $data['icon'] ?> text-base w-5 text-center"></i>
                        <span><?= $data['label'] ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800 bg-slate-950/30 mt-auto">
            <div class="flex items-center gap-3 p-2.5 mb-3 bg-slate-800/40 rounded-xl border border-slate-800/50">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-md">
                    <?= strtoupper(substr($_SESSION['nama_guru'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-bold text-slate-200 truncate"><?= $_SESSION['nama_guru'] ?? 'Administrator Admin' ?></span>
                    <span class="text-[10px] text-slate-500 capitalize font-medium"><?= $level ?></span>
                </div>
            </div>
            <a href="index.php?page=logout" class="flex items-center justify-center gap-2 w-full bg-red-500/10 border border-red-500/20 hover:bg-red-500 text-red-400 hover:text-white font-bold py-2.5 rounded-xl text-xs transition-all shadow-sm">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </aside>
    <?php
}
?>