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
        'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop'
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
        'foto' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&auto=format&fit=crop'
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
        'foto' => 'https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=500&auto=format&fit=crop'
    ]
];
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
          <a class="nav-link active" href="<?= site_url('/') ?>">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('pengunjung/kuliner') ?>">Cari Kuliner</a>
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

<!-- Hero Section -->
<div class="bg-primary text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #4154f1 0%, #1f2f98 100%) !important;">
  <div class="container py-4 text-center position-relative" style="z-index: 2;">
    <h1 class="display-4 fw-bold mb-3 text-white">Temukan Kuliner & Jajanan Favoritmu!</h1>
    <p class="lead mb-4 text-white-50">Eksplorasi ribuan tempat makan, baca ulasan jujur, dan bagikan pengalaman kulinermu.</p>
    
    <!-- Quick Search Form -->
    <div class="row justify-content-center">
      <div class="col-md-8">
        <form action="<?= site_url('pengunjung/kuliner') ?>" method="GET" class="bg-white p-2 rounded-5 shadow d-flex align-items-center">
          <div class="flex-grow-1 px-3">
            <div class="input-group">
              <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-search"></i></span>
              <input type="text" name="q" class="form-control border-0" placeholder="Cari nama kuliner, alamat, jajanan...">
            </div>
          </div>
          <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 text-white">Cari</button>
        </form>
      </div>
    </div>
  </div>
  <!-- Abstract Shapes -->
  <div class="position-absolute bottom-0 start-0 w-100 h-25 bg-white" style="clip-path: ellipse(60% 100% at 50% 100%);"></div>
</div>

<!-- Interactive Map and Popular Listing -->
<div class="container my-5">
  <div class="row">
    
    <!-- Main Content (Map & Listing) -->
    <div class="col-lg-8">
      
      <!-- Interactive Leaflet Map -->
      <div class="card shadow-sm border-0 mb-4 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
          <h5 class="m-0 fw-bold text-primary"><i class="bi bi-map-fill me-2"></i>Peta Lokasi Kuliner</h5>
          <span class="badge bg-light text-primary border"><?= count($kuliners) ?> Tempat Terdaftar</span>
        </div>
        <div class="card-body p-0">
          <!-- Map Container -->
          <div id="map-home" style="height: 400px;"></div>
        </div>
      </div>

      <!-- Popular Culinary Spots -->
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="fw-bold text-dark m-0">Rekomendasi Kuliner Populer</h4>
        <a href="<?= site_url('pengunjung/kuliner') ?>" class="text-decoration-none fw-semibold">Lihat Semua <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row g-4">
        <?php foreach ($kuliners as $k) : ?>
          <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden hover-card transition-all" style="transition: transform 0.2s;">
              <div class="position-relative">
                <img src="<?= $k['foto'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop' ?>" class="card-img-top" alt="<?= esc($k['name']) ?>" style="height: 200px; object-fit: cover;">
                <span class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 m-3 rounded-pill fs-7 small">
                  <?= esc($k['category_name']) ?>
                </span>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold text-dark mb-1"><?= esc($k['name']) ?></h5>
                <p class="text-muted small mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($k['address']) ?></p>
                <div class="d-flex align-items-center mb-2">
                  <div class="text-warning me-2">
                    <?php 
                    $rating = $k['average_rating'];
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= floor($rating)) {
                            echo '<i class="bi bi-star-fill"></i>';
                        } elseif ($i - 0.5 <= $rating) {
                            echo '<i class="bi bi-star-half"></i>';
                        } else {
                            echo '<i class="bi bi-star"></i>';
                        }
                    }
                    ?>
                  </div>
                  <span class="fw-bold text-dark small me-1"><?= number_format($k['average_rating'], 1) ?></span>
                  <span class="text-muted small">(<?= $k['review_count'] ?> ulasan)</span>
                </div>
                <p class="card-text text-muted text-truncate-2 small mb-3"><?= esc($k['description']) ?></p>
                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                  <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="centerMapTo(<?= $k['latitude'] ?>, <?= $k['longitude'] ?>, '<?= esc($k['name']) ?>')">
                    <i class="bi bi-geo-fill me-1"></i> Lokasi Peta
                  </button>
                  <a href="<?= site_url('pengunjung/kuliner/detail/' . $k['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 text-white">
                    Detail <i class="bi bi-chevron-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>

    <!-- Sidebar Filters -->
    <div class="col-lg-4 mt-4 mt-lg-0">
      
      <!-- Filter Card -->
      <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="m-0 fw-bold text-dark"><i class="bi bi-sliders me-2"></i>Filter Pencarian</h5>
        </div>
        <div class="card-body">
          <form action="<?= site_url('pengunjung/kuliner') ?>" method="GET">
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Kata Kunci</label>
              <input type="text" name="q" class="form-control rounded-3" placeholder="Nama, alamat, dll...">
            </div>
            
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Kategori</label>
              <select name="category" class="form-select rounded-3">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat) : ?>
                  <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label text-muted small fw-bold">Rating Minimal</label>
              <div class="d-flex justify-content-between">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="rating" id="r4" value="4">
                  <label class="form-check-label small" for="r4">⭐ 4+</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="rating" id="r3" value="3">
                  <label class="form-check-label small" for="r3">⭐ 3+</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="rating" id="r2" value="2">
                  <label class="form-check-label small" for="r2">⭐ 2+</label>
                </div>
              </div>
            </div>

            <!-- Radius Filter (Simulated Geolocation) -->
            <div class="mb-4">
              <label class="form-label text-muted small fw-bold">Radius Jarak (km)</label>
              <input type="range" class="form-range" min="1" max="20" step="1" id="radiusRange" name="radius" value="5">
              <div class="d-flex justify-content-between small text-muted">
                <span>1 km</span>
                <span id="radiusVal" class="fw-bold text-primary">5 km</span>
                <span>20 km</span>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 text-white">Terapkan Filter</button>
          </form>
        </div>
      </div>

      <!-- Quick Facts Info -->
      <div class="card shadow-sm border-0 rounded-4 bg-light overflow-hidden">
        <div class="card-body p-4 text-center">
          <div class="bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
            <i class="bi bi-lightbulb-fill"></i>
          </div>
          <h5 class="fw-bold text-dark">Ingin Kontribusi Kuliner?</h5>
          <p class="text-muted small">Daftar sebagai Contributor untuk mendaftarkan kuliner favoritmu, mengunggah foto, dan mendapatkan ulasan dari pengunjung lain.</p>
          <a href="<?= site_url('register') ?>" class="btn btn-outline-primary rounded-pill px-4 mt-2 btn-sm">Gabung Sekarang</a>
        </div>
      </div>

    </div>

  </div>
