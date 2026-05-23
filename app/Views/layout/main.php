<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMO - Sistem Informasi Manajemen Organisasi</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fa-solid fa-cube"></i> SIMO</h2>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (url_is('dashboard*') || url_is('/')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-house"></i> Beranda
                </a>
            </li>
            
            <li class="nav-item" style="margin-top: 15px; margin-bottom: 5px; margin-left: 20px; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Data Master</li>
            <li class="nav-item">
                <a href="<?= base_url('master/anggota') ?>" class="nav-link <?= url_is('master/anggota*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i> Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('master/departemen') ?>" class="nav-link <?= url_is('master/departemen*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-sitemap"></i> Departemen
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('master/jabatan') ?>" class="nav-link <?= url_is('master/jabatan*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-id-badge"></i> Jabatan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('master/periode') ?>" class="nav-link <?= url_is('master/periode*') ? 'active' : '' ?>">
                    <i class="fa-regular fa-calendar-check"></i> Periode
                </a>
            </li>

            <li class="nav-item" style="margin-top: 15px; margin-bottom: 5px; margin-left: 20px; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Transaksi</li>
            <li class="nav-item">
                <a href="<?= base_url('transaksi/struktur') ?>" class="nav-link <?= url_is('transaksi/struktur*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-network-wired"></i> Kepengurusan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('transaksi/proker') ?>" class="nav-link <?= url_is('transaksi/proker*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-briefcase"></i> Program Kerja
                </a>
            </li>

            <li class="nav-item" style="margin-top: 15px; margin-bottom: 5px; margin-left: 20px; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Laporan</li>
            <li class="nav-item">
                <a href="<?= base_url('laporan') ?>" class="nav-link <?= url_is('laporan*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-pdf"></i> Dokumen Laporan
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="topbar">
            <h1 class="page-title"><?= $title ?? 'Beranda' ?></h1>
            <div class="user-profile" style="display: flex; align-items: center; gap: 10px;">
                <?php if (isset($activePeriode)): ?>
                    <span class="badge badge-active">Periode: <?= $activePeriode['TAHUN_MULAI'] ?>-<?= $activePeriode['TAHUN_SELESAI'] ?></span>
                <?php else: ?>
                    <span class="badge badge-inactive">Tidak ada periode aktif</span>
                <?php endif; ?>
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: bold;">AD</div>
            </div>
        </header>

        <?= $this->renderSection('content') ?>

    </main>

    <!-- Custom JS -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
