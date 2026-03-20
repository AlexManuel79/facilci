<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="alert alert-danger">
    <h4 class="alert-heading">Permisos insuficientes</h4>
    <p class="mb-0"><?= esc($message ?? 'No tienes permisos para acceder a esta sección.') ?></p>
</div>
<?= $this->endSection() ?>
