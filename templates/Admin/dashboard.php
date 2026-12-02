<?php
/**
 * Halaman Khusus Administrator - Dashboard Panel Admin
 * @var \App\View\AppView $this
 * @var array<string, mixed> $currentUser
 * @var int $totalItems
 * @var int $foundCount
 * @var int $returnedCount
 * @var int $lostCount
 * @var int $totalUsers
 * @var int $adminCount
 * @var iterable<\App\Model\Entity\Item> $recentItems
 * @var iterable<\App\Model\Entity\User> $recentUsers
 */
$this->assign('title', 'Dashboard Administrator');
?>

<!-- Admin Header Banner -->
<div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #334155 100%); border-left: 6px solid #f59e0b;">
    <div class="row align-items-center gy-3">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-shield-lock-fill me-1"></i> ADMINISTRATOR CONTROL PANEL
            </span>
            <h2 class="fw-bold mb-1">Selamat Datang, <?= h($currentUser['nama'] ?? 'Admin') ?></h2>
            <p class="text-white-50 mb-0">Anda masuk dengan hak akses penuh untuk memverifikasi status barang, mengelola inventaris, dan mengatur akun pengguna.</p>
        </div>
        <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
            <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'items']) ?>" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                <i class="bi bi-boxes me-1"></i> Kelola Barang
            </a>
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>" class="btn btn-outline-light rounded-pill px-4">
                <i class="bi bi-people me-1"></i> Kelola User
            </a>
        </div>
    </div>
</div>

<!-- Admin Statistics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Total Barang</span>
                    <h2 class="fw-bold text-dark mb-0 mt-1"><?= $totalItems ?></h2>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="bi bi-archive-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Siap Diklaim</span>
                    <h2 class="fw-bold text-warning mb-0 mt-1"><?= $foundCount ?></h2>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                    <i class="bi bi-search fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Dikembalikan</span>
                    <h2 class="fw-bold text-success mb-0 mt-1"><?= $returnedCount ?></h2>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-custom p-3 border-0 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Total Pengguna</span>
                    <h2 class="fw-bold text-info mb-0 mt-1"><?= $totalUsers ?></h2>
                    <small class="text-muted"><?= $adminCount ?> Admin</small>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Latest Items Management Table -->
    <div class="col-lg-8">
        <div class="card card-custom overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clipboard-check text-primary me-2"></i>Antrean Verifikasi &amp; Barang Terbaru</h5>
                <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'items']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-secondary">
                        <tr>
                            <th class="ps-4">Barang</th>
                            <th>Pelapor</th>
                            <th>Status Cepat</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentItems as $item): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= h($item->nama_barang) ?></div>
                                <small class="text-muted"><i class="bi bi-geo-alt text-danger me-1"></i><?= h($item->tempat_ditemukan) ?></small>
                            </td>
                            <td>
                                <span class="small fw-semibold"><?= $item->hasValue('user') ? h($item->user->nama) : '-' ?></span>
                            </td>
                            <td>
                                <?= $this->Form->create(null, ['url' => ['controller' => 'Admin', 'action' => 'updateStatus', $item->id], 'class' => 'd-inline']) ?>
                                <select name="status" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()" style="min-width: 140px;">
                                    <option value="Ditemukan" <?= $item->status === 'Ditemukan' ? 'selected' : '' ?>>Ditemukan</option>
                                    <option value="Dikembalikan" <?= $item->status === 'Dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                                    <option value="Hilang" <?= $item->status === 'Hilang' ? 'selected' : '' ?>>Hilang</option>
                                </select>
                                <?= $this->Form->end() ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'view', $item->id]) ?>" class="btn btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'edit', $item->id]) ?>" class="btn btn-outline-warning text-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if ($recentItems->count() === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data barang tercatat.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Registered Users Summary -->
    <div class="col-lg-4">
        <div class="card card-custom overflow-hidden h-100">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-lines-fill text-warning me-2"></i>Pengguna Terbaru</h5>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'add']) ?>" class="btn btn-sm btn-dark rounded-pill px-3">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($recentUsers as $usr): ?>
                <div class="list-group-item px-4 py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold text-dark"><?= h($usr->nama) ?></div>
                        <small class="text-muted"><?= h($usr->email) ?></small>
                    </div>
                    <span class="badge <?= strtolower((string)($usr->role ?? '')) === 'admin' ? 'bg-dark text-warning' : 'bg-primary bg-opacity-10 text-primary' ?> rounded-pill px-3">
                        <?= h(ucfirst((string)($usr->role ?: 'user'))) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="card-footer bg-white text-center py-3">
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>" class="text-decoration-none fw-semibold small">
                    Kelola Semua Pengguna <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
