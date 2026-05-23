<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Daftar Departemen</h3>
        <button class="btn btn-primary" onclick="document.getElementById('addForm').style.display = 'block'">
            <i class="fa-solid fa-plus"></i> Tambah Departemen
        </button>
    </div>

    <?php if (session()->getFlashdata('message')) : ?>
        <div style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <div id="addForm" style="display: none; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h4>Tambah Departemen Baru</h4><br>
        <form action="<?= base_url('master/departemen/save') ?>" method="post">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">ID Departemen (Max 2 Char, mis: D1)</label>
                    <input type="text" class="form-control" name="ID_DEPARTEMEN" required maxlength="2">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Departemen</label>
                    <input type="text" class="form-control" name="NAMA_DEPARTEMEN" required>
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
                    <th>Nama Departemen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($departemen as $d) : ?>
                    <tr>
                        <td><?= $d['ID_DEPARTEMEN'] ?></td>
                        <td><?= $d['NAMA_DEPARTEMEN'] ?></td>
                        <td>
                            <a href="<?= base_url('master/departemen/delete/' . $d['ID_DEPARTEMEN']) ?>" class="btn btn-sm btn-danger btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
