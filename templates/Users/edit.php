<?php
/**
 * Admin - Edit Pengguna
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Edit Pengguna: ' . h($user->nama));
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Pengguna</h2>
                <p class="text-muted mb-0"><?= h($user->nama) ?> (<?= h($user->email) ?>)</p>
            </div>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card card-custom p-4 p-md-5">
            <?= $this->Form->create($user) ?>
            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                <?= $this->Form->control('nama', ['label' => false, 'class' => 'form-control form-control-lg rounded-3', 'required' => true]) ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Email <span class="text-danger">*</span></label>
                <?= $this->Form->control('email', ['label' => false, 'type' => 'email', 'class' => 'form-control form-control-lg rounded-3', 'required' => true]) ?>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Password Baru <small class="text-muted fw-normal">(Kosongkan jika tidak diganti)</small></label>
                <?= $this->Form->control('password', [
                    'label' => false,
                    'type' => 'password',
                    'value' => '',
                    'required' => false,
                    'class' => 'form-control form-control-lg rounded-3',
                    'placeholder' => 'Kosongkan jika tetap pakai password lama',
                ]) ?>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold text-dark">Role / Hak Akses</label>
                <?= $this->Form->control('role', [
                    'type' => 'select',
                    'options' => [
                        'user' => 'User (Pengguna Biasa)',
                        'admin' => 'Admin (Administrator)',
                    ],
                    'label' => false,
                    'class' => 'form-select form-select-lg rounded-3',
                ]) ?>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-warning text-dark rounded-pill px-5 fw-bold">Perbarui Data</button>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
