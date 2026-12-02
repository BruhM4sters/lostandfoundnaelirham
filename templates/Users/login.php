<?php
/**
 * Portal Login Khusus User
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Login User');
?>

<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="card card-custom overflow-hidden border-0 shadow-lg">
            <div class="bg-primary text-white p-4 text-center">
                <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-person-circle fs-1"></i>
                </div>
                <h3 class="fw-bold mb-1">Portal Login User</h3>
                <p class="text-white-50 small mb-0">Masuk untuk melaporkan barang temuan/hilang &amp; memantau status klaim Anda</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'login']]) ?>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Email</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Password</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-key text-primary"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai User
                </button>

                <?= $this->Form->end() ?>

                <div class="text-center pt-3 border-top">
                    <p class="small text-muted mb-2">
                        Belum punya akun?
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>" class="fw-bold text-primary text-decoration-none">Daftar Akun User</a>
                    </p>
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'adminLogin']) ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3 mt-1">
                        <i class="bi bi-shield-lock me-1"></i> Masuk ke Portal Login Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
