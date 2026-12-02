<?php
/**
 * Admin - Manajemen Seluruh Barang
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Item> $items
 * @var string $q
 * @var string $status
 */
$this->assign('title', 'Kelola Barang - Panel Admin');
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <span class="badge bg-dark text-warning mb-1"><i class="bi bi-shield-lock me-1"></i> MODE ADMINISTRATOR</span>
        <h2 class="fw-bold text-dark mb-1">Manajemen Inventaris Barang</h2>
        <p class="text-muted mb-0">Kelola seluruh laporan barang temuan dan barang hilang dari semua pengguna.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= $this->Url->build(['action' => 'dashboard']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Dashboard Admin
        </a>
        <a href="<?= $this->Url->build(['controller' => 'Items', 'action' => 'add']) ?>" class="btn btn-warning text-dark fw-bold rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </a>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card card-custom p-3 mb-4">
    <form method="get" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" value="<?= h($q) ?>" class="form-control border-start-0" placeholder="Cari nama barang, lokasi, atau deskripsi...">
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
            <button type="submit" class="btn btn-dark flex-grow-1 rounded-pill">Filter</button>
            <?php if ($q !== '' || $status !== ''): ?>
                <a href="<?= $this->Url->build(['action' => 'items']) ?>" class="btn btn-outline-secondary rounded-pill">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Full Admin Items Table -->
<div class="card card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark small text-uppercase">
                <tr>
                    <th class="ps-4" style="width: 75px;">Foto</th>
                    <th><?= $this->Paginator->sort('nama_barang', 'Nama Barang') ?></th>
                    <th><?= $this->Paginator->sort('tempat_ditemukan', 'Lokasi') ?></th>
                    <th><?= $this->Paginator->sort('waktu_ditemukan', 'Waktu') ?></th>
                    <th>Pelapor</th>
                    <th>Ubah Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <?php
                $tableImg = 'https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=100&q=80';
                if (!empty($item->gambar_url)) {
                    $tableImg = filter_var($item->gambar_url, FILTER_VALIDATE_URL)
                        ? $item->gambar_url
                        : $this->Url->webroot('img/' . ltrim($item->gambar_url, '/'));
                }
                ?>
                <tr>
                    <td class="ps-4">
                        <img src="<?= h($tableImg) ?>"
                             alt="<?= h($item->nama_barang) ?>"
                             class="rounded-3 border"
                             style="width: 48px; height: 48px; object-fit: cover;"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=100&q=80';">
                    </td>
                    <td>
                        <div class="fw-bold text-dark"><?= h($item->nama_barang) ?></div>
                        <small class="text-muted">#SIMBA-<?= str_pad((string)$item->id, 4, '0', STR_PAD_LEFT) ?></small>
                    </td>
                    <td><i class="bi bi-geo-alt text-danger me-1"></i><?= h($item->tempat_ditemukan ?: '-') ?></td>
                    <td><small><?= h($item->waktu_ditemukan ? (is_object($item->waktu_ditemukan) ? $item->waktu_ditemukan->format('d M Y, H:i') : $item->waktu_ditemukan) : '-') ?></small></td>
                    <td>
                        <?= $item->hasValue('user')
                            ? $this->Html->link($item->user->nama, ['controller' => 'Users', 'action' => 'view', $item->user->id], ['class' => 'text-decoration-none fw-semibold'])
                            : '<span class="text-muted">-</span>' ?>
                    </td>
                    <td>
                        <?= $this->Form->create(null, ['url' => ['action' => 'updateStatus', $item->id], 'class' => 'd-inline']) ?>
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
                            <?= $this->Form->postLink(
                                '<i class="bi bi-trash"></i>',
                                ['controller' => 'Items', 'action' => 'delete', $item->id],
                                [
                                    'confirm' => __('Hapus barang "{0}"?', $item->nama_barang),
                                    'class' => 'btn btn-outline-danger',
                                    'escape' => false,
                                    'title' => 'Hapus',
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if ($items->count() === 0): ?>
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">Tidak ada barang yang cocok dengan pencarian Anda.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-top py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted"><?= $this->Paginator->counter('Menampilkan {{current}} dari {{count}} barang') ?></small>
        <ul class="pagination pagination-sm mb-0">
            <?= $this->Paginator->first('&laquo; Pertama', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->prev('&lsaquo; Prev', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->numbers(['class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->next('Next &rsaquo;', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
            <?= $this->Paginator->last('Terakhir &raquo;', ['escape' => false, 'class' => 'page-item', 'linkClass' => 'page-link']) ?>
        </ul>
    </div>
</div>
