<?php
/**
 * Halaman Khusus User - Dashboard User
 * @var \App\View\AppView $this
 * @var array<string, mixed> $currentUser
 * @var iterable<\App\Model\Entity\Item> $myItems
 * @var int $myTotal
 * @var int $myFound
 * @var int $myReturned
 * @var int $myLost
 * @var iterable<\App\Model\Entity\Item> $recentPublicItems
 */
$this->assign('title', 'Dashboard User');
?>

<!-- User Welcome Banner -->
<div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d6efd 0%, #2563eb 60%, #0284c7 100%);">
    <div class="row align-items-center gy-3">
        <div class="col-lg-8">
            <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-person-check-fill me-1"></i> PORTAL PENGGUNA
            </span>
            <h2 class="fw-bold mb-1">Halo, <?= h($currentUser['nama'] ?? 'Pengguna') ?>!</h2>
            <p class="text-white-50 mb-0">Laporkan barang temuan/hilang Anda, pantau laporan pribadi, atau cari barang di katalog publik.</p>
        </div>
        <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Lapor Barang Baru
            </a>
            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>" class="btn btn-outline-light rounded-pill px-4">
                <i class="bi bi-search me-1"></i> Cari di Katalog
            </a>
        </div>
    </div>
</div>

<!-- Personal Stats Cards -->
<div class="row g-3 mb-5">
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Laporan Saya</small>
            <h2 class="fw-bold text-dark mt-1 mb-0"><?= $myTotal ?></h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Ditemukan</small>
            <h2 class="fw-bold text-warning mt-1 mb-0"><?= $myFound ?></h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Dikembalikan</small>
            <h2 class="fw-bold text-success mt-1 mb-0"><?= $myReturned ?></h2>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Status Hilang</small>
            <h2 class="fw-bold text-danger mt-1 mb-0"><?= $myLost ?></h2>
        </div>
    </div>
</div>

<!-- User's Own Reports -->
<div class="card card-custom overflow-hidden mb-5">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-folder-check text-primary me-2"></i>Riwayat Laporan Saya</h5>
        <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Buat Laporan
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4" style="width: 75px;">Foto</th>
                    <th>Nama Barang</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Kelola</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myItems as $item): ?>
                <?php
                $imgSrc = 'https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=100&q=80';
                if (!empty($item->gambar_url)) {
                    $imgSrc = filter_var($item->gambar_url, FILTER_VALIDATE_URL)
                        ? $item->gambar_url
                        : $this->Url->webroot('img/' . ltrim($item->gambar_url, '/'));
                }
                ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?= h($imgSrc) ?>"
                             alt="<?= h($item->nama_barang) ?>"
                             class="rounded-3 border"
                             style="width: 48px; height: 48px; object-fit: cover;"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=100&q=80';">
                    </td>
                    <td>
                        <div class="fw-bold text-dark"><?= h($item->nama_barang) ?></div>
                        <small class="text-muted"><?= h($item->waktu_ditemukan ? (is_object($item->waktu_ditemukan) ? $item->waktu_ditemukan->format('d M Y, H:i') : $item->waktu_ditemukan) : '-') ?></small>
                    </td>
                    <td><i class="bi bi-geo-alt text-danger me-1"></i><?= h($item->tempat_ditemukan ?: '-') ?></td>
                    <td>
                        <span class="badge bg-light text-dark border px-3 py-1 rounded-pill"><?= h($item->status ?: 'Ditemukan') ?></span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'view', $item->id]) ?>" class="btn btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'edit', $item->id]) ?>" class="btn btn-outline-warning text-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?= $this->Form->postLink(
                                '<i class="bi bi-trash"></i>',
                                ['controller' => 'Items', 'action' => 'delete', $item->id],
                                [
                                    'confirm' => __('Hapus laporan "{0}"?', $item->nama_barang),
                                    'class' => 'btn btn-outline-danger',
                                    'escape' => false,
                                    'title' => 'Hapus',
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if ($myTotal === 0): ?>
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-secondary opacity-50 d-block mb-2"></i>
                        <p class="text-muted mb-3">Anda belum pernah membuat laporan barang temuan atau hilang.</p>
                        <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-primary btn-sm rounded-pill px-4">
                            Lapor Barang Sekarang
                        </a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Public Items Preview -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-grid text-primary me-2"></i>Barang Terbaru di Katalog Publik</h5>
    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'index']) ?>" class="text-decoration-none fw-semibold small">
        Lihat Semua Katalog <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
<div class="row g-3">
    <?php foreach ($recentPublicItems as $item): ?>
        <?php
        $cardImg = 'https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=400&q=80';
        if (!empty($item->gambar_url)) {
            $cardImg = filter_var($item->gambar_url, FILTER_VALIDATE_URL)
                ? $item->gambar_url
                : $this->Url->webroot('img/' . ltrim($item->gambar_url, '/'));
        }
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom h-100 overflow-hidden">
                <div class="bg-light" style="height: 150px; overflow: hidden;">
                    <img src="<?= h($cardImg) ?>" alt="<?= h($item->nama_barang) ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=400&q=80';">
                </div>
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-light text-dark border small"><?= h($item->status ?: 'Ditemukan') ?></span>
                        <small class="text-muted">#<?= h($item->id) ?></small>
                    </div>
                    <h6 class="fw-bold text-dark mb-1"><?= h($item->nama_barang) ?></h6>
                    <small class="text-muted d-block mb-2"><i class="bi bi-geo-alt text-danger me-1"></i><?= h($item->tempat_ditemukan) ?></small>
                    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'view', $item->id]) ?>" class="btn btn-outline-primary btn-sm rounded-pill w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
