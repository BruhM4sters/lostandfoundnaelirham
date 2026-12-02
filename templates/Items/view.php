<?php
/**
 * View Item - Detail Barang
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 * @var bool $canManage
 * @var bool $isAdmin
 */
$this->assign('title', 'Detail Barang: ' . h($item->nama_barang));
$canManage = $canManage ?? false;
$isAdmin = $isAdmin ?? false;

// Tentukan link gambar (apakah external URL atau file lokal webroot/img/)
$imageUrl = '';
if (!empty($item->gambar_url)) {
    if (filter_var($item->gambar_url, FILTER_VALIDATE_URL)) {
        $imageUrl = $item->gambar_url;
    } else {
        $imageUrl = $this->Url->webroot('img/' . ltrim($item->gambar_url, '/'));
    }
}

// Badge status
$status = strtolower($item->status ?? '');
$statusClass = 'bg-secondary';
$statusIcon = 'bi-info-circle';
if (str_contains($status, 'temu') || str_contains($status, 'found')) {
    $statusClass = 'badge-status-ditemukan text-dark';
    $statusIcon = 'bi-search';
} elseif (str_contains($status, 'kembali') || str_contains($status, 'claimed') || str_contains($status, 'selesai')) {
    $statusClass = 'badge-status-dikembalikan';
    $statusIcon = 'bi-check-circle-fill';
} elseif (str_contains($status, 'hilang') || str_contains($status, 'lost')) {
    $statusClass = 'badge-status-hilang';
    $statusIcon = 'bi-exclamation-triangle-fill';
}
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= $this->Url->build('/') ?>" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="text-decoration-none">Katalog Barang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Barang #<?= h($item->id) ?></li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="fw-bold mb-0 text-dark"><?= h($item->nama_barang) ?></h2>
            <span class="text-muted small">ID Registrasi: #SIMBA-<?= str_pad((string)$item->id, 5, '0', STR_PAD_LEFT) ?></span>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
            </a>
            <?php if ($canManage): ?>
                <a href="<?= $this->Url->build(['action' => 'edit', $item->id]) ?>" class="btn btn-warning text-dark rounded-pill px-3 fw-semibold">
                    <i class="bi bi-pencil-square me-1"></i> Edit Data
                </a>
                <?= $this->Form->postLink(
                    '<i class="bi bi-trash3 me-1"></i> Hapus',
                    ['action' => 'delete', $item->id],
                    [
                        'confirm' => __('Yakin ingin menghapus barang "{0}"?', $item->nama_barang),
                        'class' => 'btn btn-outline-danger rounded-pill px-3',
                        'escape' => false,
                    ]
                ) ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Visual Image Showcase -->
    <div class="col-lg-5">
        <div class="card card-custom h-100 overflow-hidden">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <span class="fw-bold text-uppercase small text-muted">Dokumentasi Fisik</span>
                <span class="badge <?= $statusClass ?> px-3 py-2 rounded-pill fs-7">
                    <i class="bi <?= $statusIcon ?> me-1"></i> <?= h($item->status ?? 'Tersimpan') ?>
                </span>
            </div>
            <div class="card-body p-4 text-center d-flex flex-column align-items-center justify-content-center">
                <?php if (!empty($imageUrl)): ?>
                    <div class="position-relative w-100 rounded-4 overflow-hidden shadow-sm border bg-light" style="max-height: 380px;">
                        <img src="<?= h($imageUrl) ?>" 
                             alt="<?= h($item->nama_barang) ?>" 
                             class="img-fluid w-100 object-fit-cover"
                             style="max-height: 380px; object-fit: contain; background: #f8fafc;"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1584438784894-089d6a62b8fa?auto=format&fit=crop&w=600&q=80';">
                    </div>
                    <div class="mt-3 text-start w-100">
                        <small class="text-muted d-block text-truncate">
                            <i class="bi bi-link-45deg"></i> Sumber: <?= h($item->gambar_url) ?>
                        </small>
                    </div>
                <?php else: ?>
                    <div class="p-5 text-center text-muted bg-light rounded-4 w-100 border border-dashed">
                        <i class="bi bi-camera-fill display-1 text-secondary opacity-50 mb-3 d-block"></i>
                        <h6 class="fw-bold">Belum Ada Foto Terlampir</h6>
                        <p class="small text-muted mb-3">Foto fisik barang belum diunggah untuk barang ini.</p>
                        <a href="<?= $this->Url->build(['action' => 'edit', $item->id]) ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                            <i class="bi bi-upload me-1"></i> Tambahkan URL Foto
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Metadata Details -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header bg-white border-bottom pt-4 px-4 pb-3">
                <h5 class="fw-bold text-dark mb-0">Informasi & Verifikasi Penemuan</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <small class="text-muted d-block mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Tempat Ditemukan</small>
                            <span class="fw-bold text-dark fs-6"><?= h($item->tempat_ditemukan ?: 'Tidak dicantumkan') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <small class="text-muted d-block mb-1"><i class="bi bi-calendar-event-fill text-primary me-1"></i> Waktu Ditemukan</small>
                            <span class="fw-bold text-dark fs-6"><?= h($item->waktu_ditemukan ? (is_object($item->waktu_ditemukan) ? $item->waktu_ditemukan->format('d M Y, H:i') : $item->waktu_ditemukan) : 'Tidak tercatat') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <small class="text-muted d-block mb-1"><i class="bi bi-person-badge-fill text-info me-1"></i> Pelapor / Petugas Penerima</small>
                            <span class="fw-bold text-dark fs-6">
                                <?php if ($item->hasValue('user')): ?>
                                    <?= $isAdmin
                                        ? $this->Html->link($item->user->nama, ['controller' => 'Users', 'action' => 'view', $item->user->id], ['class' => 'text-decoration-none fw-bold text-primary'])
                                        : h($item->user->nama) ?>
                                <?php else: ?>
                                    <span class="text-muted">Umum / Tamu</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border">
                            <small class="text-muted d-block mb-1"><i class="bi bi-clock-history text-secondary me-1"></i> Waktu Input Sistem</small>
                            <span class="fw-bold text-dark fs-6"><?= h($item->created_at ? (is_object($item->created_at) ? $item->created_at->format('d M Y, H:i') : $item->created_at) : '-') ?></span>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-card-text me-1"></i> Deskripsi & Ciri-Ciri Khusus:</h6>
                    <div class="p-3 bg-light rounded-3 border text-secondary" style="min-height: 100px;">
                        <?= !empty($item->deskripsi) ? $this->Text->autoParagraph(h($item->deskripsi)) : '<em>Tidak ada catatan ciri khusus.</em>' ?>
                    </div>
                </div>

                <!-- Call to Action Box for Claiming / Expo Demo -->
                <div class="alert alert-primary bg-primary bg-opacity-10 border-primary border-opacity-25 rounded-3 d-flex align-items-center justify-content-between p-3 mb-0">
                    <div>
                        <strong class="text-primary d-block"><i class="bi bi-shield-check me-1"></i> Verifikasi Pengambilan Barang</strong>
                        <small class="text-secondary">Pemilik sah dapat mengklaim dengan membawa bukti identitas dan bukti kepemilikan.</small>
                    </div>
                    <a href="https://wa.me/?text=Halo,%20saya%20ingin%20mengonfirmasi%20klaim%20barang%20temuan%20SIMBA-57:%20<?= urlencode($item->nama_barang) ?>" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 text-nowrap">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Posko
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
