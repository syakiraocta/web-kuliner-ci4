<?= $this->extend('layout_clear') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$categories = $categories ?? [
    ['id' => 1, 'name' => 'Makanan Berat'],
    ['id' => 2, 'name' => 'Jajanan & Cemilan'],
    ['id' => 3, 'name' => 'Minuman & Kopi'],
    ['id' => 4, 'name' => 'Pencuci Mulut (Dessert)']
];

$tags = $tags ?? [
    ['id' => 1, 'name' => 'Pedas'],
    ['id' => 2, 'name' => 'Murah Meriah'],
    ['id' => 3, 'name' => 'Legendaris'],
    ['id' => 4, 'name' => 'Instagrammable'],
    ['id' => 5, 'name' => 'Porsi Besar']
];

$kuliners = $kuliners ?? [
    [
        'id' => 1,
        'name' => 'Bakso Mercon Pak Joko',
        'address' => 'Jl. Pleburan Tengah No.15, Semarang',
        'category_name' => 'Makanan Berat',
        'average_rating' => 4.8,
        'review_count' => 24,
        'latitude' => -6.9926,
        'longitude' => 110.4224,
        'description' => 'Bakso dengan isi cabe rawit pedas mantap dan kuah kaldu sapi kental.',
        'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop',
        'tags' => ['Pedas', 'Porsi Besar']
    ],
    [
        'id' => 2,
        'name' => 'Kopi Susu Gula Aren Senja',
        'address' => 'Jl. Hayam Wuruk No.42, Semarang',
        'category_name' => 'Minuman & Kopi',
        'average_rating' => 4.5,
        'review_count' => 15,
        'latitude' => -6.9912,
        'longitude' => 110.4255,
        'description' => 'Kopi susu gula aren kekinian dengan perpaduan biji kopi arabika dan robusta lokal.',
        'foto' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&auto=format&fit=crop',
        'tags' => ['Instagrammable', 'Murah Meriah']
    ],
    [
        'id' => 3,
        'name' => 'Martabak Manis Pandan Keju',
        'address' => 'Jl. Singosari Raya No.9, Semarang',
        'category_name' => 'Jajanan & Cemilan',
        'average_rating' => 4.9,
        'review_count' => 38,
        'latitude' => -6.9950,
        'longitude' => 110.4201,
        'description' => 'Martabak manis dengan adonan pandan asli, mentega premium, taburan keju melimpah.',
        'foto' => 'https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=500&auto=format&fit=crop',
        'tags' => ['Murah Meriah', 'Legendaris']
    ]
];

$selected_category = $selected_category ?? '';
$selected_rating = $selected_rating ?? '';
$selected_tags = $selected_tags ?? [];
$search_query = $search_query ?? '';
$radius = $radius ?? 5;
?>

