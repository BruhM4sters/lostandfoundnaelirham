<?php
/**
 * Edit Item - Professional Form with Live Image Preview & File Upload
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var bool $isAdmin
 * @var array<string, mixed>|null $currentUser
 */
$this->assign('title', 'Perbarui Data Barang: ' . h($item->nama_barang));
$isAdmin = $isAdmin ?? false;
$currentUser = $currentUser ?? null;

// Gambar awal jika ada
$initialImage = '';
if (!empty($item->gambar_url)) {
    if (filter_var($item->gambar_url, FILTER_VALIDATE_URL)) {
        $initialImage = $item->gambar_url;
    } else {
        $initialImage = $this->Url->webroot('img/' . ltrim($item->gambar_url, '/'));
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Perbarui Data Barang
                </h2>
                <p class="text-muted mb-0">ID: #SIMBA-<?= str_pad((string)$item->id, 5, '0', STR_PAD_LEFT) ?> &bull; <?= h($item->nama_barang) ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= $this->Url->build(['action' => 'view', $item->id]) ?>" class="btn btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-eye me-1"></i> Lihat
                </a>
                <?= $this->Form->postLink(
                    '<i class="bi bi-trash3 me-1"></i> Hapus',
                    ['action' => 'delete', $item->id],
                    [
                        'confirm' => __('Yakin ingin menghapus # {0}?', $item->id),
                        'class' => 'btn btn-outline-danger rounded-pill px-3',
                        'escape' => false
                    ]
                ) ?>
            </div>
        </div>

        <div class="card card-custom p-4 p-md-5">
            <?= $this->Form->create($item, ['type' => 'file']) ?>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Pelapor / Pencatat</label>
                    <?php if ($isAdmin): ?>
                        <?= $this->Form->control('user_id', [
                            'options' => $users,
                            'label' => false,
                            'class' => 'form-select form-select-lg rounded-3',
                        ]) ?>
                    <?php else: ?>
                        <input type="text" class="form-control form-control-lg rounded-3 bg-light" value="<?= h($currentUser['nama'] ?? 'User') ?>" readonly>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Status Barang</label>
                    <?= $this->Form->control('status', [
                        'type' => 'select',
                        'options' => [
                            'Ditemukan' => 'Ditemukan (Tersimpan di Posko)',
                            'Dikembalikan' => 'Dikembalikan ke Pemilik',
                            'Hilang' => 'Laporan Barang Hilang'
                        ],
                        'label' => false,
                        'class' => 'form-select form-select-lg rounded-3'
                    ]) ?>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold text-dark">Nama Barang <span class="text-danger">*</span></label>
                    <?= $this->Form->control('nama_barang', [
                        'label' => false,
                        'class' => 'form-control form-control-lg rounded-3',
                        'required' => true
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Lokasi / Tempat Ditemukan <span class="text-danger">*</span></label>
                    <?= $this->Form->control('tempat_ditemukan', [
                        'label' => false,
                        'class' => 'form-control rounded-3',
                        'required' => true
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Waktu Ditemukan</label>
                    <?= $this->Form->control('waktu_ditemukan', [
                        'label' => false,
                        'class' => 'form-control rounded-3',
                        'type' => 'datetime-local'
                    ]) ?>
                </div>

                <!-- Bagian Upload & Preview Foto Barang -->
                <div class="col-12">
                    <div class="p-3 bg-light rounded-4 border">
                        <label class="form-label fw-bold text-dark d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-image text-warning fs-5"></i>
                            Ganti / Perbarui Foto Barang
                        </label>
                        
                        <div class="row align-items-center g-3">
                            <div class="col-md-7">
                                <label class="form-label small text-muted mb-1">Unggah Foto Baru dari Komputer/HP:</label>
                                <input type="file" name="gambar_file" id="gambarFileInput" class="form-control rounded-3 mb-2" accept="image/*">
                                
                                <div class="text-center my-1 small text-muted fw-semibold">&mdash; ATAU &mdash;</div>

                                <label class="form-label small text-muted mb-1">Atur Ulang URL Gambar:</label>
                                <?= $this->Form->control('gambar_url', [
                                    'label' => false,
                                    'id' => 'gambarUrlInput',
                                    'class' => 'form-control rounded-3'
                                ]) ?>
                            </div>

                            <div class="col-md-5 text-center">
                                <span class="small text-muted d-block mb-1">Pratinjau Foto:</span>
                                <div id="previewContainer" class="border rounded-3 bg-white d-flex align-items-center justify-content-center overflow-hidden mx-auto shadow-sm" style="width: 100%; height: 160px;">
                                    <img id="imagePreview" src="<?= h($initialImage) ?>" alt="Pratinjau Gambar" class="img-fluid w-100 h-100" style="object-fit: contain; <?= empty($initialImage) ? 'display: none;' : '' ?>">
                                    <div id="previewPlaceholder" class="text-muted small p-2" style="<?= !empty($initialImage) ? 'display: none;' : '' ?>">
                                        <i class="bi bi-camera fs-2 d-block text-secondary opacity-50 mb-1"></i>
                                        Belum ada foto
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold text-dark">Deskripsi & Ciri-Ciri Khusus</label>
                    <?= $this->Form->control('deskripsi', [
                        'type' => 'textarea',
                        'rows' => 3,
                        'label' => false,
                        'class' => 'form-control rounded-3'
                    ]) ?>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                <a href="<?= $this->Url->build(['action' => 'view', $item->id]) ?>" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold text-dark shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Perbarui Data
                </button>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('gambarFileInput');
    const urlInput = document.getElementById('gambarUrlInput');
    const previewImg = document.getElementById('imagePreview');
    const placeholder = document.getElementById('previewPlaceholder');

    function showImage(src) {
        if (src) {
            previewImg.src = src;
            previewImg.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            previewImg.style.display = 'none';
            placeholder.style.display = 'block';
        }
    }

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    showImage(evt.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (urlInput) {
        urlInput.addEventListener('input', function() {
            if (urlInput.value.trim().startsWith('http')) {
                showImage(urlInput.value.trim());
            }
        });
    }
});
</script>
