<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .login-panel {
        max-width: 520px;
        margin: 0 auto;
    }

    .login-icon {
        width: 84px;
        height: 84px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 1.5rem;
        background: linear-gradient(135deg, rgba(15, 118, 110, 0.16), rgba(249, 115, 22, 0.16));
        color: var(--primary);
        font-size: 2rem;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero-card p-4 p-lg-5 mb-4 text-center">
    <span class="login-icon mb-3">
        <i class="bi bi-shield-lock-fill"></i>
    </span>
    <span class="hero-kicker d-block">Akses Admin</span>
    <h1 class="display-6 fw-bold mt-2 mb-3">Login untuk masuk ke dashboard pengelolaan menu.</h1>
    <p class="text-secondary mb-0">
        Halaman ini hanya untuk admin. User umum tetap bisa melihat daftar menu dari halaman publik.
    </p>
</section>

<section class="content-card p-4 p-lg-5 login-panel">
    <?php if (($errors ?? []) !== []): ?>
        <div class="alert alert-danger border-0 rounded-4 mb-4">
            <div class="fw-semibold mb-2">Login belum berhasil:</div>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post" class="row g-3">
        <?= csrf_field() ?>

        <div class="col-12">
            <label for="username" class="form-label fw-semibold">Username Admin</label>
            <input
                type="text"
                name="username"
                id="username"
                class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                value="<?= esc(old('username')) ?>"
                placeholder="Masukkan username admin">
            <?php if (isset($errors['username'])): ?>
                <div class="invalid-feedback"><?= esc($errors['username']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-12">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                placeholder="Masukkan password admin">
            <?php if (isset($errors['password'])): ?>
                <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-12 d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login Admin
            </button>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
