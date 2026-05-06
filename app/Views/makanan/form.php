<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = $makanan !== null;
$errors = $errors ?? [];
$fotoLama = $makanan['foto'] ?? null;
$placeholderFoto = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600"><rect width="600" height="600" fill="#f8fafc"/><path d="M190 388l76-92 64 74 42-48 98 116H190z" fill="#cbd5e1"/><circle cx="250" cy="220" r="42" fill="#cbd5e1"/><text x="50%" y="90%" text-anchor="middle" font-family="Arial, sans-serif" font-size="30" fill="#94a3b8">Preview Foto</text></svg>');
$previewFoto = $fotoLama ? base_url('uploads/makanan/' . $fotoLama) : $placeholderFoto;
?>

<section class="hero-card p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="hero-kicker"><?= $isEdit ? 'Update Menu' : 'Tambah Menu Baru' ?></span>
            <h1 class="display-6 fw-bold mt-2 mb-3"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0"><?= esc($subtitle) ?></p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="<?= site_url('admin/makanan') ?>" class="btn btn-outline-primary btn-lg px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</section>

<section class="content-card p-3 p-lg-4">
    <?php if ($errors !== []): ?>
        <div class="alert alert-danger border-0 rounded-4 mb-4">
            <div class="fw-semibold mb-2">Form belum bisa disimpan:</div>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= esc($formAction) ?>" method="post" enctype="multipart/form-data" class="row g-4">
        <?= csrf_field() ?>

        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-12">
                    <label for="nama_makanan" class="form-label fw-semibold">Nama Makanan</label>
                    <input
                        type="text"
                        name="nama_makanan"
                        id="nama_makanan"
                        class="form-control <?= isset($errors['nama_makanan']) ? 'is-invalid' : '' ?>"
                        value="<?= esc(old('nama_makanan', $makanan['nama_makanan'] ?? '')) ?>"
                        placeholder="Contoh: Nasi Goreng Spesial">
                    <?php if (isset($errors['nama_makanan'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['nama_makanan']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Makanan</label>
                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        rows="4"
                        class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>"
                        placeholder="Tuliskan deskripsi singkat menu, rasa, atau isi utama makanan"><?= esc(old('deskripsi', $makanan['deskripsi'] ?? '')) ?></textarea>
                    <div class="form-text">
                        Deskripsi bersifat opsional, maksimal 1000 karakter.
                    </div>
                    <?php if (isset($errors['deskripsi'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['deskripsi']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>
                    <select
                        name="kategori"
                        id="kategori"
                        class="form-select <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>">
                        <option value="">Pilih kategori</option>
                        <?php
                        $kategoriAktif = old('kategori', $makanan['kategori'] ?? '');
                        foreach (['Makanan', 'Minuman', 'Camilan'] as $kategori):
                        ?>
                            <option value="<?= $kategori ?>" <?= $kategoriAktif === $kategori ? 'selected' : '' ?>>
                                <?= $kategori ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['kategori'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['kategori']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="harga" class="form-label fw-semibold">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-start-4">Rp</span>
                        <input
                            type="number"
                            name="harga"
                            id="harga"
                            min="0"
                            class="form-control rounded-end-4 <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                            value="<?= esc(old('harga', $makanan['harga'] ?? '')) ?>"
                            placeholder="25000">
                        <?php if (isset($errors['harga'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['harga']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12">
                    <label for="foto" class="form-label fw-semibold">Foto Makanan</label>
                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        class="form-control <?= isset($errors['foto']) ? 'is-invalid' : '' ?>">
                    <div class="form-text">
                        Format `jpg`, `jpeg`, atau `png` dengan ukuran maksimal 2MB.
                        <?= $isEdit ? 'Kosongkan jika tidak ingin mengganti foto lama.' : '' ?>
                    </div>
                    <?php if (isset($errors['foto'])): ?>
                        <div class="invalid-feedback d-block"><?= esc($errors['foto']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="border rounded-4 h-100 p-3 p-lg-4 bg-light-subtle">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Preview Foto</h2>
                    <?php if ($fotoLama): ?>
                        <span class="badge text-bg-light border">Foto tersimpan</span>
                    <?php endif; ?>
                </div>

                <img
                    id="previewFoto"
                    src="<?= esc($previewFoto) ?>"
                    alt="Preview foto makanan"
                    class="preview-image mb-3">

                <p class="text-secondary small mb-0">
                    Gunakan foto yang terang dan proporsional agar tampilan daftar menu terlihat lebih menarik di desktop maupun HP.
                </p>
            </div>
        </div>

        <div class="col-12">
            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                <a href="<?= site_url('admin/makanan') ?>" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle me-2"></i><?= $isEdit ? 'Update Data' : 'Simpan Data' ?>
                </button>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');
    const placeholderFoto = <?= json_encode($placeholderFoto) ?>;
    const fallbackFoto = <?= json_encode($previewFoto) ?>;

    inputFoto.addEventListener('change', (event) => {
        const [file] = event.target.files;

        if (!file) {
            previewFoto.src = fallbackFoto || placeholderFoto;
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            previewFoto.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
<?= $this->endSection() ?>
