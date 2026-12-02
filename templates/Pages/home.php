<?php
/**
 * Modern Landing Page - SIMBA 57
 * @var \App\View\AppView $this
 * @var bool $isLoggedIn
 * @var bool $isAdmin
 * @var array<string, mixed>|null $currentUser
 */
$this->assign('title', 'SIMBA-57: Sistem Informasi Manajemen Barang Temuan');
$isLoggedIn = $isLoggedIn ?? false;
$isAdmin = $isAdmin ?? false;
?>

<!-- Hero Banner -->
<div class="p-5 mb-5 rounded-4 bg-white border card-custom position-relative overflow-hidden">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold small mb-3">
                <i class="bi bi-shield-check"></i> Layanan Manajemen Terpadu
            </div>
            <h1 class="display-5 fw-bold text-dark mb-3">
                SIMBA<span class="text-primary">57</span>
            </h1>
            <p class="fs-5 text-secondary mb-4 leading-relaxed">
                Platform pencatatan, penelusuran, dan verifikasi kepemilikan <strong>Barang Temuan &amp; Hilang (Lost and Found)</strong> secara transparan, akuntabel, dan real-time.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <?php if ($isAdmin): ?>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'dashboard']) ?>" class="btn btn-dark btn-lg rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-speedometer2 text-warning me-2"></i> Buka Dashboard Admin
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'items']) ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4 fw-semibold">
                        <i class="bi bi-boxes me-2"></i> Kelola Barang
                    </a>
                <?php elseif ($isLoggedIn): ?>
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']) ?>" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-house-heart me-2"></i> Dashboard User Saya
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-outline-primary btn-lg rounded-pill px-4 fw-semibold">
                        <i class="bi bi-plus-circle me-2"></i> Lapor Penemuan
                    </a>
                <?php else: ?>
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-person-fill me-2"></i> Login User
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'adminLogin']) ?>" class="btn btn-dark btn-lg rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-shield-lock-fill text-warning me-2"></i> Login Admin
                    </a>
                    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>" class="btn btn-outline-primary btn-lg rounded-pill px-4 fw-semibold">
                        <i class="bi bi-search me-2"></i> Telusuri Katalog
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-center">
            <div class="p-4 rounded-4 bg-light border shadow-sm position-relative">
                <i class="bi bi-box-seam-fill text-primary" style="font-size: 8rem; opacity: 0.9;"></i>
                <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3 badge bg-dark bg-opacity-75 px-3 py-2 rounded-pill">
                    <i class="bi bi-shield-check text-success me-1"></i> Transparan &amp; Terverifikasi
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2 Portal Akses (User vs Admin) -->
<?php if (!$isLoggedIn): ?>
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card card-custom h-100 p-4 border-primary border-opacity-25">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                    <i class="bi bi-person-circle fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Portal User / Masyarakat</h5>
                    <small class="text-muted">Pelapor &amp; Pencari Barang</small>
                </div>
            </div>
            <p class="text-muted small mb-4">Masuk sebagai User untuk melaporkan barang temuan/hilang, melihat riwayat laporan pribadi, dan mencari barang di katalog.</p>
            <div class="mt-auto d-flex gap-2">
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">Login User</a>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">Daftar Akun</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-custom h-100 p-4 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-warning text-dark d-inline-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                    <i class="bi bi-shield-lock-fill fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-white mb-0">Portal Administrator</h5>
                    <small class="text-white-50">Petugas &amp; Pengelola Sistem</small>
                </div>
            </div>
            <p class="text-white-50 small mb-4">Masuk ke Panel Admin untuk memverifikasi status barang (Ditemukan / Dikembalikan), mengelola seluruh data barang, dan mengatur pengguna.</p>
            <div class="mt-auto">
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'adminLogin']) ?>" class="btn btn-warning text-dark rounded-pill px-4 fw-bold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- 3 Pilar Fitur -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card card-custom h-100 p-4 border-0">
            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                <i class="bi bi-camera-fill fs-4"></i>
            </div>
            <h5 class="fw-bold text-dark">Dokumentasi Foto Nyata</h5>
            <p class="text-muted small mb-0">Setiap barang temuan tercatat lengkap dengan foto yang jelas untuk mempermudah identifikasi oleh pemilik sah.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom h-100 p-4 border-0">
            <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                <i class="bi bi-geo-alt-fill fs-4 text-warning"></i>
            </div>
            <h5 class="fw-bold text-dark">Pelacakan Titik Lokasi</h5>
            <p class="text-muted small mb-0">Pencatatan akurat lokasi dan waktu penemuan barang di setiap area fasilitas.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom h-100 p-4 border-0">
            <div class="rounded-3 bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                <i class="bi bi-shield-lock-fill fs-4"></i>
            </div>
            <h5 class="fw-bold text-dark">Klaim Terverifikasi Petugas</h5>
            <p class="text-muted small mb-0">Prosedur verifikasi identitas resmi mencegah salah ambil dan menjamin integritas barang kembali ke pemiliknya.</p>
        </div>
    </div>
</div>

<!-- Callout Banner -->
<div class="p-4 rounded-4 bg-dark text-white d-flex flex-wrap align-items-center justify-content-between gap-3 shadow">
    <div>
        <h5 class="fw-bold mb-1"><i class="bi bi-check2-circle text-primary me-2"></i>Komitmen Pengelolaan Transparan &amp; Akuntabel</h5>
        <p class="text-white-50 small mb-0">Membantu mempertemukan kembali barang hilang kepada pemilik sah dengan cepat dan aman.</p>
    </div>
    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>" class="btn btn-primary fw-bold rounded-pill px-4">
        Lihat Semua Barang <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
