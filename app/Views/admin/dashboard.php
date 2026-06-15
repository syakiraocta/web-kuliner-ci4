<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php
// Mock Data Fallbacks
$stats = $stats ?? [
    'total_users' => 124,
    'total_kuliner' => 56,
    'pending_moderation' => 8,
    'total_reviews' => 312
];

$pending_kuliners = $pending_kuliners ?? [
    [
        'id' => 2,
        'name' => 'Kopi Susu Gula Aren Senja',
        'contributor' => 'budi_santoso',
        'category_name' => 'Minuman & Kopi',
        'created_at' => '2026-07-03 12:15:00'
    ],
    [
        'id' => 5,
        'name' => 'Soto Ayam Lamongan Cak Har',
        'contributor' => 'lisa_widjaja',
        'category_name' => 'Makanan Berat',
        'created_at' => '2026-07-05 08:30:00'
    ]
];

$recent_users = $recent_users ?? [
    ['username' => 'hadi_pratama', 'email' => 'hadi@gmail.com', 'role' => 'kontributor', 'created_at' => '2026-07-06 09:00:00'],
    ['username' => 'siti_aminah', 'email' => 'siti@yahoo.com', 'role' => 'kontributor', 'created_at' => '2026-07-05 14:20:00'],
    ['username' => 'doni_setiawan', 'email' => 'doni@gmail.com', 'role' => 'kontributor', 'created_at' => '2026-07-04 11:15:00']
];
?>

