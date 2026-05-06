<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Daftar Harga Makanan') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0f766e;
            --primary-soft: #ccfbf1;
            --accent: #f97316;
            --surface: #fffdf8;
            --surface-alt: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border-soft: rgba(15, 118, 110, 0.15);
            --footer-bg: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(circle at top left, rgba(249, 115, 22, 0.18), transparent 26%),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.18), transparent 24%),
                linear-gradient(180deg, #fffaf2 0%, #f4fbfa 100%);
            min-height: 100vh;
        }

        .navbar-brand {
            letter-spacing: -0.03em;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255, 250, 242, 0.7);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(15, 118, 110, 0.1);
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(135deg, var(--accent), #fb923c);
            color: #fff;
            box-shadow: 0 12px 24px rgba(249, 115, 22, 0.22);
        }

        .page-shell {
            padding: 2rem 0 3rem;
        }

        .hero-card,
        .content-card {
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid var(--border-soft);
            border-radius: 1.5rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(10px);
        }

        .hero-card {
            overflow: hidden;
            position: relative;
        }

        .hero-card::after {
            content: '';
            position: absolute;
            inset: auto -10% -30% auto;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.22), transparent 68%);
        }

        .hero-kicker {
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.75rem;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #115e59;
            border-color: #115e59;
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .table thead th {
            color: var(--text-muted);
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .thumb-image {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 1rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .preview-image {
            width: 100%;
            max-width: 240px;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 1.25rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background-color: #f8fafc;
        }

        .form-control,
        .form-select {
            border-radius: 0.9rem;
            padding: 0.8rem 0.95rem;
        }

        .quick-nav {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .quick-nav-link {
            text-decoration: none;
            color: var(--text-main);
            border: 1px solid rgba(15, 118, 110, 0.14);
            background: rgba(255, 255, 255, 0.82);
            padding: 0.7rem 1rem;
            border-radius: 999px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .quick-nav-link:hover {
            color: var(--primary);
            border-color: rgba(15, 118, 110, 0.3);
            transform: translateY(-1px);
        }

        .quick-nav-link.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .quick-nav-link.logout-link {
            background: #fff7ed;
            border-color: rgba(249, 115, 22, 0.18);
            color: #c2410c;
        }

        .quick-nav-link.logout-link:hover {
            color: #9a3412;
            border-color: rgba(194, 65, 12, 0.24);
        }

        .header-meta {
            font-size: 0.92rem;
            color: var(--text-muted);
        }

        .footer-shell {
            background:
                radial-gradient(circle at top right, rgba(45, 212, 191, 0.18), transparent 22%),
                linear-gradient(180deg, #0f172a 0%, #111827 100%);
            color: rgba(255, 255, 255, 0.78);
            padding: 2.5rem 0 2rem;
        }

        .footer-title {
            color: #fff;
            font-weight: 700;
            margin-bottom: 0.9rem;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
        }

        .footer-link:hover {
            color: #fff;
        }

        .footer-note {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 1.8rem;
            padding-top: 1.3rem;
            font-size: 0.92rem;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.75rem;
        }

        @media (max-width: 767.98px) {
            .page-shell {
                padding-top: 1rem;
            }

            .hero-card,
            .content-card {
                border-radius: 1.2rem;
            }

            .site-header .container {
                gap: 1rem;
            }

            .quick-nav {
                width: 100%;
                justify-content: flex-start;
            }

            .thumb-image {
                width: 56px;
                height: 56px;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?php
    $activePage = $activePage ?? 'menu';
    $isAdminLoggedIn = is_admin_logged_in();
    ?>
    <header class="site-header">
    <nav class="navbar navbar-expand-lg bg-transparent py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-3" href="<?= site_url('/') ?>">
                <span class="brand-mark"><i class="bi bi-cup-hot-fill"></i></span>
                <span>
                    Menu Priceboard
                    <span class="d-block fw-normal header-meta">Daftar menu makanan yang modern dan responsif</span>
                </span>
            </a>
            <div class="quick-nav ms-auto">
                <a href="<?= site_url('/') ?>" class="quick-nav-link <?= $activePage === 'menu' ? 'active' : '' ?>">
                    <i class="bi bi-grid-3x3-gap me-1"></i>Menu User
                </a>
                <?php if ($isAdminLoggedIn): ?>
                    <a href="<?= site_url('admin/makanan') ?>" class="quick-nav-link <?= $activePage === 'admin' ? 'active' : '' ?>">
                        <i class="bi bi-kanban me-1"></i>Dashboard Admin
                    </a>
                    <span class="quick-nav-link">
                        <i class="bi bi-person-circle me-1"></i><?= esc(admin_username()) ?>
                    </span>
                    <a href="<?= site_url('logout') ?>" class="quick-nav-link logout-link">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    </header>

    <main class="page-shell">
        <div class="container">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="footer-shell">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h2 class="footer-title h5">Menu Priceboard</h2>
                    <p class="mb-0">
                        Aplikasi daftar harga makanan berbasis CodeIgniter 4 dengan tampilan publik untuk user dan dashboard terproteksi untuk admin.
                    </p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <h3 class="footer-title h6">Navigasi</h3>
                    <div class="d-flex flex-column gap-2">
                        <a href="<?= site_url('/') ?>" class="footer-link">Halaman User</a>
                        <a href="<?= site_url('login') ?>" class="footer-link">Login Admin</a>
                        <?php if ($isAdminLoggedIn): ?>
                            <a href="<?= site_url('admin/makanan') ?>" class="footer-link">Dashboard Admin</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <h3 class="footer-title h6">Fitur</h3>
                    <p class="mb-0">
                        Upload foto makanan, pencarian cepat, filter kategori, notifikasi interaktif, dan tampilan nyaman untuk desktop maupun HP.
                    </p>
                </div>
            </div>
            <div class="footer-note d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>&copy; <?= date('Y') ?> Menu Priceboard. All rights reserved.</span>
                <span>Dibangun dengan CodeIgniter 4, Bootstrap 5, DataTables, dan SweetAlert2.</span>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const successMessage = <?= json_encode(session('success')) ?>;
        const errorMessage = <?= json_encode(session('error')) ?>;

        if (successMessage) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: successMessage,
                timer: 2200,
                showConfirmButton: false
            });
        }

        if (errorMessage) {
            Swal.fire({
                icon: 'error',
                title: 'Oops',
                text: errorMessage
            });
        }

        document.querySelectorAll('.form-delete').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus data ini?',
                    text: 'Foto dan data makanan akan dihapus permanen.',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
