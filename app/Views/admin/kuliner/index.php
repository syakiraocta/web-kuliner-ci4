<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$kuliners = $kuliners ?? [
    [
        'id' => 1,
        'name' => 'Bakso Mercon Pak Joko',
        'address' => 'Jl. Pleburan Tengah No.15, Semarang',
        'category_name' => 'Makanan Berat',
        'contributor_name' => 'budi_santoso',
        'status' => 'approved',
        'is_permanently_closed' => 0,
        'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150&auto=format&fit=crop'
    ],
    [
        'id' => 2,
        'name' => 'Kopi Susu Gula Aren Senja',
        'address' => 'Jl. Hayam Wuruk No.42, Semarang',
        'category_name' => 'Minuman & Kopi',
        'contributor_name' => 'budi_santoso',
        'status' => 'pending',
        'is_permanently_closed' => 0,
        'foto' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=150&auto=format&fit=crop'
    ],
    [
        'id' => 3,
        'name' => 'Martabak Manis Pandan Keju',
        'address' => 'Jl. Singosari Raya No.9, Semarang',
        'category_name' => 'Jajanan & Cemilan',
        'contributor_name' => 'lisa_widjaja',
        'status' => 'rejected',
        'is_permanently_closed' => 0,
        'foto' => 'https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=150&auto=format&fit=crop'
    ]
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Kelola Semua Kuliner</h5>
  <a href="<?= site_url('admin/kuliner/create') ?>" class="btn btn-primary rounded-pill px-4 text-white">
    <i class="bi bi-plus-circle me-1"></i> Tambah Kuliner Baru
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
        <th scope="col" style="width: 80px;">Foto</th>
        <th scope="col">Nama Tempat</th>
        <th scope="col">Kategori</th>
        <th scope="col">Kontributor</th>
        <th scope="col">Status</th>
        <th scope="col" class="text-end" style="width: 220px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($kuliners)) : ?>
        <tr>
          <td colspan="6" class="text-center py-4 text-muted">Belum ada data tempat kuliner.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($kuliners as $k) : ?>
          <tr>
            <td>
              <img src="<?= $k['foto'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150&auto=format&fit=crop' ?>" class="rounded-3" alt="<?= esc($k['name']) ?>" style="width: 60px; height: 60px; object-fit: cover;">
            </td>
            <td>
              <span class="fw-bold text-dark d-block"><?= esc($k['name']) ?></span>
              <span class="text-muted small text-truncate d-inline-block" style="max-width: 200px;"><?= esc($k['address']) ?></span>
              <?php if ($k['is_permanently_closed']) : ?>
                <span class="badge bg-danger rounded-pill d-block mt-1" style="font-size: 0.65rem; width: fit-content;">Tutup Permanen</span>
              <?php endif; ?>
            </td>
            <td><?= esc($k['category_name']) ?></td>
            <td>
              <span class="badge bg-light text-secondary"><?= esc($k['contributor_name'] ?? 'Admin') ?></span>
            </td>
            <td>
              <span class="badge bg-<?php 
                if ($k['status'] == 'approved') echo 'success';
                elseif ($k['status'] == 'pending') echo 'warning';
                else echo 'danger';
              ?> text-white rounded-pill text-capitalize">
                <?= esc($k['status']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="btn-group" role="group">
                <a href="<?= site_url('pengunjung/kuliner/detail/' . $k['id']) ?>" class="btn btn-sm btn-outline-info" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= site_url('admin/kuliner/edit/' . $k['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                
                <?php if ($k['status'] == 'pending') : ?>
                  <a href="<?= site_url('admin/kuliner/moderation/' . $k['id']) ?>" class="btn btn-sm btn-outline-warning" title="Moderasi">
                    <i class="bi bi-shield-check"></i>
                  </a>
                <?php endif; ?>

                <form action="<?= site_url('admin/kuliner/delete/' . $k['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tempat kuliner ini?')">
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
