<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$t = $tag ?? [
    'id' => 1,
    'name' => 'Pedas'
];
?>

<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <h5 class="card-title p-0 mb-4 text-primary fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Tag</h5>

    <?php if (session()->getFlashdata('errors')) : ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $error) : ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/tags/update/' . $t['id']) ?>" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PUT">

      <div class="mb-3">
        <label for="name" class="form-label fw-semibold text-dark">Nama Tag</label>
        <input type="text" class="form-control rounded-3" id="name" name="name" required value="<?= esc($t['name']) ?>">
      </div>

      <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4">
        <a href="<?= site_url('admin/tags') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-primary rounded-pill px-4 text-white">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
