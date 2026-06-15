<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$r = $review ?? [
    'id' => 101,
    'kuliner_name' => 'Bakso Mercon Pak Joko',
    'rating' => 5,
    'comment' => 'Sangat pedas luar biasa! Daging baksonya bertekstur kenyal garing dan terasa sekali sapinya.',
    'created_at' => '2026-07-06 12:00:00'
];
?>

<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <h5 class="card-title p-0 mb-3 text-primary fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Ulasan Anda</h5>
    
    <!-- Info Warning for 24h limit -->
    <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" style="font-size: 1.25rem;"></i>
      <div>
        <span class="fw-bold">Perhatian:</span> Ulasan hanya dapat diubah maksimal 24 jam setelah pertama kali ditulis. Ulasan ini dibuat pada <strong><?= date('d M Y H:i', strtotime($r['created_at'])) ?></strong>.
      </div>
    </div>

    <?php if (session()->getFlashdata('errors')) : ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $error) : ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('contributor/reviews/update/' . $r['id']) ?>" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PUT">

      <div class="mb-3">
        <label class="form-label text-muted small fw-bold d-block">Tempat Kuliner</label>
        <input type="text" class="form-control rounded-3 bg-light" value="<?= esc($r['kuliner_name']) ?>" disabled>
      </div>

      <!-- Rating Selection -->
      <div class="mb-4">
        <label class="form-label text-muted small fw-bold d-block">Pilih Rating Baru</label>
        <div class="rating-stars fs-3 text-warning">
          <?php for ($i = 5; $i >= 1; $i--) : ?>
            <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" class="d-none" <?= ($r['rating'] == $i) ? 'checked' : '' ?> required>
            <label for="star<?= $i ?>" class="bi <?= ($r['rating'] >= $i) ? 'bi-star-fill' : 'bi-star' ?> cursor-pointer star-btn" onclick="setRating(<?= $i ?>)"></label>
          <?php endfor; ?>
        </div>
        <input type="hidden" name="rating_value" id="rating_value" value="<?= $r['rating'] ?>">
      </div>

      <!-- Comment field -->
      <div class="mb-4">
        <label for="comment" class="form-label text-muted small fw-bold">Ulasan / Komentar</label>
        <textarea name="comment" id="comment" rows="5" class="form-control rounded-3" required placeholder="Tulis komentar Anda..."><?= esc($r['comment']) ?></textarea>
      </div>

      <div class="d-flex justify-content-end gap-2 border-top pt-4">
        <a href="<?= site_url('contributor/reviews') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-primary rounded-pill px-4 text-white">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
  function setRating(rating) {
      document.getElementById('rating_value').value = rating;
      const stars = document.querySelectorAll('.star-btn');
      stars.forEach((star, index) => {
          const starVal = 5 - index; // order in DOM is 5 down to 1
          if (starVal <= rating) {
              star.classList.remove('bi-star');
              star.classList.add('bi-star-fill');
          } else {
              star.classList.remove('bi-star-fill');
              star.classList.add('bi-star');
          }
      });
  }
</script>

<style>
  .cursor-pointer {
      cursor: pointer;
  }
  .rating-stars {
      display: flex;
      flex-direction: row-reverse;
      justify-content: flex-end;
  }
  .rating-stars label {
      margin-right: 5px;
      transition: color 0.15s ease-in-out;
  }
  .rating-stars label:hover,
  .rating-stars label:hover ~ label {
      color: #ffc107;
  }
</style>
<?= $this->endSection() ?>
