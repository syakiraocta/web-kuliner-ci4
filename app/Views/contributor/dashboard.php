<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php
// Mock Data Fallbacks
$stats = $stats ?? [
    'total_submissions' => 12,
    'approved_count' => 8,
    'pending_count' => 3,
    'rejected_count' => 1,
    'total_reviews' => 45,
    'favorites_count' => 19
];

$recent_submissions = $recent_submissions ?? [
    [
        'id' => 1,
        'name' => 'Bakso Mercon Pak Joko',
        'category_name' => 'Makanan Berat',
        'status' => 'approved',
        'created_at' => '2026-07-01 19:30:00'
    ],
    [
        'id' => 2,
        'name' => 'Kopi Susu Gula Aren Senja',
        'category_name' => 'Minuman & Kopi',
        'status' => 'pending',
        'created_at' => '2026-07-03 12:15:00'
    ],
    [
        'id' => 4,
        'name' => 'Es Teler Segar Bugar',
        'category_name' => 'Minuman & Kopi',
        'status' => 'rejected',
        'created_at' => '2026-07-04 10:00:00'
    ]
];
?>

<div class="row">
  <!-- Left Side Columns -->
  <div class="col-lg-12">
    <div class="row">

      <!-- Total Kuliner Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card sales-card">
          <div class="card-body">
            <h5 class="card-title">Total Pengajuan <span>| Semua</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary-light text-primary" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-journal-plus"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0"><?= $stats['total_submissions'] ?></h6>
                <span class="text-success small pt-1 fw-bold">Tempat Makan</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Approved Places Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card revenue-card">
          <div class="card-body">
            <h5 class="card-title">Disetujui <span>| Aktif</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success-light text-success" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-patch-check"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0 text-success"><?= $stats['approved_count'] ?></h6>
                <span class="text-success small pt-1 fw-bold">Tampil di Peta</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Moderation Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card customers-card">
          <div class="card-body">
            <h5 class="card-title">Menunggu Moderasi <span>| Review</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning-light text-warning" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-clock-history"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0 text-warning"><?= $stats['pending_count'] ?></h6>
                <span class="text-muted small pt-1">Belum direview admin</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Reviews written Card -->
      <div class="col-xxl-3 col-md-6">
        <div class="card info-card">
          <div class="card-body">
            <h5 class="card-title">Review Ditulis <span>| Komentar</span></h5>
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info-light text-info" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-chat-dots"></i>
              </div>
              <div class="ps-3">
                <h6 class="fs-4 fw-bold mb-0 text-info"><?= $stats['total_reviews'] ?></h6>
                <span class="text-muted small pt-1">Total Ulasan Anda</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Second Row: Map, Chart & Recent Submissions -->
    <div class="row mt-4">
      
      <div class="col-lg-8">
        <!-- Interactive Leaflet Map for Contributor's Submissions -->
        <div class="card mb-4">
          <div class="card-header bg-white py-3">
            <h5 class="m-0 fw-bold text-primary"><i class="bi bi-map-fill me-2"></i>Peta Lokasi Kuliner Saya</h5>
          </div>
          <div class="card-body p-0">
            <div id="map-dashboard" style="height: 350px;"></div>
          </div>
        </div>

        <script>
          document.addEventListener("DOMContentLoaded", () => {
            const campusLat = -6.9826;
            const campusLng = 110.4092;

            const map = L.map('map-dashboard').setView([campusLat, campusLng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
              attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const mySpots = <?= json_encode($my_approved_spots ?? []) ?>;
            const markers = [];
            
            mySpots.forEach(spot => {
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

        <!-- Submission Stats Chart -->
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Statistik Aktivitas Kontribusi</h5>
            <!-- Line Chart -->
            <div id="reportsChart"></div>
            <script>
              document.addEventListener("DOMContentLoaded", () => {
                new ApexCharts(document.querySelector("#reportsChart"), {
                  series: [{
                    name: 'Kuliner Baru',
                    data: <?= json_encode($chart_data['submissions'] ?? [0,0,0,0,0,0,0]) ?>
                  }, {
                    name: 'Review & Rating',
                    data: <?= json_encode($chart_data['reviews'] ?? [0,0,0,0,0,0,0]) ?>
                  }],
                  chart: {
                    height: 350,
                    type: 'area',
                    toolbar: {
                      show: false
                    },
                  },
                  markers: {
                    size: 4
                  },
                  colors: ['#4154f1', '#2eca6a'],
                  fill: {
                    type: "gradient",
                    gradient: {
                      shadeIntensity: 1,
                      opacityFrom: 0.3,
                      opacityTo: 0.1,
                      stops: [0, 90, 100]
                    }
                  },
                  dataLabels: {
                    enabled: false
                  },
                  stroke: {
                    curve: 'smooth',
                    width: 2
                  },
                  xaxis: {
                    categories: <?= json_encode($chart_data['labels'] ?? []) ?>
                  },
                  tooltip: {
                    x: {
                      format: 'dd/MM/yy HH:mm'
                    },
                  }
                }).render();
              });
            </script>
          </div>
        </div>
      </div>

      <!-- Recent Submissions List -->
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Kontribusi Terbaru</h5>
            <div class="activity">
              <?php foreach ($recent_submissions as $submission) : ?>
                <div class="activity-item d-flex align-items-center mb-3">
                  <div class="activity-label small text-muted me-3" style="min-width: 70px;">
                    <?= date('d M H:i', strtotime($submission['created_at'])) ?>
                  </div>
                  <i class='bi bi-circle-fill activity-badge text-<?php 
                    if($submission['status']=='approved') echo 'success';
                    elseif($submission['status']=='pending') echo 'warning';
                    else echo 'danger';
                  ?> align-self-start me-2' style="font-size: 10px; margin-top: 6px;"></i>
                  <div class="activity-content flex-grow-1">
                    <a href="<?= site_url('pengunjung/kuliner/detail/' . $submission['id']) ?>" class="fw-bold text-dark text-decoration-none">
                      <?= esc($submission['name']) ?>
                    </a>
                    <span class="text-muted d-block small"><?= esc($submission['category_name']) ?></span>
                  </div>
                  <div>
                    <span class="badge bg-<?php 
                      if($submission['status']=='approved') echo 'success';
                      elseif($submission['status']=='pending') echo 'warning';
                      else echo 'danger';
                    ?> text-white rounded-pill" style="font-size: 0.65rem;">
                      <?= esc($submission['status']) ?>
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-3 pt-3 border-top">
              <a href="<?= site_url('contributor/kuliner') ?>" class="btn btn-sm btn-primary rounded-pill px-4 text-white">Lihat Semua Kuliner</a>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>
</div>

<style>
  .bg-primary-light {
    background-color: rgba(65, 84, 241, 0.1);
  }
  .bg-success-light {
    background-color: rgba(46, 202, 106, 0.1);
  }
  .bg-warning-light {
    background-color: rgba(255, 193, 7, 0.1);
  }
  .bg-info-light {
    background-color: rgba(13, 202, 240, 0.1);
  }
</style>
<?= $this->endSection() ?>