<!-- Custom Public Navbar -->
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
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item active" aria-current="page">Daftar Kuliner</li>
    </ol>
  </nav>

  <div class="row">
    <!-- Sidebar Filter -->
    <div class="col-lg-4">
      <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white py-3 border-0">
          <h5 class="m-0 fw-bold text-dark"><i class="bi bi-funnel-fill text-primary me-2"></i>Filter Pencarian</h5>
        </div>
        <div class="card-body">
          <form action="<?= site_url('pengunjung/kuliner') ?>" method="GET">
            <!-- Search Query -->
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Kata Kunci</label>
              <div class="input-group">
                <input type="text" name="q" class="form-control rounded-3" placeholder="Cari nama atau alamat..." value="<?= esc($search_query) ?>">
              </div>
            </div>

            <!-- Category Filter -->
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Kategori</label>
              <select name="category" class="form-select rounded-3">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat) : ?>
                  <option value="<?= $cat['id'] ?>" <?= ($selected_category == $cat['id']) ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Rating Filter -->
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Rating Minimal</label>
              <select name="rating" class="form-select rounded-3">
                <option value="">Semua Rating</option>
                <option value="4" <?= ($selected_rating == '4') ? 'selected' : '' ?>>⭐ 4.0 ke atas</option>
                <option value="3" <?= ($selected_rating == '3') ? 'selected' : '' ?>>⭐ 3.0 ke atas</option>
                <option value="2" <?= ($selected_rating == '2') ? 'selected' : '' ?>>⭐ 2.0 ke atas</option>
              </select>
            </div>

            <!-- Tags Filter -->
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold d-block">Pilih Tag</label>
              <div class="row g-2">
                <?php foreach ($tags as $tag) : ?>
                  <div class="col-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= in_array($tag['id'], $selected_tags) ? 'checked' : '' ?>>
                      <label class="form-check-label small" for="tag_<?= $tag['id'] ?>">
                        <?= esc($tag['name']) ?>
                      </label>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Distance Radius -->
            <div class="mb-4">
              <label class="form-label text-muted small fw-bold">Radius Jarak (km)</label>
              <input type="range" class="form-range" min="1" max="25" step="1" id="radiusRange" name="radius" value="<?= esc($radius) ?>">
              <div class="d-flex justify-content-between small text-muted">
                <span>1 km</span>
                <span id="radiusVal" class="fw-bold text-primary"><?= esc($radius) ?> km</span>
                <span>25 km</span>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 text-white">Terapkan Filter</button>
            <a href="<?= site_url('pengunjung/kuliner') ?>" class="btn btn-light w-100 rounded-pill py-2 mt-2">Reset Filter</a>
          </form>
        </div>
      </div>

      <!-- Quick Leaflet Map Card -->
      <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 border-0">
          <h5 class="m-0 fw-bold text-dark"><i class="bi bi-globe-americas text-primary me-2"></i>Peta Lokasi</h5>
        </div>
        <div class="card-body p-0">
          <div id="map-index" style="height: 250px;"></div>
        </div>
      </div>
    </div>

    <!-- Results Listing -->
    <div class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0">Menampilkan <?= count($kuliners) ?> Kuliner</h4>
        <div class="dropdown">
          <button class="btn btn-white border rounded-pill btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Urutkan: Rating Tertinggi
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Rating Tertinggi</a></li>
            <li><a class="dropdown-item" href="#">Review Terbanyak</a></li>
            <li><a class="dropdown-item" href="#">Nama (A-Z)</a></li>
          </ul>
        </div>
      </div>

      <?php if (empty($kuliners)) : ?>
        <div class="card shadow-sm border-0 rounded-4 py-5 text-center">
          <div class="card-body">
            <i class="bi bi-search text-muted display-1 mb-3"></i>
            <h5 class="fw-bold text-dark">Kuliner Tidak Ditemukan</h5>
            <p class="text-muted">Coba ubah kata kunci pencarian atau filter yang Anda terapkan.</p>
          </div>
        </div>
      <?php else : ?>
        <div class="row g-4">
          <?php foreach ($kuliners as $k) : ?>
            <div class="col-12">
              <div class="card shadow-sm border-0 rounded-4 overflow-hidden hover-card transition-all" style="transition: transform 0.2s;">
                <div class="row g-0">
                  <div class="col-md-4 position-relative" style="min-height: 200px;">
                    <img src="<?= $k['foto'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop' ?>" class="w-100 h-100" style="object-fit: cover; position: absolute;" alt="<?= esc($k['name']) ?>">
                  </div>
                  <div class="col-md-8">
                    <div class="card-body h-100 d-flex flex-column p-4">
                      <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                          <span class="badge bg-light text-primary border rounded-pill mb-2 px-3"><?= esc($k['category_name']) ?></span>
                          <h5 class="card-title fw-bold text-dark m-0"><?= esc($k['name']) ?></h5>
                        </div>
                        <span class="fw-bold text-warning fs-5"><i class="bi bi-star-fill me-1"></i><?= number_format($k['average_rating'], 1) ?></span>
                      </div>
                      
                      <p class="text-muted small mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($k['address']) ?></p>
                      <p class="card-text text-muted small mb-3 flex-grow-1 text-truncate-3"><?= esc($k['description']) ?></p>
                      
                      <div class="mb-3">
                        <?php if (isset($k['tags'])) : ?>
                          <?php foreach ($k['tags'] as $tag) : ?>
                            <span class="badge bg-primary-light text-primary rounded-pill small me-1">#<?= esc($tag) ?></span>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </div>

                      <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                        <span class="text-muted small"><i class="bi bi-chat-left-text me-1"></i><?= $k['review_count'] ?> ulasan</span>
                        <a href="<?= site_url('pengunjung/kuliner/detail/' . $k['id']) ?>" class="btn btn-primary rounded-pill px-4 text-white btn-sm">
                          Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-5">
          <?= $pager->links('default', 'bootstrap') ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Leaflet.js Interactive Scripts -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
  let map;

  document.addEventListener('DOMContentLoaded', function() {
      // Initialize map, centered at Semarang
      map = L.map('map-index').setView([-6.9926, 110.4224], 13);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);

      // Add markers from PHP
      const culinaryData = <?php echo json_encode($kuliners); ?>;
      
      culinaryData.forEach(item => {
          if (item.latitude && item.longitude) {
              const marker = L.marker([item.latitude, item.longitude]).addTo(map);
              marker.bindPopup(`
                  <div style="font-family: 'Poppins', sans-serif;">
                      <h6 style="margin: 0 0 4px; font-weight: bold; color: #333;">${item.name}</h6>
                      <p style="margin: 0 0 6px; font-size: 0.8rem; color: #777;">${item.address}</p>
                      <a href="<?= site_url('pengunjung/kuliner/detail/') ?>/${item.id}" style="font-size: 0.75rem; font-weight: bold; text-decoration: none;">Lihat Detail &raquo;</a>
                  </div>
              `);
          }
      });

      // Handle radius range label dynamically
      const radiusRange = document.getElementById('radiusRange');
      const radiusVal = document.getElementById('radiusVal');
      if(radiusRange) {
        radiusRange.addEventListener('input', function() {
            radiusVal.textContent = this.value + ' km';
        });
      }
  });
</script>

<style>
  .hover-card:hover {
      transform: translateY(-4px);
  }
  .bg-primary-light {
      background-color: rgba(65, 84, 241, 0.1);
  }
  .text-truncate-3 {
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;  
      overflow: hidden;
  }
  .pagination-rounded .page-item .page-link {
      border-radius: 50px;
      margin: 0 3px;
      border: none;
      color: #333;
  }
  .pagination-rounded .page-item.active .page-link {
      background-color: #4154f1;
      color: #fff;
  }
</style>
<?= $this->endSection() ?>
