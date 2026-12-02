<?php
/**
 * SIMBA-57 Layout
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $currentUser
 * @var bool $isLoggedIn
 * @var bool $isAdmin
 */
$appName = 'SIMBA-57 | Lost & Found';
$isLoggedIn = $isLoggedIn ?? false;
$isAdmin = $isAdmin ?? false;
$currentUser = $currentUser ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ? $this->fetch('title') . ' - ' . $appName : $appName . ' - Sistem Informasi Barang Temuan' ?></title>
    <?= $this->Html->meta('icon') ?>

    <!-- Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-dark: #0a58ca;
            --bg-canvas: #f8fafc;
            --card-border: #e2e8f0;
            --text-heading: #0f172a;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
            background-color: var(--bg-canvas);
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar-main {
            background: #ffffff;
            border-bottom: 1px solid var(--card-border);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
        }

        .navbar-admin {
            background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%);
            border-bottom: 3px solid #f59e0b;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.25);
        }

        .navbar-brand-title {
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.5px;
            color: #0f172a;
        }

        .navbar-admin .navbar-brand-title {
            color: #ffffff;
        }

        .navbar-brand-badge {
            background: #eff6ff;
            color: #2563eb;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
        }

        .navbar-admin .navbar-brand-badge {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }

        .nav-link {
            font-weight: 600;
            color: #475569 !important;
            padding: 0.55rem 0.95rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: #0d6efd !important;
            background: #f1f5f9;
        }

        .navbar-admin .nav-link {
            color: #cbd5e1 !important;
        }

        .navbar-admin .nav-link:hover, .navbar-admin .nav-link.active {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Cards & Content */
        .card-custom {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
            transition: all 0.25s ease;
        }

        .card-custom:hover {
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.08);
        }

        .badge-status-ditemukan {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            font-weight: 600;
        }

        .badge-status-dikembalikan {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }

        .badge-status-hilang {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            font-weight: 600;
        }

        /* CakePHP Flash fallback styling */
        .message {
            padding: 0.9rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .message.success {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .message.error {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        /* Footer */
        footer {
            margin-top: auto;
            background: #0f172a;
            color: #94a3b8;
            border-top: 1px solid #1e293b;
        }
    </style>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body>
    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg <?= $isAdmin ? 'navbar-admin navbar-dark' : 'navbar-main' ?> sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $this->Url->build($isAdmin ? ['controller' => 'Admin', 'action' => 'dashboard'] : ($isLoggedIn ? ['controller' => 'Users', 'action' => 'dashboard'] : '/')) ?>">
                <div class="<?= $isAdmin ? 'bg-warning text-dark' : 'bg-primary text-white' ?> rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="bi <?= $isAdmin ? 'bi-shield-lock-fill' : 'bi-box-seam-fill' ?> fs-5"></i>
                </div>
                <div>
                    <span class="navbar-brand-title">SIMBA<span class="<?= $isAdmin ? 'text-warning' : 'text-primary' ?>">57</span></span>
                    <span class="navbar-brand-badge ms-1"><?= $isAdmin ? 'ADMIN PANEL' : 'Lost & Found' ?></span>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-1">
                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'dashboard']) ?>">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'items']) ?>">
                                <i class="bi bi-boxes me-1"></i> Kelola Barang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>">
                                <i class="bi bi-people me-1"></i> Kelola Pengguna
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>">
                                <i class="bi bi-grid-3x3-gap me-1"></i> Katalog Publik
                            </a>
                        </li>
                    <?php elseif ($isLoggedIn): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']) ?>">
                                <i class="bi bi-house-heart me-1"></i> Dashboard Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>">
                                <i class="bi bi-grid-3x3-gap me-1"></i> Katalog Barang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>">
                                <i class="bi bi-plus-circle me-1"></i> Lapor Barang
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build('/') ?>">
                                <i class="bi bi-house-door me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>">
                                <i class="bi bi-grid-3x3-gap me-1"></i> Katalog Barang
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <?php if ($isLoggedIn): ?>
                        <?php if (!$isAdmin): ?>
                            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2 shadow-sm rounded-pill fw-semibold btn-sm">
                                <i class="bi bi-plus-circle-fill"></i>
                                <span>Lapor Barang</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-warning text-dark d-flex align-items-center gap-2 px-3 py-2 shadow-sm rounded-pill fw-bold btn-sm">
                                <i class="bi bi-plus-circle-fill"></i>
                                <span>Tambah Barang</span>
                            </a>
                        <?php endif; ?>

                        <div class="dropdown">
                            <button class="btn <?= $isAdmin ? 'btn-outline-light' : 'btn-outline-secondary' ?> dropdown-toggle rounded-pill px-3 py-2 btn-sm d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi <?= $isAdmin ? 'bi-person-fill-gear text-warning' : 'bi-person-circle text-primary' ?>"></i>
                                <span class="fw-semibold"><?= h($currentUser['nama'] ?? 'Akun') ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="small fw-bold text-dark"><?= h($currentUser['nama'] ?? '') ?></div>
                                    <div class="small text-muted"><?= h($currentUser['email'] ?? '') ?></div>
                                    <span class="badge <?= $isAdmin ? 'bg-warning text-dark' : 'bg-primary' ?> mt-1">
                                        <?= $isAdmin ? 'Administrator' : 'User' ?>
                                    </span>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>">
                                        <i class="bi bi-person-gear me-2"></i> Profil Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger fw-semibold" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar / Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn btn-primary rounded-pill px-3 py-2 btn-sm fw-semibold">
                            <i class="bi bi-person-fill me-1"></i> Login User
                        </a>
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'adminLogin']) ?>" class="btn btn-dark rounded-pill px-3 py-2 btn-sm fw-semibold">
                            <i class="bi bi-shield-lock-fill text-warning me-1"></i> Login Admin
                        </a>
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>" class="btn btn-outline-primary rounded-pill px-3 py-2 btn-sm fw-semibold">
                            Daftar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="py-4 py-lg-5">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6 text-center text-md-start">
                    <h6 class="text-white mb-1 fw-bold">SIMBA-57 &bull; Sistem Informasi Manajemen Barang Temuan</h6>
                    <small class="text-muted">Platform pencatatan dan pengelolaan barang hilang dan temuan secara transparan.</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="badge bg-primary bg-opacity-25 text-primary border border-primary px-3 py-2 rounded-pill">
                        <i class="bi bi-shield-check me-1"></i> Sistem Lost &amp; Found Terpadu
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->fetch('script') ?>
</body>
</html>
