<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-panel" style="margin-bottom: 25px; display: flex; align-items: center; padding: 15px 20px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
    <i class="fa-solid fa-magnifying-glass" style="color: var(--primary); margin-right: 15px; font-size: 1.2rem;"></i>
    <form id="globalSearchForm" onsubmit="handleGlobalSearch(event)" style="flex: 1; margin: 0;">
        <input type="text" id="globalSearchInput" placeholder="Pencarian Cerdas: Ketik nama anggota, atau ketik 'proker', 'struktur', 'departemen'..." style="width: 100%; background: transparent; border: none; color: white; font-size: 1.1rem; outline: none;" autocomplete="off">
    </form>
</div>

<div class="stats-grid">
    <div class="glass-panel stat-card">
        <div class="stat-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-details">
            <h3><?= $totalAnggotaAktif ?></h3>
            <p>Total Anggota Aktif</p>
        </div>
    </div>

    <div class="glass-panel stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-briefcase"></i>
        </div>
        <div class="stat-details">
            <h3><?= $totalProker ?></h3>
            <p>Program Kerja Berjalan</p>
        </div>
    </div>

    <div class="glass-panel stat-card">
        <div class="stat-icon orange">
            <i class="fa-solid fa-network-wired"></i>
        </div>
        <div class="stat-details">
            <h3><?= count($chartLabels ?? []) ?></h3>
            <p>Departemen Aktif</p>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="glass-panel">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-chart-pie"></i> Sebaran Anggota per Departemen</h3>
        <?php if (!empty($chartLabels)): ?>
            <div style="position: relative; height: 300px; width: 100%; display: flex; justify-content: center;">
                <canvas id="deptChart"></canvas>
            </div>
        <?php else: ?>
            <div style="height: 300px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                <p>Belum ada data struktur kepengurusan di periode ini.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="glass-panel">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-bullhorn"></i> Informasi Organisasi</h3>
        <div style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px; border-left: 4px solid var(--primary); margin-bottom: 15px;">
            <h4 style="margin-bottom: 5px;">Periode Aktif</h4>
            <p style="color: var(--text-muted); font-size: 0.9rem;">
                <?php if ($activePeriode): ?>
                    Periode saat ini adalah <strong><?= $activePeriode['TAHUN_MULAI'] ?> - <?= $activePeriode['TAHUN_SELESAI'] ?></strong>. Semua transaksi program kerja dan kepengurusan akan merujuk pada periode ini secara default.
                <?php else: ?>
                    <span style="color: #ef4444;">Tidak ada periode yang aktif. Harap atur periode di Data Master > Periode.</span>
                <?php endif; ?>
            </p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!empty($chartLabels)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('deptChart').getContext('2d');
    
    // Create vibrant colors
    const colors = [
        'rgba(79, 70, 229, 0.8)',
        'rgba(16, 185, 129, 0.8)',
        'rgba(245, 158, 11, 0.8)',
        'rgba(239, 68, 68, 0.8)',
        'rgba(168, 85, 247, 0.8)',
        'rgba(236, 72, 153, 0.8)',
        'rgba(14, 165, 233, 0.8)'
    ];

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                data: <?= json_encode($chartValues) ?>,
                backgroundColor: colors,
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: { color: '#F8FAFC', font: { family: 'Inter' } }
                }
            },
            cutout: '70%'
        }
    });
});
</script>
<?php endif; ?>

<script>
function handleGlobalSearch(e) {
    e.preventDefault();
    const val = document.getElementById('globalSearchInput').value.toLowerCase().trim();
    if (!val) return;
    
    // Smart Routing Logic
    if (val.includes('proker') || val.includes('program')) {
        window.location.href = '<?= base_url('transaksi/proker') ?>';
    } else if (val.includes('struktur') || val.includes('pengurus')) {
        window.location.href = '<?= base_url('transaksi/struktur') ?>';
    } else if (val.includes('departemen') || val.includes('divisi')) {
        window.location.href = '<?= base_url('master/departemen') ?>';
    } else if (val.includes('jabatan') || val.includes('posisi')) {
        window.location.href = '<?= base_url('master/jabatan') ?>';
    } else if (val.includes('laporan') || val.includes('cetak') || val.includes('sk')) {
        window.location.href = '<?= base_url('laporan') ?>';
    } else {
        // Default: Search for Member by Name/ID
        window.location.href = '<?= base_url('master/anggota') ?>?q=' + encodeURIComponent(val);
    }
}
</script>
<?= $this->endSection() ?>
