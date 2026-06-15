<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <h5 class="card-title p-0 mb-4 text-primary fw-bold"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Kategori Baru</h5>

    <?php if (session()->getFlashdata('errors')) : ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $error) : ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/categories/store') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label for="name" class="form-label fw-semibold text-dark">Nama Kategori</label>
        <input type="text" class="form-control rounded-3" id="name" name="name" required placeholder="Contoh: Makanan Berat">
      </div>

      <div class="mb-3">
        <label for="description" class="form-label fw-semibold text-dark">Deskripsi</label>
        <textarea class="form-control rounded-3" id="description" name="description" rows="4" placeholder="Jelaskan jenis kuliner yang tergolong dalam kategori ini..."></textarea>
      </div>

      <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4">
        <a href="<?= site_url('admin/categories') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-primary rounded-pill px-4 text-white">Simpan Kategori</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
