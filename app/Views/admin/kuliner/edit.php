<?= $this->extend('layout') ?>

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

$k = $kuliner ?? [
    'id' => 1,
    'name' => 'Bakso Mercon Pak Joko',
    'category_id' => 1,
    'address' => 'Jl. Pleburan Tengah No.15, Semarang',
    'description' => 'Bakso dengan isi cabe rawit pedas mantap dan kuah kaldu sapi kental.',
    'latitude' => -6.9926,
    'longitude' => 110.4224,
    'status' => 'approved',
    'is_permanently_closed' => 0,
    'tags' => [1, 5],
    'photos' => [
        ['id' => 1, 'path' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&auto=format&fit=crop'],
        ['id' => 2, 'path' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400&auto=format&fit=crop']
    ]
];
?>

<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <h5 class="card-title p-0 mb-4 text-primary fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Tempat Kuliner (Admin)</h5>

    <?php if (session()->getFlashdata('errors')) : ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $error) : ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/kuliner/update/' . $k['id']) ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="_method" value="PUT">

      <div class="row g-4">
        <!-- Form Left -->
        <div class="col-lg-6">
          
          <div class="mb-3">
            <label for="name" class="form-label fw-semibold text-dark">Nama Tempat Kuliner</label>
            <input type="text" class="form-control rounded-3" id="name" name="name" required value="<?= esc($k['name']) ?>">
          </div>

          <div class="mb-3">
            <label for="category_id" class="form-label fw-semibold text-dark">Kategori</label>
            <select class="form-select rounded-3" id="category_id" name="category_id" required>
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($categories as $cat) : ?>
                <option value="<?= $cat['id'] ?>" <?= ($k['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label fw-semibold text-dark">Alamat Lengkap</label>
            <textarea class="form-control rounded-3" id="address" name="address" rows="3" required><?= esc($k['address']) ?></textarea>
            <div class="text-end mt-2">
              <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="geocodeAddress()">
                <i class="bi bi-search me-1"></i> Cari Koordinat dari Alamat
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label fw-semibold text-dark">Deskripsi</label>
            <textarea class="form-control rounded-3" id="description" name="description" rows="4"><?= esc($k['description']) ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark d-block">Pilih Tag Jajanan</label>
            <div class="row g-2">
              <?php foreach ($tags as $tag) : ?>
                <div class="col-md-4 col-6">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= in_array($tag['id'], $k['tags']) ? 'checked' : '' ?>>
                    <label class="form-check-label small text-dark" for="tag_<?= $tag['id'] ?>">
                      <?= esc($tag['name']) ?>
                    </label>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="status" class="form-label fw-semibold text-dark">Status Moderasi</label>
              <select class="form-select rounded-3" id="status" name="status" required>
                <option value="approved" <?= ($k['status'] == 'approved') ? 'selected' : '' ?>>Approved</option>
                <option value="pending" <?= ($k['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                <option value="rejected" <?= ($k['status'] == 'rejected') ? 'selected' : '' ?>>Rejected</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="is_permanently_closed" class="form-label fw-semibold text-dark">Status Buka/Tutup</label>
              <select class="form-select rounded-3" id="is_permanently_closed" name="is_permanently_closed" required>
                <option value="0" <?= ($k['is_permanently_closed'] == 0) ? 'selected' : '' ?>>Buka (Aktif)</option>
                <option value="1" <?= ($k['is_permanently_closed'] == 1) ? 'selected' : '' ?>>Tutup Permanen</option>
              </select>
            </div>
          </div>

          <!-- Existing Photos Display -->
          <div class="mb-3">
            <label class="form-label fw-semibold text-dark">Foto Saat Ini</label>
            <div class="row g-2 mb-2">
              <?php foreach ($k['photos'] as $photo) : ?>
                <div class="col-4 position-relative">
                  <img src="<?= $photo['path'] ?>" class="img-thumbnail rounded-3" style="width: 100%; height: 80px; object-fit: cover;" alt="Photo">
                  <div class="form-check position-absolute top-0 start-0 m-1 bg-white rounded px-1 py-0 shadow-sm" style="opacity: 0.9;">
                    <input class="form-check-input" type="checkbox" name="delete_photos[]" value="<?= $photo['id'] ?>" id="del_photo_<?= $photo['id'] ?>">
                    <label class="form-check-label text-danger small cursor-pointer" for="del_photo_<?= $photo['id'] ?>" style="font-size: 0.65rem;">Hapus</label>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            
            <label for="photos" class="form-label fw-semibold text-dark">Unggah Foto Baru (Maksimal 3 Foto)</label>
            <input class="form-control rounded-3" type="file" id="photos" name="photos[]" accept="image/*" multiple>
            <div class="form-text text-muted small">Format gambar: JPG, PNG, WEBP.</div>
          </div>

        </div>

        <!-- Form Right (Map & Coordinates) -->
        <div class="col-lg-6">
          <div class="card bg-light border-0 rounded-4">
            <div class="card-body p-3">
              <h6 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Koordinat Lokasi</h6>
              
              <!-- Search Location Input -->
              <div class="input-group mb-3">
                <input type="text" class="form-control rounded-start-3" id="mapSearch" placeholder="Cari nama jalan / wilayah...">
                <button type="button" class="btn btn-primary rounded-end-3 text-white" onclick="searchLocation()">Cari</button>
              </div>

              <!-- Map Container -->
              <div id="map-select" style="height: 300px; border-radius: 8px;" class="mb-3 border shadow-sm"></div>
              
              <div class="row g-2">
                <div class="col-6">
                  <label for="latitude" class="form-label text-muted small fw-bold">Latitude</label>
                  <input type="text" class="form-control rounded-3 bg-white" id="latitude" name="latitude" readonly required value="<?= esc($k['latitude']) ?>">
                </div>
                <div class="col-6">
                  <label for="longitude" class="form-label text-muted small fw-bold">Longitude</label>
                  <input type="text" class="form-control rounded-3 bg-white" id="longitude" name="longitude" readonly required value="<?= esc($k['longitude']) ?>">
                </div>
              </div>
              <div class="form-text text-muted small mt-2">Geser penanda merah pada peta atau klik langsung pada peta untuk memperbarui letak koordinat.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4">
        <a href="<?= site_url('admin/kuliner') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-primary rounded-pill px-4 text-white">Simpan Perubahan</button>
      </div>
    </form>

  </div>
</div>

<!-- Leaflet.js Interactive Scripts -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
  let map;
  let marker;

  document.addEventListener('DOMContentLoaded', function() {
      const lat = <?= $k['latitude'] ?>;
      const lng = <?= $k['longitude'] ?>;

      map = L.map('map-select').setView([lat, lng], 16);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);

      marker = L.marker([lat, lng], { draggable: true }).addTo(map);

      marker.on('dragend', function(e) {
          const latLng = marker.getLatLng();
          updateCoordinates(latLng.lat, latLng.lng);
          reverseGeocode(latLng.lat, latLng.lng);
      });

      map.on('click', function(e) {
          marker.setLatLng(e.latlng);
          updateCoordinates(e.latlng.lat, e.latlng.lng);
          reverseGeocode(e.latlng.lat, e.latlng.lng);
      });
  });

  function updateCoordinates(lat, lng) {
      document.getElementById('latitude').value = parseFloat(lat).toFixed(6);
      document.getElementById('longitude').value = parseFloat(lng).toFixed(6);
  }

  // Reverse geocoding function
  async function reverseGeocode(lat, lng) {
      const queryUrl = `<?= site_url('api/geocoding/reverse') ?>?lat=${lat}&lng=${lng}`;
      try {
          const response = await fetch(queryUrl);
          const data = await response.json();
          if (data && data.display_name) {
              document.getElementById('address').value = data.display_name;
          }
      } catch (error) {
          console.error('Reverse geocoding error:', error);
      }
  }

  async function geocodeAddress() {
      const address = document.getElementById('address').value;
      if (!address.trim()) {
          alert('Silakan isi alamat lengkap terlebih dahulu!');
          return;
      }
      
      const queryUrl = `<?= site_url('api/geocoding/search') ?>?q=${encodeURIComponent(address)}`;

      try {
          const response = await fetch(queryUrl);
          const data = await response.json();
          if (data && data.length > 0) {
              const result = data[0];
              const lat = parseFloat(result.lat);
              const lon = parseFloat(result.lon);
              
              map.setView([lat, lon], 16);
              marker.setLatLng([lat, lon]);
              updateCoordinates(lat, lon);
          } else {
              alert('Koordinat tidak ditemukan. Posisikan marker secara manual.');
          }
      } catch (error) {
          console.error(error);
          alert('Terjadi kesalahan saat mencari alamat.');
      }
  }

  async function searchLocation() {
      const searchVal = document.getElementById('mapSearch').value;
      if (!searchVal.trim()) {
          alert('Silakan masukkan kata kunci pencarian!');
          return;
      }
      
      const queryUrl = `<?= site_url('api/geocoding/search') ?>?q=${encodeURIComponent(searchVal)}`;

      try {
          const response = await fetch(queryUrl);
          const data = await response.json();
          if (data && data.length > 0) {
              const result = data[0];
              const lat = parseFloat(result.lat);
              const lon = parseFloat(result.lon);
              
              map.setView([lat, lon], 16);
              marker.setLatLng([lat, lon]);
              updateCoordinates(lat, lon);
          } else {
              alert('Lokasi tidak ditemukan.');
          }
      } catch (error) {
          console.error(error);
          alert('Gagal memproses pencarian lokasi.');
      }
  }
</script>
<?= $this->endSection() ?>
