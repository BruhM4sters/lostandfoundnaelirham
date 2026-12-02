<?php
/**
 * Admin - Kelola Data Pengguna
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
$this->assign('title', 'Kelola Pengguna - Panel Admin');
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <span class="badge bg-dark text-warning mb-1"><i class="bi bi-shield-lock me-1"></i> MODE ADMINISTRATOR</span>
        <h2 class="fw-bold text-dark mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Kelola Data Pengguna</h2>
        <p class="text-muted mb-0">Tambah, ubah peran (Admin / User), dan kelola akun terdaftar.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'dashboard']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-person-plus-fill text-warning me-1"></i> Tambah Pengguna
        </a>
    </div>
</div>

<div class="card card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark small text-uppercase">
                <tr>
                    <th class="ps-4"><?= $this->Paginator->sort('id', 'ID') ?></th>
                    <th><?= $this->Paginator->sort('nama', 'Nama') ?></th>
                    <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                    <th><?= $this->Paginator->sort('role', 'Role') ?></th>
                    <th><?= $this->Paginator->sort('created_at', 'Terdaftar') ?></th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <?php $isRoleAdmin = strtolower((string)($user->role ?? '')) === 'admin'; ?>
                <tr>
                    <td class="ps-4 fw-bold text-muted">#<?= $this->Number->format($user->id) ?></td>
                    <td class="fw-bold text-dark"><?= h($user->nama) ?></td>
                    <td><?= h($user->email) ?></td>
                    <td>
                        <span class="badge <?= $isRoleAdmin ? 'bg-dark text-warning' : 'bg-primary bg-opacity-10 text-primary' ?> rounded-pill px-3 py-1">
                            <i class="bi <?= $isRoleAdmin ? 'bi-shield-lock-fill' : 'bi-person-fill' ?> me-1"></i>
                            <?= h(ucfirst((string)($user->role ?: 'user'))) ?>
                        </span>
                    </td>
                    <td><small class="text-muted"><?= h($user->created_at) ?></small></td>
                    <td class="text-end pe-4">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= $this->Url->build(['action' => 'view', $user->id]) ?>" class="btn btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="<?= $this->Url->build(['action' => 'edit', $user->id]) ?>" class="btn btn-outline-warning text-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?= $this->Form->postLink(
                                '<i class="bi bi-trash"></i>',
                                ['action' => 'delete', $user->id],
                                [
                                    'confirm' => __('Yakin ingin menghapus pengguna "{0}"?', $user->nama),
                                    'class' => 'btn btn-outline-danger',
                                    'escape' => false,
                                    'title' => 'Hapus',
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted"><?= $this->Paginator->counter('Menampilkan {{current}} dari {{count}} pengguna') ?></small>
        <ul class="pagination pagination-sm mb-0">
            <?= $this->Paginator->first('&laquo; Pertama', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->prev('&lsaquo; Prev', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->numbers(['class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->next('Next &rsaquo;', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->last('Terakhir &raquo;', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
        </ul>
    </div>
</div>
