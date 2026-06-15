<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$reviews = $reviews ?? [
    [
        'id' => 101,
        'kuliner_id' => 1,
        'kuliner_name' => 'Bakso Mercon Pak Joko',
        'rating' => 5,
        'comment' => 'Sangat pedas luar biasa! Daging baksonya bertekstur kenyal garing dan terasa sekali sapinya.',
        'created_at' => '2026-07-06 12:00:00' // Let's mock a recently written review (within 24 hours)
    ],
    [
        'id' => 102,
        'kuliner_id' => 2,
        'kuliner_name' => 'Kopi Susu Gula Aren Senja',
        'rating' => 4,
        'comment' => 'Kuahnya mantap gurih banget. Sayang tempatnya agak sempit kalau pas jam makan siang rame sekali.',
        'created_at' => '2026-07-01 10:00:00' // Written more than 24 hours ago
    ]
];

// Helper check for 24 hours window
function canEditReview($createdAt) {
    $createdTime = strtotime($createdAt);
    $currentTime = time();
    $diffInHours = ($currentTime - $createdTime) / 3600;
    return $diffInHours <= 24;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Riwayat Ulasan Saya</h5>
</div>

<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-octagon me-1"></i> <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th scope="col">Nama Tempat Kuliner</th>
        <th scope="col" style="width: 120px;">Rating</th>
        <th scope="col">Komentar</th>
        <th scope="col" style="width: 150px;">Tanggal Ditulis</th>
        <th scope="col" class="text-end" style="width: 120px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($reviews)) : ?>
        <tr>
          <td colspan="5" class="text-center py-4 text-muted">Anda belum pernah menulis ulasan.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($reviews as $r) : ?>
          <tr>
            <td>
              <a href="<?= site_url('pengunjung/kuliner/detail/' . $r['kuliner_id']) ?>" class="fw-bold text-primary text-decoration-none">
                <?= esc($r['kuliner_name']) ?>
              </a>
            </td>
            <td>
              <span class="text-warning fw-bold">
                <?php for ($i = 1; $i <= 5; $i++) : ?>
                  <i class="bi <?= $i <= $r['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                <?php endfor; ?>
              </span>
              <span class="text-dark small d-block">(<?= $r['rating'] ?> dari 5)</span>
            </td>
            <td>
              <span class="text-muted small text-truncate-2 d-inline-block" style="max-width: 350px;" title="<?= esc($r['comment']) ?>">
                <?= esc($r['comment']) ?>
              </span>
            </td>
            <td>
              <span class="small text-muted"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></span>
            </td>
            <td class="text-end">
              <?php if (canEditReview($r['created_at'])) : ?>
                <a href="<?= site_url('contributor/reviews/edit/' . $r['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit Ulasan">
                  <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
              <?php else : ?>
                <button class="btn btn-sm btn-light text-muted" disabled title="Batas waktu edit (24 jam) sudah habis">
                  <i class="bi bi-lock-fill"></i> Terkunci
                </button>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<style>
  .text-truncate-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;  
      overflow: hidden;
  }
</style>
<?= $this->endSection() ?>
