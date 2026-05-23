<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Daftar Anggota</h3>
        <button class="btn btn-primary" onclick="document.getElementById('addForm').style.display = 'block'">
            <i class="fa-solid fa-plus"></i> Tambah Anggota
        </button>
    </div>

    <?php if (session()->getFlashdata('message')) : ?>
        <div style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <div style="margin-bottom: 15px;">
        <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan ID, Nama, atau Kontak..." onkeyup="filterTable()" style="background: rgba(0,0,0,0.2); color: white; border: 1px solid rgba(255,255,255,0.1);">
    </div>

    <div id="addForm" style="display: none; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h4>Tambah Anggota Baru</h4><br>
        <form action="<?= base_url('master/anggota/save') ?>" method="post">
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">ID Anggota (Max 6 Char)</label>
                    <input type="text" class="form-control" name="ID_ANGGOTA" required maxlength="6">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Anggota</label>
                    <input type="text" class="form-control" name="NAMA_ANGGOTA" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select class="form-control" name="JENIS_KELAMIN" required style="background: var(--bg-dark); color: white;">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="TANGGAL_LAHIR" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No Telpon</label>
                    <input type="text" class="form-control" name="NO_TELPON">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="EMAIL">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="ALAMAT" rows="3"></textarea>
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
                    <th>Nama</th>
                    <th>L/P</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($anggota as $a) : ?>
                    <tr>
                        <td><?= $a['ID_ANGGOTA'] ?></td>
                        <td>
                            <strong><?= $a['NAMA_ANGGOTA'] ?></strong><br>
                            <small style="color: var(--text-muted);"><?= $a['EMAIL'] ?></small>
                        </td>
                        <td><?= $a['JENIS_KELAMIN'] ?></td>
                        <td><?= $a['NO_TELPON'] ?></td>
                        <td>
                            <a href="<?= base_url('master/anggota/delete/' . $a['ID_ANGGOTA']) ?>" class="btn btn-sm btn-danger btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toUpperCase();
    let table = document.querySelector(".table-responsive table");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        tr[i].style.display = "none";
        let td = tr[i].getElementsByTagName("td");
        // Loop through all columns except the last one (Aksi)
        for (let j = 0; j < td.length - 1; j++) {
            if (td[j]) {
                let txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    break;
                }
            }
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('q');
    if (searchParam) {
        let input = document.getElementById("searchInput");
        input.value = searchParam;
        filterTable();
    }
});
</script>

<?= $this->endSection() ?>
