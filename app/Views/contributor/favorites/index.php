<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$favorites = $favorites ?? [
    [
        'id' => 1,
        'kuliner_id' => 1,
        'name' => 'Bakso Mercon Pak Joko',
        'address' => 'Jl. Pleburan Tengah No.15, Semarang',
        'category_name' => 'Makanan Berat',
        'average_rating' => 4.8,
        'review_count' => 24,
        'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150&auto=format&fit=crop'
    ],
    [
        'id' => 3,
        'kuliner_id' => 3,
        'name' => 'Martabak Manis Pandan Keju',
        'address' => 'Jl. Singosari Raya No.9, Semarang',
        'category_name' => 'Jajanan & Cemilan',
        'average_rating' => 4.9,
        'review_count' => 38,
        'foto' => 'https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=150&auto=format&fit=crop'
    ]
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Tempat Kuliner Favorit Saya</h5>
</div>

<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="row g-4">
  <?php if (empty($favorites)) : ?>
    <div class="col-12 text-center py-5 text-muted">
      <i class="bi bi-heart text-muted display-4 mb-2 d-block"></i>
      <p>Anda belum menambahkan tempat kuliner ke daftar favorit.</p>
      <a href="<?= site_url('pengunjung/kuliner') ?>" class="btn btn-primary rounded-pill px-4 text-white btn-sm">Cari Kuliner</a>
    </div>
  <?php else : ?>
    <?php foreach ($favorites as $fav) : ?>
      <div class="col-md-6">
        <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
          <div class="row g-0 h-100">
            <div class="col-4">
              <img src="<?= $fav['foto'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150&auto=format&fit=crop' ?>" class="w-100 h-100" style="object-fit: cover;" alt="<?= esc($fav['name']) ?>">
            </div>
            <div class="col-8">
              <div class="card-body d-flex flex-column h-100 p-3">
                <span class="badge bg-light text-primary border rounded-pill mb-1 self-start px-2 py-1 align-self-start" style="font-size: 0.65rem;"><?= esc($fav['category_name']) ?></span>
                <h6 class="fw-bold text-dark mb-1"><?= esc($fav['name']) ?></h6>
                <p class="text-muted small mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($fav['address']) ?></p>
                <div class="d-flex align-items-center mb-3">
                  <span class="text-warning fw-bold small me-1"><i class="bi bi-star-fill"></i> <?= number_format($fav['average_rating'], 1) ?></span>
                  <span class="text-muted small" style="font-size: 0.7rem;">(<?= $fav['review_count'] ?> ulasan)</span>
                </div>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <a href="<?= site_url('pengunjung/kuliner/detail/' . $fav['kuliner_id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 text-white" style="font-size: 0.75rem;">
                    Detail
                  </a>
                  <form action="<?= site_url('contributor/favorites/remove/' . $fav['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" style="font-size: 0.75rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus dari favorit?')">
                      Hapus
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
