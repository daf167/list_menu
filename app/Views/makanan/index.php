<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero-card p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="hero-kicker">Dashboard Admin</span>
            <h1 class="display-6 fw-bold mt-2 mb-3">Kelola daftar harga makanan dengan akses admin yang aman.</h1>
            <p class="text-secondary mb-0">
                Tambah, ubah, cari, dan hapus menu dari satu dashboard responsif lengkap dengan DataTables, upload foto, dan notifikasi SweetAlert2.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex flex-column flex-lg-row justify-content-lg-end gap-2">
                <a href="<?= site_url('/') ?>" class="btn btn-outline-primary btn-lg px-4">
                    <i class="bi bi-phone me-2"></i>Lihat Halaman User
                </a>
                <a href="<?= site_url('admin/makanan/create') ?>" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-plus-circle me-2"></i>Tambah Menu
                </a>
            </div>
        </div>
    </div>
</section>

<section class="content-card p-3 p-lg-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Menu</h2>
            <p class="text-secondary mb-0">Preview foto, deskripsi singkat, badge kategori, harga Rupiah, dan aksi edit atau hapus.</p>
        </div>
        <span class="badge rounded-pill text-bg-light border px-3 py-2">
            Total: <?= count($makanan) ?> menu
        </span>
    </div>

    <div class="table-responsive">
        <table id="makananTable" class="table align-middle table-hover w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Makanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($makanan as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <img
                                src="<?= base_url('uploads/makanan/' . $item['foto']) ?>"
                                alt="<?= esc($item['nama_makanan']) ?>"
                                class="thumb-image">
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($item['nama_makanan']) ?></div>
                            <div class="small text-secondary mt-1"><?= esc($item['deskripsi'] ?: 'Belum ada deskripsi menu.') ?></div>
                            <div class="small text-secondary">ID #<?= $item['id'] ?></div>
                        </td>
                        <td>
                            <span class="badge rounded-pill <?= kategori_badge_class($item['kategori']) ?>">
                                <?= esc($item['kategori']) ?>
                            </span>
                        </td>
                        <td class="fw-semibold text-nowrap"><?= rupiah((int) $item['harga']) ?></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="<?= site_url('admin/makanan/' . $item['id'] . '/edit') ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form action="<?= site_url('admin/makanan/' . $item['id'] . '/delete') ?>" method="post" class="form-delete">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(function() {
        $('#makananTable').DataTable({
            responsive: true,
            pageLength: 5,
            columnDefs: [
                { orderable: false, targets: [1, 5] }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                zeroRecords: 'Data makanan tidak ditemukan',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data makanan',
                infoFiltered: '(difilter dari _MAX_ total data)',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>
