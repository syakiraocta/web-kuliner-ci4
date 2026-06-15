<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <?php if (session()->get('role') == 'admin') : ?>
      <li class="nav-heading">Admin Menu</li>
      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/dashboard') ? "" : "collapsed" ?>" href="<?= site_url('admin/dashboard') ?>">
          <i class="bi bi-speedometer"></i>
          <span>Admin Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/kuliner') ? "" : "collapsed" ?>" href="<?= site_url('admin/kuliner') ?>">
          <i class="bi bi-shop-window"></i>
          <span>Kelola Kuliner</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/kuliner/moderation') ? "" : "collapsed" ?>" href="<?= site_url('admin/kuliner/moderation') ?>">
          <i class="bi bi-shield-check"></i>
          <span>Moderasi Kuliner</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/categories') ? "" : "collapsed" ?>" href="<?= site_url('admin/categories') ?>">
          <i class="bi bi-tags"></i>
          <span>Kelola Kategori</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/tags') ? "" : "collapsed" ?>" href="<?= site_url('admin/tags') ?>">
          <i class="bi bi-hash"></i>
          <span>Kelola Tag</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/reviews') ? "" : "collapsed" ?>" href="<?= site_url('admin/reviews') ?>">
          <i class="bi bi-chat-text"></i>
          <span>Kelola Ulasan</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'admin/users') ? "" : "collapsed" ?>" href="<?= site_url('admin/users') ?>">
          <i class="bi bi-people"></i>
          <span>Kelola Pengguna</span>
        </a>
      </li>
    <?php endif; ?>

    <?php if (session()->get('role') == 'kontributor') : ?>
      <li class="nav-heading">Kontributor Menu</li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'contributor/dashboard') ? "" : "collapsed" ?>" href="<?= site_url('contributor/dashboard') ?>">
          <i class="bi bi-speedometer2"></i>
          <span>Dashboard Kontributor</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'contributor/kuliner') ? "" : "collapsed" ?>" href="<?= site_url('contributor/kuliner') ?>">
          <i class="bi bi-shop"></i>
          <span>Kuliner Saya</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'contributor/kuliner/create') ? "" : "collapsed" ?>" href="<?= site_url('contributor/kuliner/create') ?>">
          <i class="bi bi-plus-circle"></i>
          <span>Submit Kuliner Baru</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'contributor/reviews') ? "" : "collapsed" ?>" href="<?= site_url('contributor/reviews') ?>">
          <i class="bi bi-chat-dots"></i>
          <span>Ulasan Saya (Edit max 24j)</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'contributor/favorites') ? "" : "collapsed" ?>" href="<?= site_url('contributor/favorites') ?>">
          <i class="bi bi-heart"></i>
          <span>Favorit Saya</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'contributor/closure_reports/create') ? "" : "collapsed" ?>" href="<?= site_url('contributor/closure_reports/create') ?>">
          <i class="bi bi-x-circle"></i>
          <span>Laporkan Tutup Permanen</span>
        </a>
      </li>
    <?php endif; ?>

  </ul>
</aside>