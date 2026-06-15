<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$tags = $tags ?? [
    ['id' => 1, 'name' => 'Pedas', 'slug' => 'pedas'],
    ['id' => 2, 'name' => 'Murah Meriah', 'slug' => 'murah-meriah'],
    ['id' => 3, 'name' => 'Legendaris', 'slug' => 'legendaris'],
    ['id' => 4, 'name' => 'Instagrammable', 'slug' => 'instagrammable'],
    ['id' => 5, 'name' => 'Porsi Besar', 'slug' => 'porsi-besar']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Kelola Tag Jajanan</h5>
  <a href="<?= site_url('admin/tags/create') ?>" class="btn btn-primary rounded-pill px-4 text-white">
    <i class="bi bi-plus-circle me-1"></i> Tambah Tag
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
        <th scope="col" style="width: 80px;">ID</th>
        <th scope="col">Nama Tag</th>
        <th scope="col">Slug</th>
        <th scope="col" class="text-end" style="width: 150px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($tags)) : ?>
        <tr>
          <td colspan="4" class="text-center py-4 text-muted">Belum ada data tag.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($tags as $tag) : ?>
          <tr>
            <td><?= $tag['id'] ?></td>
            <td><span class="badge bg-primary-light text-primary rounded-pill px-3 py-2">#<?= esc($tag['name']) ?></span></td>
            <td><code><?= esc($tag['slug']) ?></code></td>
            <td class="text-end">
              <div class="btn-group">
                <a href="<?= site_url('admin/tags/edit/' . $tag['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="<?= site_url('admin/tags/delete/' . $tag['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tag ini?')">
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

<style>
  .bg-primary-light {
      background-color: rgba(65, 84, 241, 0.1);
  }
</style>
<?= $this->endSection() ?>
