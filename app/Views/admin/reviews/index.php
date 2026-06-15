<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$reviews = $reviews ?? [
    [
        'id' => 101,
        'username' => 'budi_santoso',
        'kuliner_name' => 'Bakso Mercon Pak Joko',
        'rating' => 5,
        'comment' => 'Sangat pedas luar biasa! Daging baksonya bertekstur kenyal garing dan terasa sekali sapinya. Sangat direkomendasikan untuk penggila kuliner pedas.',
        'created_at' => '2026-07-01 19:30:00'
    ],
    [
        'id' => 102,
        'username' => 'lisa_widjaja',
        'kuliner_name' => 'Kopi Susu Gula Aren Senja',
        'rating' => 4,
        'comment' => 'Kuahnya mantap gurih banget. Sayang tempatnya agak sempit kalau pas jam makan siang rame sekali antriannya panjang.',
        'created_at' => '2026-07-03 12:15:00'
    ],
    [
        'id' => 103,
        'username' => 'ahmad_subarjo',
        'kuliner_name' => 'Bakso Mercon Pak Joko',
        'rating' => 1,
        'comment' => 'Review spam: kunjungi website judi online ini https://spamlink.com untuk menang besar!!',
        'created_at' => '2026-07-05 15:45:00'
    ]
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Moderasi Ulasan Masuk</h5>
  <span class="badge bg-light text-primary border"><?= count($reviews) ?> Ulasan Terdaftar</span>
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
        <th scope="col" style="width: 150px;">Pengguna</th>
        <th scope="col" style="width: 180px;">Kuliner</th>
        <th scope="col" style="width: 110px;">Rating</th>
        <th scope="col">Komentar</th>
        <th scope="col" style="width: 140px;">Tanggal</th>
        <th scope="col" class="text-end" style="width: 100px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($reviews)) : ?>
        <tr>
          <td colspan="6" class="text-center py-4 text-muted">Belum ada data ulasan masuk.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($reviews as $rev) : ?>
          <tr class="<?= ($rev['rating'] <= 1) ? 'table-warning' : '' ?>">
            <td>
              <strong class="text-dark d-block"><?= esc($rev['username']) ?></strong>
            </td>
            <td>
              <span class="fw-semibold small"><?= esc($rev['kuliner_name']) ?></span>
            </td>
            <td>
              <span class="text-warning small fw-bold">
                <?php for ($i = 1; $i <= 5; $i++) : ?>
                  <i class="bi <?= $i <= $rev['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                <?php endfor; ?>
              </span>
              <span class="text-muted d-block small" style="font-size: 0.65rem;">(Rating: <?= $rev['rating'] ?>)</span>
            </td>
            <td>
              <p class="mb-0 small leading-normal" style="max-width: 400px; text-align: justify;">
                <?= esc($rev['comment']) ?>
              </p>
            </td>
            <td>
              <span class="text-muted small"><?= date('d M Y, H:i', strtotime($rev['created_at'])) ?></span>
            </td>
            <td class="text-end">
              <form action="<?= site_url('admin/reviews/delete/' . $rev['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini secara permanen?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Ulasan">
                  <i class="bi bi-trash-fill me-1"></i> Hapus
                </button>
              </form>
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
