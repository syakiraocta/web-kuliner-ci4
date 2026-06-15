<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
// Mock Data Fallbacks
$users = $users ?? [
    ['id' => 1, 'username' => 'admin_super', 'email' => 'admin@infokuliner.com', 'role' => 'admin', 'created_at' => '2026-06-01 10:00:00'],
    ['id' => 2, 'username' => 'budi_santoso', 'email' => 'budi@gmail.com', 'role' => 'kontributor', 'created_at' => '2026-06-02 08:30:00'],
    ['id' => 3, 'username' => 'lisa_widjaja', 'email' => 'lisa@yahoo.com', 'role' => 'kontributor', 'created_at' => '2026-06-03 14:15:00'],
    ['id' => 4, 'username' => 'ahmad_subarjo', 'email' => 'ahmad@outlook.com', 'role' => 'pengunjung', 'created_at' => '2026-06-05 11:20:00']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="card-title p-0 m-0">Kelola Pengguna Sistem</h5>
  <span class="badge bg-light text-primary border"><?= count($users) ?> Pengguna Terdaftar</span>
</div>

<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th scope="col" style="width: 60px;">ID</th>
        <th scope="col">Username</th>
        <th scope="col">Email</th>
        <th scope="col" style="width: 150px;">Role</th>
        <th scope="col" style="width: 180px;">Tanggal Terdaftar</th>
        <th scope="col" class="text-end" style="width: 150px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($users)) : ?>
        <tr>
          <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengguna.</td>
        </tr>
      <?php else : ?>
        <?php foreach ($users as $u) : ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td>
              <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 32px; height: 32px; font-size: 12px;">
                  <?= strtoupper(substr($u['username'], 0, 1)) ?>
                </div>
                <strong class="text-dark"><?= esc($u['username']) ?></strong>
              </div>
            </td>
            <td><?= esc($u['email']) ?></td>
            <td>
              <span class="badge bg-<?php 
                if ($u['role'] == 'admin') echo 'danger';
                elseif ($u['role'] == 'kontributor') echo 'primary';
                else echo 'secondary';
              ?> text-white rounded-pill text-capitalize" style="font-size: 0.75rem;">
                <?= esc($u['role']) ?>
              </span>
            </td>
            <td>
              <span class="text-muted small"><?= date('d M Y, H:i', strtotime($u['created_at'])) ?></span>
            </td>
            <td class="text-end">
              <!-- Edit Role Modal Trigger (simulated or simplified using form selectors) -->
              <div class="btn-group">
                <!-- Simple change role trigger -->
                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Ubah Role
                </button>
                <ul class="dropdown-menu">
                  <li>
                    <form action="<?= site_url('admin/users/update-role/' . $u['id']) ?>" method="POST">
                      <?= csrf_field() ?>
                      <input type="hidden" name="role" value="admin">
                      <button class="dropdown-item small" type="submit">Admin</button>
                    </form>
                  </li>
                  <li>
                    <form action="<?= site_url('admin/users/update-role/' . $u['id']) ?>" method="POST">
                      <?= csrf_field() ?>
                      <input type="hidden" name="role" value="kontributor">
                      <button class="dropdown-item small" type="submit">Contributor</button>
                    </form>
                  </li>
                  <li>
                    <form action="<?= site_url('admin/users/update-role/' . $u['id']) ?>" method="POST">
                      <?= csrf_field() ?>
                      <input type="hidden" name="role" value="pengunjung">
                      <button class="dropdown-item small" type="submit">Pengunjung</button>
                    </form>
                  </li>
                </ul>

                <form action="<?= site_url('admin/users/delete/' . $u['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="_method" value="DELETE">
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus User" <?= ($u['role'] == 'admin') ? 'disabled' : '' ?>>
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="mt-4">
  <?= $pager->links('default', 'bootstrap') ?>
</div>
<?= $this->endSection() ?>