<div class="row">
  <!-- Stats Row -->
  <div class="col-lg-12">
    <div class="row">

      <!-- Total Users Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Total Pengguna <span>| Sistem</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary-light text-primary" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-people"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0"><?= $stats['total_users'] ?></h6>
                <span class="text-muted small pt-1">User Aktif</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Kuliner Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Total Kuliner <span>| Database</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success-light text-success" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-shop"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0 text-success"><?= $stats['total_kuliner'] ?></h6>
                <span class="text-muted small pt-1">Tempat Makan</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Moderation Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Pending Moderasi <span>| Butuh Tindakan</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning-light text-warning" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-patch-exclamation"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0 text-warning"><?= $stats['pending_moderation'] ?></h6>
                <span class="text-danger small pt-1 fw-bold">Menunggu Persetujuan</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Reviews Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Total Ulasan <span>| Review</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info-light text-info" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-chat-left-heart"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0 text-info"><?= $stats['total_reviews'] ?></h6>
                <span class="text-muted small pt-1">Ulasan Masuk</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Second Row -->
  <div class="col-lg-8 mt-4">
    <!-- Interactive Leaflet Map for Admin (All Culinary Spots) -->
    <div class="card mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="m-0 fw-bold text-primary"><i class="bi bi-map-fill me-2"></i>Peta Lokasi Kuliner Terdaftar</h5>
      </div>
      <div class="card-body p-0">
        <div id="admin-map-dashboard" style="height: 350px;"></div>
      </div>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const campusLat = -6.9826;
        const campusLng = 110.4092;

        const map = L.map('admin-map-dashboard').setView([campusLat, campusLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const spots = <?= json_encode($all_approved_spots ?? []) ?>;
        const markers = [];
        
        spots.forEach(spot => {
          const lat = parseFloat(spot.latitude);
          const lng = parseFloat(spot.longitude);
          if (!isNaN(lat) && !isNaN(lng)) {
            const marker = L.marker([lat, lng]).addTo(map)
              .bindPopup(`
                <div style="font-size: 13px; min-width: 150px;">
                  <strong style="color: #4154f1;">${spot.name}</strong><br>
                  <span class="text-muted small">${spot.address}</span><br>
                  <a href="<?= site_url('pengunjung/kuliner/detail') ?>/${spot.id}" class="btn btn-sm btn-primary text-white rounded-pill px-2 py-0 mt-2" style="font-size: 11px;">Detail</a>
                </div>
              `);
            markers.push(marker);
          }
        });

        if (markers.length > 0) {
          const group = new L.featureGroup(markers);
          map.fitBounds(group.getBounds().pad(0.1));
        }
      });
    </script>

    <!-- Chart -->
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Statistik Pendaftaran Pengguna & Pengajuan Kuliner</h5>
        <div id="adminReportsChart"></div>
        <script>
          document.addEventListener("DOMContentLoaded", () => {
            new ApexCharts(document.querySelector("#adminReportsChart"), {
              series: [{
                name: 'Pengguna Baru',
                data: <?= json_encode($chart_data['users'] ?? [0,0,0,0,0,0,0]) ?>
              }, {
                name: 'Pengajuan Kuliner',
                data: <?= json_encode($chart_data['submissions'] ?? [0,0,0,0,0,0,0]) ?>
              }],
              chart: {
                height: 350,
                type: 'bar',
                toolbar: {
                  show: false
                },
              },
              colors: ['#4154f1', '#2eca6a'],
              dataLabels: {
                enabled: false
              },
              xaxis: {
                categories: <?= json_encode($chart_data['labels'] ?? []) ?>
              }
            }).render();
          });
        </script>
      </div>
    </div>

    <!-- Pending Moderation Table -->
    <div class="card mt-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title p-0 m-0">Menunggu Moderasi</h5>
          <a href="<?= site_url('admin/kuliner/moderation') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Nama Kuliner</th>
                <th>Kategori</th>
                <th>Kontributor</th>
                <th>Tanggal Pengajuan</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($pending_kuliners)) : ?>
                <tr>
                  <td colspan="5" class="text-center text-muted small py-3">Tidak ada pengajuan pending saat ini.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($pending_kuliners as $pk) : ?>
                  <tr>
                    <td class="fw-bold text-dark"><?= esc($pk['name']) ?></td>
                    <td><?= esc($pk['category_name']) ?></td>
                    <td><span class="badge bg-light text-secondary"><?= esc($pk['contributor_name']) ?></span></td>
                    <td><span class="small text-muted"><?= date('d M Y H:i', strtotime($pk['created_at'])) ?></span></td>
                    <td class="text-end">
                      <div class="btn-group">
                        <a href="<?= site_url('admin/kuliner/moderation/' . $pk['id']) ?>" class="btn btn-sm btn-outline-warning" title="Moderasi">
                          <i class="bi bi-shield-check"></i> Moderasi
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Sidebar -->
  <div class="col-lg-4 mt-4">
    <!-- Recent Users -->
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Pengguna Baru</h5>
        <div class="activity">
          <?php foreach ($recent_users as $ru) : ?>
            <div class="activity-item d-flex align-items-center mb-3">
              <div class="activity-label small text-muted me-3" style="min-width: 60px;">
                <?= date('d M', strtotime($ru['created_at'])) ?>
              </div>
              <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 32px; height: 32px; font-size: 12px;">
                <?= strtoupper(substr($ru['username'], 0, 1)) ?>
              </div>
              <div class="activity-content flex-grow-1">
                <span class="fw-bold text-dark d-block small"><?= esc($ru['username']) ?></span>
                <span class="text-muted small" style="font-size: 0.75rem;"><?= esc($ru['email']) ?></span>
              </div>
              <div>
                <span class="badge bg-secondary text-white rounded-pill" style="font-size: 0.65rem;"><?= esc($ru['role']) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-3 pt-3 border-top">
          <a href="<?= site_url('admin/users') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-4">Kelola Pengguna</a>
        </div>
      </div>
    </div>

    <!-- Top Rated Culinary Spots -->
    <div class="card mt-4">
      <div class="card-body">
        <h5 class="card-title">Rating Tertinggi <span>| Kuliner</span></h5>
        <div class="activity">
          <?php foreach ($top_rated_kuliners as $trk) : ?>
            <div class="activity-item d-flex align-items-center mb-3">
              <div class="activity-label small text-muted me-3" style="min-width: 50px;">
                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> <?= esc($trk['average_rating']) ?></span>
              </div>
              <div class="activity-content flex-grow-1">
                <a href="<?= site_url('pengunjung/kuliner/detail/' . $trk['id']) ?>" class="fw-bold text-dark text-decoration-none small d-block">
                  <?= esc($trk['name']) ?>
                </a>
                <span class="text-muted" style="font-size: 0.7rem;"><?= esc($trk['category_name']) ?> (<?= esc($trk['review_count']) ?> ulasan)</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-3 pt-3 border-top">
          <a href="<?= site_url('admin/kuliner') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-4">Kelola Kuliner</a>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
  .bg-success-light { background-color: rgba(46, 202, 106, 0.1); }
  .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
  .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
</style>
<?= $this->endSection() ?>