</div>

<!-- Leaflet.js Interactive Scripts -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
  let map;
  let markers = [];

  document.addEventListener('DOMContentLoaded', function() {
      // Initialize map, centered at Semarang (default example)
      map = L.map('map-home').setView([-6.9926, 110.4224], 14);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);

      // Add markers from PHP
      const culinaryData = <?php echo json_encode($kuliners); ?>;
      
      culinaryData.forEach(item => {
          if (item.latitude && item.longitude) {
              const marker = L.marker([item.latitude, item.longitude]).addTo(map);
              
              const popupContent = `
                  <div style="font-family: 'Poppins', sans-serif; width: 200px;">
                      <img src="${item.foto}" style="width: 100%; height: 100px; object-fit: cover; border-radius: 8px;" alt="${item.name}">
                      <h6 style="margin: 8px 0 4px; font-weight: bold; color: #333;">${item.name}</h6>
                      <p style="margin: 0 0 6px; font-size: 0.8rem; color: #777;"><i class="bi bi-geo-alt-fill text-danger"></i> ${item.address}</p>
                      <div style="display: flex; align-items: center; justify-content: space-between;">
                          <span style="font-size: 0.85rem; font-weight: bold; color: #ff9800;">⭐ ${parseFloat(item.average_rating).toFixed(1)}</span>
                          <a href="<?= site_url('pengunjung/kuliner/detail/') ?>/${item.id}" style="font-size: 0.75rem; text-decoration: none; font-weight: bold; color: #4154f1;">Detail &raquo;</a>
                      </div>
                  </div>
              `;
              
              marker.bindPopup(popupContent);
              markers.push({ id: item.id, marker: marker });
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

  function centerMapTo(lat, lng, name) {
      if (map) {
          map.setView([lat, lng], 17);
          // Find matching marker and open popup
          const found = markers.find(m => m.marker.getLatLng().lat === lat && m.marker.getLatLng().lng === lng);
          if (found) {
              found.marker.openPopup();
          }
          // Scroll to map
          document.getElementById('map-home').scrollIntoView({ behavior: 'smooth' });
      }
  }
</script>

<style>
  .hover-card:hover {
      transform: translateY(-5px);
  }
  .text-truncate-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;  
      overflow: hidden;
  }
  .fs-7 {
      font-size: 0.8rem;
  }
</style>
<?= $this->endSection() ?>
