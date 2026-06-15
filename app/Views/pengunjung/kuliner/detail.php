<?= $this->extend('layout_clear') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks for Single Kuliner Detail
$k = $kuliner ?? [
    'id' => 1,
    'name' => 'Bakso Mercon Pak Joko',
    'address' => 'Jl. Pleburan Tengah No.15, Semarang',
    'category_name' => 'Makanan Berat',
    'average_rating' => 4.8,
    'review_count' => 3,
    'latitude' => -6.9926,
    'longitude' => 110.4224,
    'description' => 'Bakso Mercon Pak Joko adalah destinasi kuliner wajib bagi para pecinta pedas di Semarang. Menyajikan bakso sapi premium dengan isian cabe rawit setan yang melimpah di dalam bakso jumbo. Kuah kaldu sapinya sangat gurih dan pekat, dipadukan dengan mie kuning, bihun, tahu basah, dan taburan bawang goreng segar. Warung ini didirikan sejak tahun 2012 dan konsisten menjaga rasa serta kualitas daging sapinya.',
    'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop',
    'photos' => [
        'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1552566626-52f8b828add9?w=800&auto=format&fit=crop'
    ],
    'tags' => ['Pedas', 'Porsi Besar', 'Legendaris']
];

$reviews = $reviews ?? [
    [
        'username' => 'budi_santoso',
        'role' => 'contributor',
        'rating' => 5,
        'comment' => 'Sangat pedas luar biasa! Daging baksonya bertekstur kenyal garing dan terasa sekali sapinya. Sangat direkomendasikan untuk penggila kuliner pedas.',
        'created_at' => '2026-07-01 19:30:00'
    ],
    [
        'username' => 'lisa_widjaja',
        'role' => 'contributor',
        'rating' => 4,
        'comment' => 'Kuahnya mantap gurih banget. Sayang tempatnya agak sempit kalau pas jam makan siang rame sekali antriannya panjang.',
        'created_at' => '2026-07-03 12:15:00'
    ],
    [
        'username' => 'ahmad_subarjo',
        'role' => 'pengunjung',
        'rating' => 5,
        'comment' => 'Pelayanan ramah, porsi baksonya besar-besar kenyang pokoknya. Harga bersahabat untuk kantong mahasiswa.',
        'created_at' => '2026-07-05 15:45:00'
    ]
];

$is_favorite = $is_favorite ?? false;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="<?= base_url() ?>NiceAdmin/assets/img/logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top me-2" style="filter: brightness(0) invert(1);">
      <span class="fw-bold tracking-wide">InfoKuliner</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('/') ?>">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="<?= site_url('pengunjung/kuliner') ?>">Cari Kuliner</a>
        </li>
      </ul>
      <span class="navbar-text">
        <?php if (session()->get('isLoggedIn')) : ?>
          <a href="<?= site_url(session()->get('role') == 'admin' ? 'admin/dashboard' : 'contributor/dashboard') ?>" class="btn btn-outline-light rounded-pill px-4">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard (<?= ucfirst(session()->get('username')) ?>)
          </a>
        <?php else : ?>
          <a href="<?= site_url('login') ?>" class="btn btn-outline-light rounded-pill px-4 me-2">Masuk</a>
          <a href="<?= site_url('register') ?>" class="btn btn-light text-primary rounded-pill px-4">Daftar</a>
        <?php endif; ?>
      </span>
    </div>
  </div>
</nav>

