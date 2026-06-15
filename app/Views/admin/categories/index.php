<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$categories = $categories ?? [
    ['id' => 1, 'name' => 'Makanan Berat', 'slug' => 'makanan-berat', 'description' => 'Menu makanan utama porsi kenyang seperti nasi, mie, bakso, dll.'],
    ['id' => 2, 'name' => 'Jajanan & Cemilan', 'slug' => 'jajanan-cemilan', 'description' => 'Cemilan ringan, jajanan pasar, martabak, gorengan, dll.'],
    ['id' => 3, 'name' => 'Minuman & Kopi', 'slug' => 'minuman-kopi', 'description' => 'Aneka minuman dingin, jus, teh, kopi susu, espresso, dll.']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Kelola Kategori Kuliner</h5>
  <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary rounded-pill px-4 text-white">
    <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
  </a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th scope="col" style="width: 60px;">ID</th>
        <th scope="col">Nama Kategori</th>
        <th scope="col">Slug</th>
        <th scope="col">Deskripsi</th>
        <th scope="col" class="text-end" style="width: 150px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($categories)) : ?>
        <tr>
          <td colspan="5" class="text-center py-4 text-muted">Belum ada data kategori.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($categories as $cat) : ?>
          <tr>
            <td><?= $cat['id'] ?></td>
            <td><strong class="text-dark"><?= esc($cat['name']) ?></strong></td>
            <td><code><?= esc($cat['slug']) ?></code></td>
            <td><span class="text-muted small"><?= esc($cat['description']) ?></span></td>
            <td class="text-end">
              <div class="btn-group">
                <a href="<?= site_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua kuliner di bawah kategori ini mungkin akan terpengaruh.')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="_method" value="DELETE">
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
    </table>
</div>

<div class="mt-4">
  <?= $pager->links('default', 'bootstrap') ?>
</div>
<?= $this->endSection() ?>
