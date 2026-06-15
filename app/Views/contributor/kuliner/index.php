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
        'average_rating' => 4.8,
        'review_count' => 24,
        'status' => 'approved',
        'is_permanently_closed' => 0,
        'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150&auto=format&fit=crop'
    ],
    [
        'id' => 2,
        'name' => 'Kopi Susu Gula Aren Senja',
        'address' => 'Jl. Hayam Wuruk No.42, Semarang',
        'category_name' => 'Minuman & Kopi',
        'average_rating' => 4.5,
        'review_count' => 15,
        'status' => 'pending',
        'is_permanently_closed' => 0,
        'foto' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=150&auto=format&fit=crop'
    ],
    [
        'id' => 3,
        'name' => 'Martabak Manis Pandan Keju',
        'address' => 'Jl. Singosari Raya No.9, Semarang',
        'category_name' => 'Jajanan & Cemilan',
        'average_rating' => 0.0,
        'review_count' => 0,
        'status' => 'rejected',
        'is_permanently_closed' => 0,
        'foto' => 'https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=150&auto=format&fit=crop'
    ]
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Kelola Kuliner Saya</h5>
  <a href="<?= site_url('contributor/kuliner/create') ?>" class="btn btn-primary rounded-pill px-4 text-white">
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
        <th scope="col">Alamat</th>
        <th scope="col" style="width: 100px;">Status</th>
        <th scope="col" style="width: 100px;">Rating</th>
        <th scope="col" class="text-end" style="width: 200px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($kuliners)) : ?>
        <tr>
          <td colspan="7" class="text-center py-4 text-muted">Belum ada data kuliner. Silakan tambah kuliner baru.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($kuliners as $k) : ?>
          <tr>
            <td>
              <img src="<?= $k['foto'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150&auto=format&fit=crop' ?>" class="rounded-3" alt="<?= esc($k['name']) ?>" style="width: 60px; height: 60px; object-fit: cover;">
            </td>
            <td>
              <span class="fw-bold text-dark d-block"><?= esc($k['name']) ?></span>
              <?php if ($k['is_permanently_closed']) : ?>
                <span class="badge bg-danger rounded-pill" style="font-size: 0.65rem;">Tutup Permanen</span>
              <?php endif; ?>
            </td>
            <td><?= esc($k['category_name']) ?></td>
            <td>
              <span class="text-muted small text-truncate d-inline-block" style="max-width: 250px;"><?= esc($k['address']) ?></span>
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
            <td>
              <?php if ($k['average_rating'] > 0) : ?>
                <span class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i><?= number_format($k['average_rating'], 1) ?></span>
                <span class="text-muted d-block" style="font-size: 0.7rem;"><?= $k['review_count'] ?> review</span>
              <?php else : ?>
                <span class="text-muted small">Belum ada</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <div class="btn-group" role="group">
                <a href="<?= site_url('pengunjung/kuliner/detail/' . $k['id']) ?>" class="btn btn-sm btn-outline-info" title="Lihat Halaman Publik">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= site_url('contributor/kuliner/edit/' . $k['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                
                <?php if ($k['status'] == 'approved' && !$k['is_permanently_closed']) : ?>
                  <a href="<?= site_url('contributor/closure_reports/create?kuliner_id=' . $k['id']) ?>" class="btn btn-sm btn-outline-warning" title="Laporkan Tutup">
                    <i class="bi bi-exclamation-triangle"></i>
                  </a>
                <?php endif; ?>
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
