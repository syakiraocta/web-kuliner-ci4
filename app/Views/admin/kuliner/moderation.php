<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Moderasi Sistem InfoKuliner</h5>
</div>

<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-circle me-1"></i> <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<ul class="nav nav-tabs nav-tabs-buffered mb-4" id="moderationTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active fw-semibold" id="kuliner-tab" data-bs-toggle="tab" data-bs-target="#kuliner-pane" type="button" role="tab" aria-controls="kuliner-pane" aria-selected="true">
      <i class="bi bi-shop me-1"></i> Pengajuan Kuliner Baru (<?= count($pending_list) ?>)
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold" id="closure-tab" data-bs-toggle="tab" data-bs-target="#closure-pane" type="button" role="tab" aria-controls="closure-pane" aria-selected="false">
      <i class="bi bi-exclamation-triangle me-1"></i> Laporan Tutup Permanen (<?= count($pending_closures) ?>)
    </button>
  </li>
</ul>

<div class="tab-content" id="moderationTabContent">
  
  <div class="tab-pane fade show active" id="kuliner-pane" role="tabpanel" aria-labelledby="kuliner-tab">
    <?php if (empty($pending_list)) : ?>
      <div class="card shadow-sm border-0 rounded-4 py-5 text-center">
        <div class="card-body">
          <i class="bi bi-check-circle text-success display-1 mb-3"></i>
          <h5 class="fw-bold text-dark">Semua Bersih!</h5>
          <p class="text-muted">Tidak ada pengajuan tempat kuliner baru yang menunggu moderasi.</p>
        </div>
      </div>
    <?php else : ?>
      <div class="row g-4">
        <?php foreach ($pending_list as $pk) : ?>
          <div class="col-12">
            <div class="card shadow-sm border rounded-4 overflow-hidden">
              <div class="card-header bg-light border-0 py-3 d-flex justify-content-between align-items-center flex-wrap">
                <div>
                  <span class="text-muted small">Diajukan oleh:</span> <strong class="text-primary"><?= esc($pk['contributor_name']) ?></strong>
                  <span class="mx-2 text-muted">|</span>
                  <span class="text-muted small"><?= date('d M Y, H:i', strtotime($pk['created_at'])) ?></span>
                </div>
                <span class="badge bg-warning text-dark text-capitalize">Pending Moderation</span>
              </div>
              
              <div class="card-body p-4">
                <div class="row g-4">
                  <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                      <span class="badge bg-primary text-white rounded-pill px-3"><?= esc($pk['category_name']) ?></span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1"><?= esc($pk['name']) ?></h4>
                    <p class="text-muted small"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($pk['address']) ?></p>
                    
                    <hr>
                    
                    <h6 class="fw-bold text-dark">Deskripsi:</h6>
                    <p class="text-muted small" style="text-align: justify;"><?= nl2br(esc($pk['description'])) ?></p>

                    <div class="mt-3 mb-4">
                      <h6 class="fw-bold text-muted small uppercase">Tags:</h6>
                      <?php foreach ($pk['tags'] as $tag) : ?>
                        <span class="badge bg-light text-primary border rounded-pill me-1 px-3 py-1">#<?= esc($tag) ?></span>
                      <?php endforeach; ?>
                    </div>

                    <div class="d-flex gap-2">
                      <form action="<?= base_url('admin/kuliner/approve/' . $pk['id']) ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success rounded-pill px-4 text-white" onclick="return confirm('Apakah Anda yakin ingin menyetujui kuliner ini?')">
                          <i class="bi bi-check-lg me-1"></i> Setujui (Approve)
                        </button>
                      </form>
                      <form action="<?= base_url('admin/kuliner/reject/' . $pk['id']) ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 text-white" onclick="return confirm('Apakah Anda yakin ingin menolak kuliner ini?')">
                          <i class="bi bi-x-lg me-1"></i> Tolak (Reject)
                        </button>
                      </form>
                    </div>
                  </div>

                  <div class="col-lg-5">
                    <div class="card border rounded-3 overflow-hidden bg-light mb-3">
                      <div class="card-body p-2">
                        <img src="<?= $pk['foto'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop' ?>" class="img-fluid rounded-2 w-100" style="height: 180px; object-fit: cover;" alt="<?= esc($pk['name']) ?>">
                      </div>
                    </div>
                    
                    <div class="border rounded-3 overflow-hidden" style="height: 200px;" id="map-mod-<?= $pk['id'] ?>"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
          <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
          <script>
            document.addEventListener('DOMContentLoaded', function() {
                const lat = <?= $pk['latitude'] ?>;
                const lng = <?= $pk['longitude'] ?>;
                const mapMod = L.map('map-mod-<?= $pk['id'] ?>').setView([lat, lng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(mapMod);
                L.marker([lat, lng]).addTo(mapMod).bindPopup("<b><?= esc($pk['name']) ?></b>").openPopup();
            });
          </script>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="tab-pane fade" id="closure-pane" role="tabpanel" aria-labelledby="closure-tab">
    <?php if (empty($pending_closures)) : ?>
      <div class="card shadow-sm border-0 rounded-4 py-5 text-center">
        <div class="card-body">
          <i class="bi bi-check-circle text-success display-1 mb-3"></i>
          <h5 class="fw-bold text-dark">Semua Bersih!</h5>
          <p class="text-muted">Tidak ada laporan penutupan tempat makan yang menunggu moderasi.</p>
        </div>
      </div>
    <?php else : ?>
      <div class="row g-4">
        <?php foreach ($pending_closures as $pc) : ?>
          <div class="col-12">
            <div class="card shadow-sm border rounded-4 overflow-hidden">
              <div class="card-header bg-light border-0 py-3 d-flex justify-content-between align-items-center flex-wrap">
                <div>
                  <span class="text-muted small">Dilaporkan oleh:</span> <strong class="text-primary"><?= esc($pc['contributor_name']) ?></strong>
                  <span class="mx-2 text-muted">|</span>
                  <span class="text-muted small"><?= date('d M Y, H:i', strtotime($pc['created_at'])) ?></span>
                </div>
                <span class="badge bg-danger text-white">Laporan Tutup</span>
              </div>
              
              <div class="card-body p-4">
                <div class="row g-4">
                  <div class="col-lg-7">
                    <h5 class="fw-bold text-dark mb-1">
                      <a href="<?= base_url('pengunjung/kuliner/detail/' . $pc['kuliner_id']) ?>" target="_blank" class="text-decoration-none text-dark">
                        <?= esc($pc['kuliner_name']) ?> <i class="bi bi-box-arrow-up-right small text-muted ms-1" style="font-size: 0.8rem;"></i>
                      </a>
                    </h5>
                    <p class="text-muted small"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= esc($pc['kuliner_address']) ?></p>
                    
                    <hr>
                    
                    <h6 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Alasan Penutupan:</h6>
                    <blockquote class="blockquote bg-light p-3 rounded border-start border-danger border-4 small" style="font-size: 0.9rem;">
                      <?= nl2br(esc($pc['reason'])) ?>
                    </blockquote>

                    <div class="d-flex gap-2 mt-4">
                      <form action="<?= base_url('admin/closure_reports/approve/' . $pc['id']) ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 text-dark fw-bold" onclick="return confirm('Apakah Anda yakin menyetujui penutupan tempat ini? Status kuliner akan diubah menjadi Tutup Permanen.')">
                          <i class="bi bi-check-lg me-1"></i> Setujui Tutup (Approve)
                        </button>
                      </form>
                      <form action="<?= base_url('admin/closure_reports/reject/' . $pc['id']) ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-light rounded-pill px-4" onclick="return confirm('Apakah Anda yakin ingin menolak laporan penutupan ini?')">
                          <i class="bi bi-x-lg me-1"></i> Tolak Laporan (Reject)
                        </button>
                      </form>
                    </div>
                  </div>

                  <div class="col-lg-5">
                    <div class="card border rounded-3 overflow-hidden bg-light">
                      <div class="card-header bg-white py-2 small fw-bold">Foto Bukti Penutupan</div>
                      <div class="card-body p-2 text-center">
                        <?php if ($pc['proof_photo']) : ?>
                          <a href="<?= base_url($pc['proof_photo']) ?>" target="_blank">
                            <img src="<?= base_url($pc['proof_photo']) ?>" class="img-fluid rounded-2" style="max-height: 200px; object-fit: cover;" alt="Bukti Penutupan">
                          </a>
                          <span class="text-muted d-block small mt-2">Klik gambar untuk memperbesar</span>
                        <?php else : ?>
                          <div class="py-5 text-muted small">
                            <i class="bi bi-camera display-6 mb-2 d-block"></i>
                            Tidak ada foto bukti terlampir
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<?= $this->endSection() ?>