<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <h5 class="card-title p-0 mb-3 text-primary fw-bold"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Laporkan Tutup Permanen</h5>

    <div class="alert alert-info small" role="alert">
      Anda sedang mengajukan laporan bahwa tempat kuliner di bawah ini telah tutup secara permanen atau pindah lokasi. Admin akan memverifikasi laporan Anda terlebih dahulu sebelum mengubah status tempat makan ini.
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

    <form action="<?= site_url('contributor/closure_reports/store') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <?php if ($kuliner) : ?>
        <input type="hidden" name="kuliner_id" value="<?= $kuliner['id'] ?>">

        <div class="mb-3">
          <label class="form-label text-muted small fw-bold">Tempat Kuliner</label>
          <input type="text" class="form-control rounded-3 bg-light" value="<?= esc($kuliner['name']) ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label text-muted small fw-bold">Alamat Terdaftar</label>
          <textarea class="form-control rounded-3 bg-light" rows="2" disabled><?= esc($kuliner['address']) ?></textarea>
        </div>
      <?php else : ?>
        <div class="mb-3">
          <label for="kuliner_id" class="form-label text-dark fw-semibold">Pilih Tempat Kuliner</label>
          <select name="kuliner_id" id="kuliner_id" class="form-select rounded-3" required>
            <option value="">-- Pilih Tempat Kuliner --</option>
            <?php foreach ($kuliners as $item) : ?>
              <option value="<?= $item['id'] ?>"><?= esc($item['name']) ?> (<?= esc($item['address']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <div class="mb-3">
        <label for="reason" class="form-label text-dark fw-semibold">Alasan Penutupan</label>
        <textarea name="reason" id="reason" rows="4" class="form-control rounded-3" required placeholder="Jelaskan alasan penutupan (misal: Toko sudah berganti menjadi ruko lain, pemilik pindah ke kota lain, tutup permanen karena bangkrut)..."></textarea>
      </div>

      <div class="mb-4">
        <label for="proof_photo" class="form-label text-dark fw-semibold">Foto Bukti Penutupan (Opsional)</label>
        <input class="form-control rounded-3" type="file" id="proof_photo" name="proof_photo" accept="image/*">
        <div class="form-text text-muted small">Unggah foto spanduk tutup, kondisi ruko kosong, atau bukti pendukung lainnya (maks. 2MB).</div>
      </div>

      <div class="d-flex justify-content-end gap-2 border-top pt-4">
        <a href="<?= site_url('contributor/kuliner') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-warning rounded-pill px-4 text-dark fw-semibold">Kirim Laporan Tutup</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
