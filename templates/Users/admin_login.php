<?php
/**
 * Portal Login Khusus Administrator
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Login Administrator');
?>

<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="card card-custom overflow-hidden border-0 shadow-lg">
            <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 3px solid #f59e0b;">
                <div class="bg-warning bg-opacity-25 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-shield-lock-fill fs-1"></i>
                </div>
                <h3 class="fw-bold mb-1">Portal Login Admin</h3>
                <p class="text-white-50 small mb-0">Akses khusus Administrator untuk verifikasi barang &amp; manajemen pengguna</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'adminLogin']]) ?>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Email Administrator</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person-badge text-dark"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="admin@email.com" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Password</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-dark"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password admin" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill fw-bold shadow-sm mb-3">
                    <i class="bi bi-shield-check text-warning me-2"></i>Masuk ke Panel Admin
                </button>

                <?= $this->Form->end() ?>

                <div class="text-center pt-3 border-top">
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-person me-1"></i> Masuk sebagai User Biasa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
