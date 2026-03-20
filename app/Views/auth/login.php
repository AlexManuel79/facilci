<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-primary text-white"><h5 class="mb-0">Iniciar sesión</h5></div>
            <div class="card-body">
                <?php if (! empty($error)): ?>
                    <div class="alert alert-danger"><?= esc($error) ?></div>
                <?php endif; ?>
                <form method="post" action="/login">
                    <?= csrf_field() ?>
                    <input type="hidden" name="next" value="<?= esc($next ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Entrar</button>
                </form>
                <p class="mt-3 text-muted mb-0">Usuario inicial: <strong>alex</strong> / <strong>s3cr3t4</strong></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