<div class="container my-5">
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="<?= site_url('pengunjung/kuliner') ?>">Daftar Kuliner</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= esc($k['name']) ?></li>
    </ol>
  </nav>

  <?php if (!empty($closure_report)) : ?>
    <div class="alert alert-danger d-flex align-items-center rounded-4 p-3 shadow-sm border-0 mb-4 animate__animated animate__fadeIn">
      <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-danger"></i>
      <div>
        <strong class="d-block text-danger">Laporan Tutup Permanen!</strong>
        <span class="text-dark small">Tempat Kuliner <strong>"<?= esc($k['name']) ?>"</strong> saat ini sedang dilaporkan tutup oleh pengguna dan menanti konfirmasi admin.</span>
      </div>
    </div>
  <?php endif; ?>

  <div class="row">
    <div class="col-lg-8">
      
      <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div id="kulinerCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-indicators">
            <?php foreach ($k['photos'] as $idx => $photo) : ?>
              <button type="button" data-bs-target="#kulinerCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= ($idx == 0) ? 'active' : '' ?>" aria-current="true"></button>
            <?php endforeach; ?>
          </div>
          <div class="carousel-inner" style="height: 400px;">
            <?php foreach ($k['photos'] as $idx => $photo) : ?>
              <div class="carousel-item <?= ($idx == 0) ? 'active' : '' ?> h-100">
                <img src="<?= $photo ?>" class="d-block w-100 h-100" style="object-fit: cover;" alt="Photo <?= $idx+1 ?>">
              </div>
            <?php endforeach; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#kulinerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#kulinerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>

      <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap">
          <div>
            <span class="badge bg-primary text-white rounded-pill mb-2 px-3"><?= esc($k['category_name']) ?></span>
            <h2 class="fw-bold text-dark mb-1"><?= esc($k['name']) ?></h2>
            <p class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($k['address']) ?></p>
          </div>

          <div class="d-flex align-items-center mt-2 mt-sm-0">
            <?php if (session()->get('isLoggedIn')) : ?>
              <form action="<?= site_url('contributor/favorites/toggle/' . $k['id']) ?>" method="POST" class="me-2">
                <button type="submit" class="btn btn-outline-danger rounded-circle p-2" title="Favorit">
                  <i class="bi <?= $is_favorite ? 'bi-heart-fill' : 'bi-heart' ?> fs-5"></i>
                </button>
              </form>
            <?php endif; ?>

            <div class="bg-light p-3 rounded-4 text-center">
              <span class="d-block fw-bold text-warning fs-3 leading-none"><i class="bi bi-star-fill me-1"></i><?= number_format($k['average_rating'], 1) ?></span>
              <span class="text-muted small fs-7"><?= $k['review_count'] ?> Ulasan</span>
            </div>
          </div>
        </div>

        <hr>

        <h5 class="fw-bold text-dark mb-3">Deskripsi</h5>
        <p class="text-muted leading-relaxed" style="text-align: justify;"><?= nl2br(esc($k['description'])) ?></p>

        <div class="mt-4">
          <h6 class="fw-bold text-muted small uppercase tracking-wider mb-2">TAGS</h6>
          <?php foreach ($k['tags'] as $tag) : ?>
            <span class="badge bg-light text-primary border rounded-pill me-1 px-3 py-2">#<?= esc($tag) ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
        <h5 class="fw-bold text-dark mb-4"><i class="bi bi-chat-text-fill text-primary me-2"></i>Ulasan Pengguna (<?= count($reviews) ?>)</h5>
        
        <?php if (empty($reviews)) : ?>
          <p class="text-muted text-center py-4">Belum ada ulasan untuk tempat ini. Jadilah yang pertama memberikan ulasan!</p>
        <?php else : ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($reviews as $rev) : ?>
              <div class="p-3 bg-light rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 35px; height: 35px;">
                      <?= strtoupper(substr($rev['username'], 0, 1)) ?>
                    </div>
                    <div>
                      <span class="fw-bold text-dark small d-block"><?= esc($rev['username']) ?></span>
                      <span class="badge bg-secondary-light text-secondary rounded-pill" style="font-size: 0.65rem;"><?= esc($rev['role']) ?></span>
                    </div>
                  </div>
                  <div class="text-end">
                    <span class="text-warning fw-bold small"><i class="bi bi-star-fill"></i> <?= $rev['rating'] ?>/5</span>
                    <span class="text-muted d-block" style="font-size: 0.7rem;"><?= date('d M Y, H:i', strtotime($rev['created_at'])) ?></span>
                  </div>
                </div>
                <p class="text-muted small mb-0 mt-2" style="text-align: justify;"><?= esc($rev['comment']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

    </div>

    <div class="col-lg-4">
      
      <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 border-0">
          <h5 class="m-0 fw-bold text-dark"><i class="bi bi-map-fill text-primary me-2"></i>Peta Lokasi</h5>
        </div>
        <div class="card-body p-0">
          <div id="map-detail" style="height: 300px;"></div>
        </div>
        <div class="card-footer bg-white border-0 py-3 text-center">
          <a href="http://maps.google.com/?q=<?= $k['latitude'] ?>,<?= $k['longitude'] ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-4">
            <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Google Maps
          </a>
        </div>
      </div>

      <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white py-3 border-0">
          <h5 class="m-0 fw-bold text-dark"><i class="bi bi-pencil-fill text-primary me-2"></i>Tulis Ulasan Anda</h5>
        </div>
        <div class="card-body">
          <?php if (session()->get('isLoggedIn')) : ?>
            <?php if (session()->get('role') == 'kontributor') : ?>
              <form action="<?= site_url('contributor/reviews/save/' . $k['id']) ?>" method="POST">
                <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Pilih Rating</label>
                  <div class="rating-stars fs-4 text-warning">
                    <input type="radio" name="rating" value="5" id="star5" class="d-none"><label for="star5" class="bi bi-star cursor-pointer star-btn" onclick="setRating(5)"></label>
                    <input type="radio" name="rating" value="4" id="star4" class="d-none"><label for="star4" class="bi bi-star cursor-pointer star-btn" onclick="setRating(4)"></label>
                    <input type="radio" name="rating" value="3" id="star3" class="d-none"><label for="star3" class="bi bi-star cursor-pointer star-btn" onclick="setRating(3)"></label>
                    <input type="radio" name="rating" value="2" id="star2" class="d-none"><label for="star2" class="bi bi-star cursor-pointer star-btn" onclick="setRating(2)"></label>
                    <input type="radio" name="rating" value="1" id="star1" class="d-none" required><label for="star1" class="bi bi-star cursor-pointer star-btn" onclick="setRating(1)"></label>
                  </div>
                  <input type="hidden" name="rating_value" id="rating_value" value="0">
                </div>

                <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Ulasan Anda</label>
                  <textarea name="comment" rows="4" class="form-control rounded-3" placeholder="Bagikan pendapat Anda tentang rasa, tempat, harga, dll..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 text-white">Kirim Ulasan</button>
              </form>
            <?php else : ?>
              <div class="text-center py-3">
                <i class="bi bi-shield-slash text-warning display-6 mb-2 d-block"></i>
                <p class="text-muted small mb-0">Hanya akun dengan peran **Kontributor** yang diperbolehkan mengirimkan ulasan.</p>
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="text-center py-3">
              <i class="bi bi-lock-fill text-muted display-6 mb-2 d-block"></i>
              <p class="text-muted small">Anda harus login terlebih dahulu untuk memberikan ulasan atau menambahkan ke favorit.</p>
              <a href="<?= site_url('login') ?>" class="btn btn-primary rounded-pill px-4 text-white btn-sm">Login Sekarang</a>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if (session()->get('isLoggedIn') && session()->get('role') == 'kontributor' && empty($closure_report)) : ?>
        <div class="card shadow-sm border-0 rounded-4 animate__animated animate__fadeIn">
          <div class="card-body p-4 text-center">
            <h6 class="fw-bold text-dark"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Apakah tempat ini sudah tutup?</h6>
            <p class="text-muted small mb-3">Jika tempat makan ini sudah tutup permanen atau pindah alamat, silakan laporkan ke admin.</p>
            <a href="<?= site_url('contributor/closure_reports/create?kuliner_id=' . $k['id']) ?>" class="btn btn-warning rounded-pill px-4 text-dark btn-sm fw-semibold">Laporkan Tutup</a>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
  let map;

  document.addEventListener('DOMContentLoaded', function() {
      const lat = <?= $k['latitude'] ?>;
      const lng = <?= $k['longitude'] ?>;
      
      // Initialize map, centered at culinary spot
      map = L.map('map-detail').setView([lat, lng], 16);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);

      // Add marker
      L.marker([lat, lng]).addTo(map)
          .bindPopup("<b><?= esc($k['name']) ?></b><br/><?= esc($k['address']) ?>")
          .openPopup();
  });

  // Star rating logic
  function setRating(rating) {
      document.getElementById('rating_value').value = rating;
      const stars = document.querySelectorAll('.star-btn');
      stars.forEach((star, index) => {
          const starVal = 5 - index; 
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
  .bg-secondary-light {
      background-color: rgba(108, 117, 125, 0.1);
  }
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
  .rating-stars label:hover ~ label,
  .rating-stars input:checked ~ label {
      color: #ffc107;
      content: "\f586"; 
  }
</style>
<?= $this->endSection() ?>