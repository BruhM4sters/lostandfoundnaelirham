<?php
/**
 * Add Item - Professional Form with Live Image Preview & File Upload
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var bool $isAdmin
 * @var array<string, mixed>|null $currentUser
 */
$this->assign('title', 'Lapor Barang Temuan Baru');
$isAdmin = $isAdmin ?? false;
$currentUser = $currentUser ?? null;
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">
                    <i class="bi bi-plus-circle-fill text-primary me-2"></i>Registrasi Barang Temuan
                </h2>
                <p class="text-muted mb-0">Catat detail dan dokumentasi foto barang temuan.</p>
            </div>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Batal
            </a>
        </div>

        <div class="card card-custom p-4 p-md-5">
            <?= $this->Form->create($item, ['type' => 'file', 'class' => 'needs-validation']) ?>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Pelapor / Pencatat</label>
                    <?php if ($isAdmin): ?>
                        <?= $this->Form->control('user_id', [
                            'options' => $users,
                            'default' => $currentUser['id'] ?? null,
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
                        'default' => 'Ditemukan',
                        'label' => false,
                        'class' => 'form-select form-select-lg rounded-3'
                    ]) ?>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold text-dark">Nama Barang <span class="text-danger">*</span></label>
                    <?= $this->Form->control('nama_barang', [
                        'label' => false,
                        'class' => 'form-control form-control-lg rounded-3',
                        'placeholder' => 'Contoh: Dompet Kulit Coklat, Kunci Kontak Motor, Laptop...',
                        'required' => true
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Lokasi / Tempat Ditemukan <span class="text-danger">*</span></label>
                    <?= $this->Form->control('tempat_ditemukan', [
                        'label' => false,
                        'class' => 'form-control rounded-3',
                        'placeholder' => 'Contoh: Lobby Utama, Kantin, Parkir Timur...',
                        'required' => true
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Waktu Ditemukan</label>
                    <?= $this->Form->control('waktu_ditemukan', [
                        'label' => false,
                        'class' => 'form-control rounded-3',
                        'type' => 'datetime-local',
                        'default' => date('Y-m-d\TH:i')
                    ]) ?>
                </div>

                <!-- Bagian Upload & Preview Foto Barang -->
                <div class="col-12">
                    <div class="p-3 bg-light rounded-4 border">
                        <label class="form-label fw-bold text-dark d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-image text-primary fs-5"></i>
                            Foto / Gambar Barang
                        </label>
                        
                        <div class="row align-items-center g-3">
                            <div class="col-md-7">
                                <label class="form-label small text-muted mb-1">Pilih File dari Komputer/HP:</label>
                                <input type="file" name="gambar_file" id="gambarFileInput" class="form-control rounded-3 mb-2" accept="image/*">
                                
                                <div class="text-center my-1 small text-muted fw-semibold">&mdash; ATAU &mdash;</div>

                                <label class="form-label small text-muted mb-1">Gunakan URL Gambar Web:</label>
                                <?= $this->Form->control('gambar_url', [
                                    'label' => false,
                                    'id' => 'gambarUrlInput',
                                    'class' => 'form-control rounded-3',
                                    'placeholder' => 'https://... atau nama_file.jpg'
                                ]) ?>
                            </div>

                            <div class="col-md-5 text-center">
                                <span class="small text-muted d-block mb-1">Pratinjau Foto:</span>
                                <div id="previewContainer" class="border rounded-3 bg-white d-flex align-items-center justify-content-center overflow-hidden mx-auto shadow-sm" style="width: 100%; height: 160px;">
                                    <img id="imagePreview" src="" alt="Pratinjau Gambar" class="img-fluid w-100 h-100" style="object-fit: contain; display: none;">
                                    <div id="previewPlaceholder" class="text-muted small p-2">
                                        <i class="bi bi-camera fs-2 d-block text-secondary opacity-50 mb-1"></i>
                                        Foto akan muncul di sini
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
                        'class' => 'form-control rounded-3',
                        'placeholder' => 'Jelaskan warna, tanda khusus, nomor seri, atau isi di dalam barang...'
                    ]) ?>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Data Barang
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

    // Live preview saat upload file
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

    // Live preview saat ketik URL
    if (urlInput) {
        urlInput.addEventListener('input', function() {
            if (urlInput.value.trim().startsWith('http')) {
                showImage(urlInput.value.trim());
            }
        });
    }
});
</script>
