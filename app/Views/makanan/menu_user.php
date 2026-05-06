<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .menu-hero {
        background:
            linear-gradient(135deg, rgba(15, 118, 110, 0.96), rgba(17, 94, 89, 0.92)),
            linear-gradient(180deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0));
        color: #fff;
    }

    .menu-hero .hero-kicker,
    .menu-hero .text-secondary {
        color: rgba(255, 255, 255, 0.82) !important;
    }

    .menu-stat {
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 1.2rem;
        background: rgba(255, 255, 255, 0.08);
        padding: 1rem 1.1rem;
        min-width: 120px;
    }

    .filter-chip {
        border: 1px solid rgba(15, 118, 110, 0.16);
        background: #fff;
        color: var(--text-main);
        border-radius: 999px;
        padding: 0.75rem 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .filter-chip:hover,
    .filter-chip.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .menu-card {
        height: 100%;
        background: rgba(255, 255, 255, 0.93);
        border: 1px solid rgba(15, 118, 110, 0.12);
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 44px rgba(15, 23, 42, 0.12);
    }

    .menu-card-image {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        background: #f8fafc;
    }

    .menu-price {
        color: var(--primary);
        font-size: 1.05rem;
    }

    .menu-empty {
        border: 1px dashed rgba(15, 118, 110, 0.24);
        border-radius: 1.5rem;
        background: rgba(255, 255, 255, 0.75);
    }

    .menu-description {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 72px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero-card menu-hero p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="hero-kicker">Halaman Menu User</span>
            <h1 class="display-5 fw-bold mt-2 mb-3">Pilih menu favoritmu dengan tampilan yang nyaman dibuka dari HP maupun desktop.</h1>
            <p class="mb-0 text-secondary">
                Semua daftar makanan, minuman, dan camilan ditampilkan dalam layout card yang lebih ramah untuk user akhir.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="d-flex flex-wrap gap-3 justify-content-lg-end">
                <div class="menu-stat">
                    <div class="small text-uppercase opacity-75">Total Menu</div>
                    <div class="fs-3 fw-bold"><?= $statistik['total'] ?></div>
                </div>
                <div class="menu-stat">
                    <div class="small text-uppercase opacity-75">Kategori</div>
                    <div class="fs-5 fw-semibold">3 Pilihan</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-card p-3 p-lg-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-lg-7">
            <h2 class="h4 fw-bold mb-1">Daftar Menu</h2>
            <p class="text-secondary mb-0">Gunakan filter kategori untuk mempercepat pencarian menu yang diinginkan.</p>
        </div>
        <div class="col-lg-5">
            <div class="d-flex flex-wrap gap-2 justify-content-lg-end" id="kategoriFilter">
                <button type="button" class="filter-chip active" data-kategori="Semua">Semua (<?= $statistik['total'] ?>)</button>
                <button type="button" class="filter-chip" data-kategori="Makanan">Makanan (<?= $statistik['makanan'] ?>)</button>
                <button type="button" class="filter-chip" data-kategori="Minuman">Minuman (<?= $statistik['minuman'] ?>)</button>
                <button type="button" class="filter-chip" data-kategori="Camilan">Camilan (<?= $statistik['camilan'] ?>)</button>
            </div>
        </div>
    </div>
</section>

<?php if ($makanan === []): ?>
    <section class="menu-empty text-center p-5">
        <div class="mb-3">
            <i class="bi bi-emoji-frown fs-1 text-secondary"></i>
        </div>
        <h2 class="h4 fw-bold">Belum ada menu yang tersedia.</h2>
        <p class="text-secondary mb-0">Silakan tambahkan data makanan dari halaman admin terlebih dahulu.</p>
    </section>
<?php else: ?>
    <section class="row g-4" id="menuGrid">
        <?php foreach ($makanan as $item): ?>
            <div class="col-sm-6 col-xl-4 menu-item" data-kategori="<?= esc($item['kategori']) ?>">
                <article class="menu-card">
                    <img
                        src="<?= base_url('uploads/makanan/' . $item['foto']) ?>"
                        alt="<?= esc($item['nama_makanan']) ?>"
                        class="menu-card-image">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h3 class="h5 fw-bold mb-1"><?= esc($item['nama_makanan']) ?></h3>
                                <span class="badge rounded-pill <?= kategori_badge_class($item['kategori']) ?>">
                                    <?= esc($item['kategori']) ?>
                                </span>
                            </div>
                            <div class="menu-price fw-bold text-nowrap"><?= rupiah((int) $item['harga']) ?></div>
                        </div>
                        <p class="text-secondary mb-0 menu-description">
                            <?= esc($item['deskripsi'] ?: 'Menu ini siap ditampilkan ke user dengan foto thumbnail, kategori, dan harga yang mudah dibaca.') ?>
                        </p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </section>

    <section id="filterEmptyState" class="menu-empty text-center p-5 mt-4 d-none">
        <div class="mb-3">
            <i class="bi bi-search fs-1 text-secondary"></i>
        </div>
        <h2 class="h4 fw-bold">Tidak ada menu di kategori ini.</h2>
        <p class="text-secondary mb-0">Coba pilih filter kategori lain untuk melihat daftar menu.</p>
    </section>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const filterButtons = document.querySelectorAll('#kategoriFilter .filter-chip');
    const menuItems = document.querySelectorAll('.menu-item');
    const emptyState = document.getElementById('filterEmptyState');

    if (filterButtons.length > 0) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const kategori = button.dataset.kategori;
                let visibleCount = 0;

                filterButtons.forEach((item) => item.classList.remove('active'));
                button.classList.add('active');

                menuItems.forEach((card) => {
                    const isVisible = kategori === 'Semua' || card.dataset.kategori === kategori;
                    card.classList.toggle('d-none', !isVisible);

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('d-none', visibleCount > 0);
                }
            });
        });
    }
</script>
<?= $this->endSection() ?>
