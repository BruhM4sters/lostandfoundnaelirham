<?php
/**
 * Items Index - Katalog Barang Publik & User
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Item> $items
 * @var string $q
 * @var string $status
 * @var bool $isAdmin
 * @var bool $isLoggedIn
 * @var array<string, mixed>|null $currentUser
 */
$this->assign('title', 'Katalog Barang Temuan');
$q = $q ?? '';
$status = $status ?? '';
$isAdmin = $isAdmin ?? false;
$isLoggedIn = $isLoggedIn ?? false;
$currentUser = $currentUser ?? null;
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">
            <i class="bi bi-boxes text-primary me-2"></i>Katalog Barang Temuan
        </h2>
        <p class="text-muted mb-0">Telusuri barang temuan yang diamankan atau cek laporan kehilangan terbaru.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if ($isAdmin): ?>
            <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'items']) ?>" class="btn btn-dark rounded-pill px-4 fw-semibold">
                <i class="bi bi-shield-lock text-warning me-1"></i> Kelola di Panel Admin
            </a>
        <?php endif; ?>
        <?php if ($isLoggedIn): ?>
            <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Lapor Barang Baru
            </a>
        <?php else: ?>
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Lapor Barang
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card card-custom p-3 mb-4">
    <form method="get" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" value="<?= h($q) ?>" class="form-control border-start-0" placeholder="Cari nama barang, lokasi ditemukan, atau ciri-ciri...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="Ditemukan" <?= $status === 'Ditemukan' ? 'selected' : '' ?>>Ditemukan</option>
                <option value="Dikembalikan" <?= $status === 'Dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                <option value="Hilang" <?= $status === 'Hilang' ? 'selected' : '' ?>>Hilang</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill fw-semibold">Cari Barang</button>
            <?php if ($q !== '' || $status !== ''): ?>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Visual Cards Grid -->
<div class="mb-4">
    <div class="row g-4">
        <?php foreach ($items as $item): ?>
            <?php
            $imgSrc = 'https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=500&q=80';
            if (!empty($item->gambar_url)) {
                $imgSrc = filter_var($item->gambar_url, FILTER_VALIDATE_URL)
                    ? $item->gambar_url
                    : $this->Url->webroot('img/' . ltrim($item->gambar_url, '/'));
            }

            $badgeClass = 'bg-secondary';
            $st = strtolower($item->status ?? '');
            if (str_contains($st, 'temu') || str_contains($st, 'found')) {
                $badgeClass = 'badge-status-ditemukan';
            } elseif (str_contains($st, 'kembali') || str_contains($st, 'selesai')) {
                $badgeClass = 'badge-status-dikembalikan';
            } elseif (str_contains($st, 'hilang')) {
                $badgeClass = 'badge-status-hilang';
            }

            $isOwner = $currentUser !== null && (int)$item->user_id === (int)$currentUser['id'];
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 overflow-hidden d-flex flex-column">
                    <div class="position-relative bg-light" style="height: 200px; overflow: hidden;">
                        <img src="<?= h($imgSrc) ?>"
                             alt="<?= h($item->nama_barang) ?>"
                             class="w-100 h-100"
                             style="object-fit: cover;"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=500&q=80';">
                        <span class="position-absolute top-0 end-0 m-3 badge <?= $badgeClass ?> px-3 py-2 rounded-pill shadow-sm">
                            <?= h($item->status ?: 'Tercatat') ?>
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-secondary border">#SIMBA-<?= str_pad((string)$item->id, 4, '0', STR_PAD_LEFT) ?></span>
                            <small class="text-muted"><i class="bi bi-clock me-1"></i><?= h($item->waktu_ditemukan ? (is_object($item->waktu_ditemukan) ? $item->waktu_ditemukan->format('d/m/Y') : $item->waktu_ditemukan) : '-') ?></small>
                        </div>
                        <h5 class="fw-bold text-dark mb-2"><?= h($item->nama_barang) ?></h5>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt text-danger me-1"></i> Lokasi: <strong><?= h($item->tempat_ditemukan ?: 'Tidak disebutkan') ?></strong>
                        </p>
                        <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                            <small class="text-muted text-truncate">
                                Pelapor: <?= $item->hasValue('user') ? h($item->user->nama) : 'Petugas' ?>
                            </small>
                            <div class="d-flex gap-1">
                                <?php if ($isAdmin || $isOwner): ?>
                                    <a href="<?= $this->Url->build(['action' => 'edit', $item->id]) ?>" class="btn btn-outline-warning text-dark btn-sm rounded-pill px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="<?= $this->Url->build(['action' => 'view', $item->id]) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if ($items->count() === 0): ?>
            <div class="col-12">
                <div class="card card-custom p-5 text-center">
                    <i class="bi bi-search fs-1 text-secondary opacity-50 mb-2"></i>
                    <h5 class="fw-bold text-dark">Belum ada barang ditemukan</h5>
                    <p class="text-muted mb-0">Coba ubah kata kunci pencarian atau filter status.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
    <small class="text-muted"><?= $this->Paginator->counter('Menampilkan {{current}} dari {{count}} barang') ?></small>
    <ul class="pagination pagination-sm mb-0">
        <?= $this->Paginator->first('&laquo; Pertama', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
        <?= $this->Paginator->prev('&lsaquo; Prev', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
        <?= $this->Paginator->numbers(['class' => 'page-item', 'linkClass' => 'page-link']) ?>
        <?= $this->Paginator->next('Next &rsaquo;', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
        <?= $this->Paginator->last('Terakhir &raquo;', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
    </ul>
</div>
