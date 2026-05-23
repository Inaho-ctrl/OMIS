<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php if (!$activePeriode): ?>
    <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 20px; border-radius: 8px;">
        <i class="fa-solid fa-triangle-exclamation"></i> Tidak ada periode yang aktif. Silakan set periode aktif di menu Data Master > Periode terlebih dahulu untuk memplot struktur kepengurusan.
    </div>
<?php else: ?>

<div class="grid-2">
    <!-- Form Plotting -->
    <div class="glass-panel">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-user-plus"></i> Plot Anggota ke Struktur</h3>
        <form id="plotForm">
            <div class="form-group">
                <label class="form-label">Pilih Anggota</label>
                <select class="form-control" name="ID_ANGGOTA" id="ID_ANGGOTA" required style="background: var(--bg-dark); color: white;">
                    <option value="">-- Pilih Anggota --</option>
                    <?php foreach ($anggota as $a): ?>
                        <option value="<?= $a['ID_ANGGOTA'] ?>"><?= $a['ID_ANGGOTA'] ?> - <?= $a['NAMA_ANGGOTA'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Pilih Departemen</label>
                <select class="form-control" name="ID_DEPARTEMEN" id="ID_DEPARTEMEN" required style="background: var(--bg-dark); color: white;">
                    <option value="">-- Pilih Departemen --</option>
                    <?php foreach ($departemen as $d): ?>
                        <option value="<?= $d['ID_DEPARTEMEN'] ?>"><?= $d['NAMA_DEPARTEMEN'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Pilih Jabatan</label>
                <select class="form-control" name="ID_JABATAN" id="ID_JABATAN" required style="background: var(--bg-dark); color: white;">
                    <option value="">-- Pilih Jabatan --</option>
                    <?php foreach ($jabatan as $j): ?>
                        <option value="<?= $j['ID_JABATAN'] ?>"><?= $j['NAMA_JABATAN'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="button" id="btnSavePlot" class="btn btn-primary" style="width: 100%; justify-content: center;">
                <i class="fa-solid fa-check"></i> Simpan Posisi
            </button>
            <div id="ajaxMsg" style="margin-top: 15px; font-size: 0.9rem;"></div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="glass-panel" style="grid-column: span 1;">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-network-wired"></i> Susunan Saat Ini</h3>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 15px;">Periode: <?= $activePeriode['TAHUN_MULAI'] ?>-<?= $activePeriode['TAHUN_SELESAI'] ?></p>
        
        <?php if (session()->getFlashdata('message')) : ?>
            <div style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table id="strukturTable">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($struktur as $s): ?>
                        <tr>
                            <td><strong><?= $s['NAMA_ANGGOTA'] ?></strong></td>
                            <td><span class="badge" style="background: rgba(79, 70, 229, 0.2); color: #818cf8;"><?= $s['NAMA_DEPARTEMEN'] ?></span></td>
                            <td><?= $s['NAMA_JABATAN'] ?></td>
                            <td>
                                <a href="<?= base_url('transaksi/struktur/delete/' . $s['ID_STRUKTUR']) ?>" class="btn btn-sm btn-danger btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnSave = document.getElementById('btnSavePlot');
    if (btnSave) {
        btnSave.addEventListener('click', function() {
            const idAnggota = document.getElementById('ID_ANGGOTA').value;
            const idDept = document.getElementById('ID_DEPARTEMEN').value;
            const idJabatan = document.getElementById('ID_JABATAN').value;
            const msgDiv = document.getElementById('ajaxMsg');

            if (!idAnggota || !idDept || !idJabatan) {
                msgDiv.innerHTML = '<span style="color: #ef4444;">Semua field harus dipilih!</span>';
                return;
            }

            btnSave.disabled = true;
            btnSave.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            const formData = new FormData();
            formData.append('ID_ANGGOTA', idAnggota);
            formData.append('ID_DEPARTEMEN', idDept);
            formData.append('ID_JABATAN', idJabatan);

            fetch('<?= base_url('transaksi/struktur/save') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="fa-solid fa-check"></i> Simpan Posisi';

                if (data.status === 'success') {
                    msgDiv.innerHTML = `<span style="color: #34d399;">${data.message}</span>`;
                    
                    // Add row to table dynamically
                    const tbody = document.querySelector('#strukturTable tbody');
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${data.data.NAMA_ANGGOTA}</strong></td>
                        <td><span class="badge" style="background: rgba(79, 70, 229, 0.2); color: #818cf8;">${data.data.NAMA_DEPARTEMEN}</span></td>
                        <td>${data.data.NAMA_JABATAN}</td>
                        <td>
                            <a href="<?= base_url('transaksi/struktur/delete/') ?>${data.data.ID_STRUKTUR}" class="btn btn-sm btn-danger btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    `;
                    tbody.prepend(tr); // Add to top
                } else {
                    msgDiv.innerHTML = `<span style="color: #ef4444;">${data.message}</span>`;
                }
            })
            .catch(error => {
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="fa-solid fa-check"></i> Simpan Posisi';
                msgDiv.innerHTML = `<span style="color: #ef4444;">Terjadi kesalahan server</span>`;
            });
        });
    }
});
</script>
<?= $this->endSection() ?>
