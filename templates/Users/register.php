<?php
/**
 * Registrasi Akun User Baru
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Daftar Akun User');
?>

<div class="row justify-content-center py-4">
    <div class="col-md-8 col-lg-5">
        <div class="card card-custom overflow-hidden border-0 shadow-lg">
            <div class="bg-primary text-white p-4 text-center">
                <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-person-plus-fill fs-2"></i>
                </div>
                <h3 class="fw-bold mb-1">Buat Akun User</h3>
                <p class="text-white-50 small mb-0">Daftar gratis untuk melaporkan atau mencari barang temuan</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <?= $this->Form->create($user) ?>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                    <?= $this->Form->control('nama', [
                        'label' => false,
                        'class' => 'form-control form-control-lg rounded-3',
                        'placeholder' => 'Nama lengkap Anda',
                        'required' => true,
                    ]) ?>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Alamat Email <span class="text-danger">*</span></label>
                    <?= $this->Form->control('email', [
                        'label' => false,
                        'type' => 'email',
                        'class' => 'form-control form-control-lg rounded-3',
                        'placeholder' => 'nama@email.com',
                        'required' => true,
                    ]) ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Password <span class="text-danger">*</span></label>
                    <?= $this->Form->control('password', [
                        'label' => false,
                        'type' => 'password',
                        'class' => 'form-control form-control-lg rounded-3',
                        'placeholder' => 'Minimal 6 karakter',
                        'required' => true,
                    ]) ?>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm mb-3">
                    <i class="bi bi-check-circle me-2"></i>Daftar Sekarang
                </button>

                <?= $this->Form->end() ?>

                <div class="text-center pt-3 border-top">
                    <p class="small text-muted mb-0">
                        Sudah punya akun?
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="fw-bold text-primary text-decoration-none">Login User di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
