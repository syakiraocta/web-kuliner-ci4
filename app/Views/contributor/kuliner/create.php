<?= $this->extend('layout') ?>

<?= $this->section('content') ?>


<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <h5 class="card-title p-0 mb-4 text-primary fw-bold"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Kuliner Baru</h5>

    <?php if (session()->getFlashdata('errors')) : ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $error) : ?>
            <li><?= esc($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('contributor/kuliner/store') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row g-4">
        <!-- Form Left -->
        <div class="col-lg-6">
          
          <div class="mb-3">
            <label for="name" class="form-label fw-semibold text-dark">Nama Tempat Kuliner</label>
            <input type="text" class="form-control rounded-3" id="name" name="name" required placeholder="Contoh: Bakso Mercon Pak Joko">
          </div>

          <div class="mb-3">
            <label for="category_id" class="form-label fw-semibold text-dark">Kategori</label>
            <select class="form-select rounded-3" id="category_id" name="category_id" required>
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($categories as $cat) : ?>
                <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label fw-semibold text-dark">Alamat Lengkap</label>
            <textarea class="form-control rounded-3" id="address" name="address" rows="3" required placeholder="Masukkan alamat lengkap tempat kuliner..."></textarea>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label fw-semibold text-dark">Deskripsi</label>
            <textarea class="form-control rounded-3" id="description" name="description" rows="4" placeholder="Jelaskan menu andalan, jam buka, kisaran harga, keistimewaan tempat..."></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-dark d-block">Pilih Tag Jajanan</label>
            <div class="row g-2">
              <?php foreach ($tags as $tag) : ?>
                <div class="col-md-4 col-6">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>">
                    <label class="form-check-label small text-dark" for="tag_<?= $tag['id'] ?>">
                      <?= esc($tag['name']) ?>
                    </label>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="mb-3">
            <label for="photos" class="form-label fw-semibold text-dark">Unggah Foto (Maksimal 3 Foto)</label>
            <input class="form-control rounded-3" type="file" id="photos" name="photos[]" accept="image/*" multiple required>
            <div class="form-text text-muted small">Anda bisa mengunggah hingga 3 foto sekaligus. Format gambar: JPG, PNG, WEBP.</div>
          </div>

        </div>

        <!-- Form Right (Map & Coordinates) -->
        <div class="col-lg-6">
          <div class="card bg-light border-0 rounded-4">
            <div class="card-body p-3">
              <h6 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Tentukan Koordinat Peta</h6>
              
              <!-- Search Location Input -->
              <div class="input-group mb-3">
                <input type="text" class="form-control rounded-start-3" id="mapSearch" placeholder="Cari nama jalan / kota / wilayah...">
                <button type="button" class="btn btn-primary rounded-end-3 text-white" onclick="searchLocation()">Cari</button>
              </div>

              <!-- Map Container -->
              <div id="map-select" style="height: 300px; border-radius: 8px;" class="mb-3 border shadow-sm"></div>
              
              <div class="row g-2">
                <div class="col-6">
                  <label for="latitude" class="form-label text-muted small fw-bold">Latitude</label>
                  <input type="text" class="form-control rounded-3 bg-white" id="latitude" name="latitude" readonly required placeholder="-6.9926">
                </div>
                <div class="col-6">
                  <label for="longitude" class="form-label text-muted small fw-bold">Longitude</label>
                  <input type="text" class="form-control rounded-3 bg-white" id="longitude" name="longitude" readonly required placeholder="110.4224">
                </div>
              </div>
              <div class="form-text text-muted small mt-2">Geser penanda (marker) merah pada peta atau klik langsung pada peta untuk memposisikan letak koordinat secara presisi.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4">
        <a href="<?= site_url('contributor/kuliner') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-primary rounded-pill px-4 text-white">Simpan Tempat Kuliner</button>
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
      // Default: Semarang Center
      const defaultLat = -6.9926;
      const defaultLng = 110.4224;

      // Update fields with default coordinates
      document.getElementById('latitude').value = defaultLat;
      document.getElementById('longitude').value = defaultLng;

      // Initialize map
      map = L.map('map-select').setView([defaultLat, defaultLng], 13);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);

      // Add draggable marker
      marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

      // Handle marker dragend
      marker.on('dragend', function(e) {
          const latLng = marker.getLatLng();
          updateCoordinates(latLng.lat, latLng.lng);
          reverseGeocode(latLng.lat, latLng.lng);
      });

      // Handle map click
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

  // Geocoding based on address textarea using local API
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
              alert('Koordinat tidak ditemukan untuk alamat tersebut. Silakan posisikan marker secara manual pada peta.');
          }
      } catch (error) {
          console.error(error);
          alert('Terjadi kesalahan saat mencari alamat. Silakan posisikan marker secara manual.');
      }
  }

  // Geocoding based on search input
  // Geocoding berdasarkan input pencarian (Sudah diperbaiki total)
  async function searchLocation() {
      const searchInput = document.getElementById('mapSearch');
      let searchVal = searchInput ? searchInput.value : '';
      
      if (!searchVal.trim()) {
          alert('Silakan masukkan kata kunci pencarian!');
          return;
      }
      
      const queryUrl = `<?= site_url('api/geocoding/search') ?>?q=${encodeURIComponent(searchVal)}`;

      try {
          // 1. Coba tembak ke API lokal dulu
          const response = await fetch(queryUrl);
          const responseData = await response.json();
          
          // Deteksi apakah responsenya berbentuk array langsung atau dibungkus field 'data'
          let data = Array.isArray(responseData) ? responseData : (responseData.data || []);

          // 🟢 STRATEGI CADANGAN 1: Jika API lokal kosong, bersihkan teks "No" lalu tembak ke OSM Pusat
          if (!data || data.length === 0) {
              // Bersihkan pola pencarian seperti "No. 36" atau "No 36" agar OSM tidak bingung
              let cleanedSearch = searchVal.replace(/No\s*\.?\s*\d+/gi, '').trim();
              
              const backupUrl = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(cleanedSearch)}`;
              const backupResponse = await fetch(backupUrl);
              data = await backupResponse.json();
          }

          // 2. Jika data berhasil ditemukan (baik lewat lokal maupun cadangan)
          if (data && data.length > 0) {
              const result = data[0];
              const lat = parseFloat(result.lat);
              const lon = parseFloat(result.lon);
              
              // 🟢 PINDAHKAN PETA & PENANDA (MARKER) SECARA REAL-TIME
              map.setView([lat, lon], 16);
              if (marker) {
                  marker.setLatLng([lat, lon]);
              } else {
                  marker = L.marker([lat, lon], { draggable: true }).addTo(map);
              }
              
              // 🟢 PAKSA INPUT TEXT LATITUDE & LONGITUDE TERISI OTOMATIS
              updateCoordinates(lat, lon);
              
          } else {
              // Jika benar-benar buntu tidak ketemu sama sekali
              alert('Lokasi tidak ditemukan. Coba ketik nama jalan utama atau wilayahnya saja tanpa nomor rumah.');
          }
      } catch (error) {
          console.error("Geocoding Error:", error);
          alert('Gagal memproses pencarian lokasi. Pastikan komputer terhubung ke internet.');
      }
  }
</script>
<?= $this->endSection() ?>
