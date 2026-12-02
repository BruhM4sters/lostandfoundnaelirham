<?php
/**
 * Admin - Detail Pengguna
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Detail Pengguna: ' . h($user->nama));
$isRoleAdmin = strtolower((string)($user->role ?? '')) === 'admin';
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1"><?= h($user->nama) ?></h2>
        <span class="badge <?= $isRoleAdmin ? 'bg-dark text-warning' : 'bg-primary' ?> rounded-pill px-3">
            <?= $isRoleAdmin ? 'Administrator' : 'User Biasa' ?>
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Daftar Pengguna
        </a>
        <a href="<?= $this->Url->build(['action' => 'edit', $user->id]) ?>" class="btn btn-warning text-dark rounded-pill px-3 fw-semibold">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    </div>
</div>

<div class="card card-custom p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <small class="text-muted d-block">Email</small>
            <strong><?= h($user->email) ?></strong>
        </div>
        <div class="col-md-4">
            <small class="text-muted d-block">Role</small>
            <strong><?= h(ucfirst((string)($user->role ?: 'user'))) ?></strong>
        </div>
        <div class="col-md-4">
            <small class="text-muted d-block">Terdaftar Sejak</small>
            <strong><?= h($user->created_at) ?></strong>
        </div>
    </div>
</div>

<div class="card card-custom overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0">Barang yang Dilaporkan Oleh <?= h($user->nama) ?></h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th class="ps-4">Nama Barang</th>
                    <th>Tempat Ditemukan</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($user->items)): ?>
                    <?php foreach ($user->items as $item): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?= h($item->nama_barang) ?></td>
                        <td><?= h($item->tempat_ditemukan) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= h($item->status ?: '-') ?></span></td>
                        <td class="text-end pe-4">
                            <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'view', $item->id]) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada laporan barang dari pengguna ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
