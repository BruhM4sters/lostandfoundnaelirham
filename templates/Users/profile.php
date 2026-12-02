<?php
/**
 * Profil Akun Saya
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var bool $isAdmin
 */
$this->assign('title', 'Profil Saya');
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1"><i class="bi bi-person-gear text-primary me-2"></i>Profil Akun Saya</h2>
                <p class="text-muted mb-0">Perbarui informasi nama, email, atau password Anda.</p>
            </div>
            <a href="<?= $this->Url->build($isAdmin ? ['controller' => 'Admin', 'action' => 'dashboard'] : ['action' => 'dashboard']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card card-custom p-4 p-md-5">
            <div class="mb-4 pb-3 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <span class="small text-muted d-block">Peran Akun</span>
                    <span class="badge <?= $isAdmin ? 'bg-dark text-warning' : 'bg-primary' ?> px-3 py-2 rounded-pill mt-1">
                        <?= $isAdmin ? 'Administrator' : 'User Biasa' ?>
                    </span>
                </div>
            </div>

            <?= $this->Form->create($user) ?>
            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Nama Lengkap</label>
                <?= $this->Form->control('nama', [
                    'label' => false,
                    'class' => 'form-control form-control-lg rounded-3',
                    'required' => true,
                ]) ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Email</label>
                <?= $this->Form->control('email', [
                    'label' => false,
                    'type' => 'email',
                    'class' => 'form-control form-control-lg rounded-3',
                    'required' => true,
                ]) ?>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-dark">Password Baru <small class="text-muted fw-normal">(Kosongkan jika tidak ingin mengganti)</small></label>
                <?= $this->Form->control('password', [
                    'label' => false,
                    'type' => 'password',
                    'value' => '',
                    'required' => false,
                    'class' => 'form-control form-control-lg rounded-3',
                    'placeholder' => 'Masukkan password baru jika ingin mengubah',
                ]) ?>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
