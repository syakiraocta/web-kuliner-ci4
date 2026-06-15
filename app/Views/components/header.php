<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <a href="#" class="logo d-flex align-items-center">
      <img src="<?= base_url() ?>NiceAdmin/assets/img/logo.png" alt="">
      <span class="d-none d-lg-block">Store </span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div><div class="search-bar">
    <form class="search-form d-flex align-items-center" method="POST" action="#">
      <input type="text" name="query" placeholder="Search" title="Enter search keyword">
      <button type="submit" title="Search"><i class="bi bi-search"></i></button>
    </form>
  </div><nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

      <li class="nav-item d-block d-lg-none">
        <a class="nav-link nav-icon search-bar-toggle " href="#">
          <i class="bi bi-search"></i>
        </a>
      </li><?php
$notifController = new \App\Controllers\NotificationController();
$notifications = $notifController->getNotificationsArray();
$notifCount = count($notifications);

// 🟢 AMBIL LIST DATA BLACKLIST POPUP YANG SUDAH PERNAH DILIHAT DARI SESSION
$shownNotifications = session()->get('viewed_notifications') ?? [];
$popupToTrigger = null;

// Cari apakah ada notifikasi bertipe status_kuliner/moderasi yang belum pernah di-popup
foreach ($notifications as $n) {
    if (isset($n['id']) && !in_array($n['id'], $shownNotifications)) {
        $popupToTrigger = $n;
        break; // Cukup ambil 1 data saja untuk dimunculkan di layar saat ini
    }
}
?>

      <li class="nav-item dropdown">

        <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-bell"></i>
          <?php if ($notifCount > 0) : ?>
            <span class="badge bg-primary badge-number"><?= $notifCount ?></span>
          <?php endif; ?>
        </a><ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications" style="min-width: 320px;">
          <li class="dropdown-header">
            Kamu memiliki <?= $notifCount ?> notifikasi baru
          </li>
          
          <?php if ($notifCount === 0) : ?>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li class="notification-item p-3 text-center text-muted small">
              Tidak ada notifikasi baru saat ini.
            </li>
          <?php else : ?>
            <?php foreach ($notifications as $n) : ?>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li class="notification-item p-3">
                <a href="<?= $n['link'] ?>" class="text-decoration-none d-flex align-items-start">
                  <i class="bi <?= $n['icon'] ?> fs-5 me-2 mt-1"></i>
                  <div>
                    <h4 class="text-dark fw-bold mb-1" style="font-size: 0.85rem;"><?= esc($n['title']) ?></h4>
                    <p class="text-muted mb-1" style="font-size: 0.75rem; line-height: 1.3;"><?= esc($n['message']) ?></p>
                    <p class="text-muted-light small mb-0" style="font-size: 0.65rem;"><?= esc($n['time']) ?></p>
                  </div>
                </a>
              </li>
            <?php endforeach; ?>
          <?php endif; ?>

          <li>
            <hr class="dropdown-divider">
          </li>
          <li class="dropdown-footer">
            <span class="text-muted small">Notifikasi Real-time</span>
          </li>
          <li>
            <a class="dropdown-item d-flex align-items-center" href="<?= site_url('logout') ?>">
              <i class="bi bi-box-arrow-right"></i>
              <span>Sign Out</span>
            </a>
          </li>

        </ul></li><li class="nav-item dropdown">

        <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-chat-left-text"></i>
          <span class="badge bg-success badge-number">3</span>
        </a><ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
          <li class="dropdown-header">
            You have 3 new messages
            <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li class="message-item">
            <a href="#">
              <img src="<?= base_url() ?>NiceAdmin/assets/img/messages-1.jpg" alt="" class="rounded-circle">
              <div>
                <h4>Maria Hudson</h4>
                <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                <p>4 hrs. ago</p>
              </div>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li class="message-item">
            <a href="#">
              <img src="<?= base_url() ?>NiceAdmin/assets/img/messages-2.jpg" alt="" class="rounded-circle">
              <div>
                <h4>Anna Nelson</h4>
                <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                <p>6 hrs. ago</p>
              </div>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li class="message-item">
            <a href="#">
              <img src="<?= base_url() ?>NiceAdmin/assets/img/messages-3.jpg" alt="" class="rounded-circle">
              <div>
                <h4>David Muldon</h4>
                <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                <p>8 hrs. ago</p>
              </div>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li class="dropdown-footer">
            <a href="#">Show all messages</a>
          </li>

        </ul></li><li class="nav-item dropdown pe-3">

        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          <img src="<?= base_url() ?>NiceAdmin/assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
          <span class="d-none d-md-block dropdown-toggle ps-2"><?= session()->get('username');  ?>(<?= session()->get('role'); ?>)</span>
        </a><ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
            <h6>Kevin Anderson</h6>
            <span>Web Designer</span>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <i class="bi bi-person"></i>
              <span>My Profile</span>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <i class="bi bi-gear"></i>
              <span>Account Settings</span>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <i class="bi bi-question-circle"></i>
              <span>Need Help?</span>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="<?= site_url('logout') ?>">
              <i class="bi bi-box-arrow-right"></i>
              <span>Sign Out</span>
            </a>
          </li>

        </ul></li></ul>
  </nav></header><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($popupToTrigger) : ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        title: '<?= json_encode($popupToTrigger['title']) ?>',
        text: '<?= json_encode($popupToTrigger['message']) ?>',
        icon: '<?= strpos($popupToTrigger['icon'], 'success') !== false ? 'success' : 'info' ?>',
        confirmButtonText: 'Cek',
        confirmButtonColor: '#6f42c1',
        allowOutsideClick: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Paksa berpindah ke link filter session agar status terbaca hilang saat reload
            window.location.href = '<?= $popupToTrigger['link'] ?>';
        }
    });
});
</script>
<?php endif; ?>