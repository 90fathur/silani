<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'SILANI POLMAN - Layanan Aduan Internet OPD Kab. Polewali Mandar') ?></title>
  <meta name="description" content="Sistem Layanan Aduan Internet OPD Kabupaten Polewali Mandar (SILANI POLMAN). Layanan pengaduan trouble ticket jaringan fiber optic, internet putus, wifi kantor, dan helpdesk TIK Diskominfo SP.">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/logo-polman.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/silani-public.css') ?>?v=<?= file_exists(FCPATH . 'assets/css/silani-public.css') ? filemtime(FCPATH . 'assets/css/silani-public.css') : '2.2' ?>">
</head>
<body>

  <!-- Top Navbar -->
  <header class="silani-navbar">
    <div class="container nav-inner">
      <a href="<?= site_url() ?>" class="brand-wrapper">
        <img src="<?= base_url('assets/img/logo-polman.svg') ?>" alt="Logo Polman" class="brand-logo">
        <div class="brand-text">
          <h1>SILANI POLMAN</h1>
          <span>Layanan Aduan Internet OPD</span>
        </div>
      </a>

      <!-- Mobile Hamburger Button -->
      <button type="button" class="nav-mobile-toggle" id="nav_mobile_toggle" aria-label="Buka Menu Navigasi">
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
      </button>

      <nav class="nav-container" id="nav_container">
        <ul class="nav-menu">
          <li><a href="<?= site_url() ?>" class="nav-link <?= (current_url() == site_url() || current_url() == site_url('/') || current_url() == site_url('index.php')) ? 'active' : '' ?>">🏠 Beranda</a></li>
          <li><a href="<?= site_url('lapor') ?>" class="nav-link <?= str_contains(current_url(), 'lapor') ? 'active' : '' ?>">📝 Buat Aduan</a></li>
          <li><a href="<?= site_url('tracking') ?>" class="nav-link <?= str_contains(current_url(), 'tracking') ? 'active' : '' ?>">🔍 Lacak Tiket</a></li>
          <li class="nav-item-admin">
            <a href="<?= site_url('admin/login') ?>" class="btn-nav-primary">
              <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
              Admin Panel
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Flash Messages -->
  <div class="container" style="margin-top: 16px;">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="silani-alert success">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <div><?= session()->getFlashdata('success') ?></div>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('warning')): ?>
      <div class="silani-alert warning">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <div><?= session()->getFlashdata('warning') ?></div>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="silani-alert danger">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <div><?= session()->getFlashdata('error') ?></div>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
      <div class="silani-alert danger">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <div>
          <strong>Mohon perbaiki data berikut:</strong>
          <ul style="margin-left: 20px; margin-top: 4px;">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Content Slot -->
  <?= $this->renderSection('content') ?>

  <!-- Floating WhatsApp Helpline -->
  <a href="https://wa.me/6281242334400?text=Halo%20SILANI%20POLMAN,%20saya%20ingin%20cek%20status%20aduan%20internet" target="_blank" class="wa-float-btn" title="Chat WhatsApp Helpdesk SILANI">
    <svg width="32" height="32" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.071.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.159.57 4.186 1.564 5.942l-1.564 5.716 5.86-1.536c1.716.945 3.69 1.488 5.79 1.488 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/></svg>
  </a>

  <!-- Footer -->
  <footer class="silani-footer">
    <div class="container footer-inner">
      <div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom: 8px;">
          <img src="<?= base_url('assets/img/logo-polman.svg') ?>" alt="Logo Polman" style="width:28px; height:28px;">
          <strong style="color:#fff; font-size:1rem;">SILANI POLMAN</strong>
        </div>
        <p style="font-size: 0.82rem; max-width: 480px; line-height: 1.5;">
          Dinas Komunikasi, Informatika, Statistik dan Persandian Kabupaten Polewali Mandar.<br>
          Jl. Manunggal No. 11, Pekkabata, Kec. Polewali, Kabupaten Polewali Mandar, Sulawesi Barat 91311.
        </p>
      </div>

      <div style="text-align: right;">
        <p style="color:#cbd5e1; font-size:0.85rem; margin-bottom:4px;">Helpdesk Gangguan TIK & Fiber Optic:</p>
        <p style="color:#38bdf8; font-weight:700; font-size:1.1rem; margin-bottom: 8px;">0812-4233-4400 (WhatsApp)</p>
        <p style="font-size:0.75rem; color:#64748b;">&copy; <?= date('Y') ?> Pemerintah Kabupaten Polewali Mandar. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="<?= base_url('assets/js/silani-public.js') ?>?v=<?= file_exists(FCPATH . 'assets/js/silani-public.js') ? filemtime(FCPATH . 'assets/js/silani-public.js') : '2.2' ?>"></script>
</body>
</html>
