<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php if (!$activePeriode): ?>
    <div style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 20px; border-radius: 8px;">
        <i class="fa-solid fa-triangle-exclamation"></i> Tidak ada periode yang aktif.
    </div>
<?php else: ?>

<div class="glass-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3>Daftar Program Kerja</h3>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 5px;">Periode: <?= $activePeriode['TAHUN_MULAI'] ?>-<?= $activePeriode['TAHUN_SELESAI'] ?></p>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('addForm').style.display = 'block'">
            <i class="fa-solid fa-plus"></i> Tambah Proker
        </button>
    </div>

    <?php if (session()->getFlashdata('message')) : ?>
        <div style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <div id="addForm" style="display: none; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h4>Tambah Program Kerja Baru</h4><br>
        <form action="<?= base_url('transaksi/proker/save') ?>" method="post">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">ID Proker (Max 5 Char)</label>
                    <input type="text" class="form-control" name="ID_PROKER" required maxlength="5">
                </div>
                <div class="form-group">
                    <label class="form-label">Departemen Penanggung Jawab</label>
                    <select class="form-control" name="ID_DEPARTEMEN" required style="background: var(--bg-dark); color: white;">
                        <option value="">-- Pilih Departemen --</option>
                        <?php foreach ($departemen as $d): ?>
                            <option value="<?= $d['ID_DEPARTEMEN'] ?>"><?= $d['NAMA_DEPARTEMEN'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Program Kerja</label>
                    <input type="text" class="form-control" name="NAMA_PROKER" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Pelaksanaan</label>
                    <input type="text" class="form-control" name="WAKTU_PELAKSANAAN" placeholder="Misal: Juli 2024">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-danger" onclick="document.getElementById('addForm').style.display = 'none'">Batal</button>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Program Kerja</th>
                    <th>Departemen</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proker as $p) : ?>
                    <tr>
                        <td><?= $p['ID_PROKER'] ?></td>
                        <td><strong><?= $p['NAMA_PROKER'] ?></strong></td>
                        <td><span class="badge" style="background: rgba(79, 70, 229, 0.2); color: #818cf8;"><?= $p['NAMA_DEPARTEMEN'] ?></span></td>
                        <td><?= $p['WAKTU_PELAKSANAAN'] ?></td>
                        <td>
                            <a href="<?= base_url('transaksi/proker/detail/' . $p['ID_PROKER']) ?>" class="btn btn-sm btn-success" title="Kelola Kepanitiaan/Partisipan"><i class="fa-solid fa-users"></i> Plotting</a>
                            <a href="<?= base_url('transaksi/proker/delete/' . $p['ID_PROKER']) ?>" class="btn btn-sm btn-danger btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>
