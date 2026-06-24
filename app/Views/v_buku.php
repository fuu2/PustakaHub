<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="content-center">

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            🎉 <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="section-title-container" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <h5 class="section-title" style="margin-bottom: 0;">Kelola Data Buku</h5>
            <span class="badge-custom">
                📊 Total: <?= !empty($daftar_buku) ? count($daftar_buku) : 0 ?> Buku
            </span>
        </div>
        <button class="btn-custom" data-bs-toggle="modal" data-bs-target="#modalTambahBuku">+ Tambah Buku</button>
    </div>

    <div class="table-card">
        <table class="table align-middle m-0">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul Buku / ISBN</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftar_buku)) : ?>
                    <?php foreach ($daftar_buku as $buku) : ?>
                        <tr>
                            <td>
                                <img src="<?= esc($buku['cover_url']) ?>" alt="Cover" style="width: 50px; height: 68px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://placehold.co/50x68?text=📚';">
                            </td>
                            <td>
                                <div class="fw-semibold" style="color: #2b2b2b;"><?= esc($buku['judul']) ?></div>
                                <small class="text-muted">ISBN: <?= esc($buku['isbn']) ?></small>
                            </td>
                            <td style="color: #555;"><?= esc($buku['penulis']) ?></td>
                            <td style="color: #555;"><?= esc($buku['penerbit']) ?></td>
                            <td><span class="badge-custom"><?= esc($buku['tahun_terbit']) ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light btn-edit" 
                                        data-id="<?= $buku['id_buku'] ?>"
                                        data-isbn="<?= $buku['isbn'] ?>"
                                        data-judul="<?= $buku['judul'] ?>"
                                        data-penulis="<?= $buku['penulis'] ?>"
                                        data-penerbit="<?= $buku['penerbit'] ?>"
                                        data-tahun="<?= $buku['tahun_terbit'] ?>"
                                        data-cover="<?= $buku['cover_url'] ?>" style="border-radius: 8px;">✏️</button>
                                
                                <a href="<?= base_url('buku/hapus/' . $buku['id_buku']) ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?');" style="border-radius: 8px;">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data buku</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div> <div class="modal fade" id="modalTambahBuku" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #f0f0f0;">
                <h5 class="modal-title fw-bold">➕ Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('buku/simpan') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label fw-semibold">ISBN</label><input type="text" name="isbn" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Judul Buku</label><input type="text" name="judul" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Penulis</label><input type="text" name="penulis" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Penerbit</label><input type="text" name="penerbit" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">URL Cover Gambar</label><input type="url" name="cover_url" class="form-control" style="border-radius: 10px;" placeholder="https://example.com/cover.jpg"></div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f0f0f0;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn-custom">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditBuku" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #f0f0f0;">
                <h5 class="modal-title fw-bold">✏️ Edit Data Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('buku/update') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id_buku" id="edit_id">
                    <div class="mb-3"><label class="form-label fw-semibold">ISBN</label><input type="text" name="isbn" id="edit_isbn" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Judul Buku</label><input type="text" name="judul" id="edit_judul" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Penulis</label><input type="text" name="penulis" id="edit_penulis" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Penerbit</label><input type="text" name="penerbit" id="edit_penerbit" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Tahun Terbit</label><input type="text" name="tahun_terbit" id="edit_tahun_terbit" class="form-control" style="border-radius: 10px;" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">URL Cover Gambar</label><input type="text" name="cover_url" id="edit_cover_url" class="form-control" style="border-radius: 10px;"></div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f0f0f0;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn-custom">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = new bootstrap.Modal(document.getElementById('modalEditBuku'));
    
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const isbn = this.getAttribute('data-isbn');
            const judul = this.getAttribute('data-judul');
            const penulis = this.getAttribute('data-penulis');
            const penerbit = this.getAttribute('data-penerbit');
            const tahun = this.getAttribute('data-tahun');
            const cover = this.getAttribute('data-cover');

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_isbn').value = isbn;
            document.getElementById('edit_judul').value = judul;
            document.getElementById('edit_penulis').value = penulis;
            document.getElementById('edit_penerbit').value = penerbit;
            document.getElementById('edit_tahun_terbit').value = tahun;
            document.getElementById('edit_cover_url').value = cover;

            editModal.show();
        });
    });
});
</script>

<?= $this->endSection() ?>