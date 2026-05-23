<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Daftar Periode Kepengurusan</h3>
        <button class="btn btn-primary" onclick="document.getElementById('addForm').style.display = 'block'">
            <i class="fa-solid fa-plus"></i> Tambah Periode
        </button>
    </div>

    <?php if (session()->getFlashdata('message')) : ?>
        <div style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <div id="addForm" style="display: none; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h4>Tambah Data Baru</h4><br>
        <form action="<?= base_url('master/periode/save') ?>" method="post">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">ID Periode (Max 4 char, mis: 2024)</label>
                    <input type="text" class="form-control" name="ID_PERIODE" required maxlength="4">
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Mulai</label>
                    <input type="number" class="form-control" name="TAHUN_MULAI" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Selesai</label>
                    <input type="number" class="form-control" name="TAHUN_SELESAI" required>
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
                    <th>ID Periode</th>
                    <th>Tahun Mulai</th>
                    <th>Tahun Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($periode as $p) : ?>
                    <tr>
                        <td><?= $p['ID_PERIODE'] ?></td>
                        <td><?= $p['TAHUN_MULAI'] ?></td>
                        <td><?= $p['TAHUN_SELESAI'] ?></td>
                        <td>
                            <?php if ($p['STATUS_AKTIF'] == 1) : ?>
                                <span class="badge badge-active"><i class="fa-solid fa-check-circle"></i> Aktif</span>
                            <?php else : ?>
                                <span class="badge badge-inactive">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($p['STATUS_AKTIF'] == 0) : ?>
                                <a href="<?= base_url('master/periode/set_active/' . $p['ID_PERIODE']) ?>" class="btn btn-sm btn-success" title="Jadikan Aktif"><i class="fa-solid fa-power-off"></i> Aktifkan</a>
                            <?php endif; ?>
                            <a href="<?= base_url('master/periode/delete/' . $p['ID_PERIODE']) ?>" class="btn btn-sm btn-danger btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
