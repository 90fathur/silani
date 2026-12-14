<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Admin Panel - SILANI POLMAN') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-polman.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/silani-admin.css') ?>?v=<?= file_exists(FCPATH . 'assets/css/silani-admin.css') ? filemtime(FCPATH . 'assets/css/silani-admin.css') : '2.2' ?>">
  <!-- Chart.js for Admin Analytics -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>

  <div class="admin-wrapper">
    <!-- Sidebar Backdrop Overlay for Mobile -->
    <div class="sidebar-backdrop" id="sidebar_backdrop"></div>
    
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <div class="sidebar-header">
        <img src="<?= base_url('assets/img/logo-polman.png') ?>" alt="Logo Polman" class="sidebar-logo">
        <div>
          <div class="sidebar-brand-name">SILANI POLMAN</div>
          <div class="sidebar-brand-sub">DISKOMINFO SP</div>
        </div>
      </div>

      <nav class="sidebar-nav">
        
        <div class="sidebar-section-title">Menu Utama</div>
        <a href="<?= site_url('admin/dashboard') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Dashboard</span>
          </div>
        </a>

        <div class="sidebar-section-title">Manajemen Tiket</div>

        <?php
          $db = \Config\Database::connect();
          $statusRows = $db->table('complaints')
              ->select('status, COUNT(*) as total')
              ->where('deleted_at IS NULL', null, false)
              ->groupBy('status')
              ->get()
              ->getResultArray();
          $statusCounts = [];
          $totalAllCount = 0;
          foreach ($statusRows as $sr) {
              $st = strtoupper((string) ($sr['status'] ?? ''));
              $cnt = (int) $sr['total'];
              $statusCounts[$st] = $cnt;
              $totalAllCount += $cnt;
          }
          $newBadgeCount     = $statusCounts['BARU'] ?? 0;
          $processBadgeCount = ($statusCounts['DIVERIFIKASI'] ?? 0)
              + ($statusCounts['DITUGASKAN'] ?? 0)
              + ($statusCounts['DIPROSES'] ?? 0)
              + ($statusCounts['MENUNGGU'] ?? 0);
          $doneBadgeCount    = $statusCounts['SELESAI'] ?? 0;
        ?>
        
        <a href="<?= site_url('admin/complaints') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'all_complaints' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <span>Semua Aduan</span>
          </div>
          <?php if ($totalAllCount > 0): ?>
            <span class="sidebar-badge" style="background: rgba(148,163,184,0.25); color: #e2e8f0;"><?= $totalAllCount ?></span>
          <?php endif; ?>
        </a>

        <a href="<?= site_url('admin/complaints/status/BARU') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'status_baru' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>Aduan Baru</span>
          </div>
          <?php if ($newBadgeCount > 0): ?>
            <span class="sidebar-badge"><?= $newBadgeCount ?></span>
          <?php endif; ?>
        </a>

        <a href="<?= site_url('admin/complaints/status/DIPROSES') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'status_diproses' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <span>Diproses</span>
          </div>
          <?php if ($processBadgeCount > 0): ?>
            <span class="sidebar-badge" style="background: #f59e0b; color: #fff;"><?= $processBadgeCount ?></span>
          <?php endif; ?>
        </a>

        <a href="<?= site_url('admin/complaints/status/SELESAI') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'status_selesai' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Selesai</span>
          </div>
          <?php if ($doneBadgeCount > 0): ?>
            <span class="sidebar-badge" style="background: #10b981; color: #fff;"><?= $doneBadgeCount ?></span>
          <?php endif; ?>
        </a>

        <div class="sidebar-section-title">Master Data</div>

        <a href="<?= site_url('admin/opd') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'opd' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span>OPD</span>
          </div>
        </a>

        <a href="<?= site_url('admin/technicians') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'technicians' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Teknisi</span>
          </div>
        </a>

        <a href="<?= site_url('admin/categories') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'problem_categories' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            <span>Jenis Gangguan</span>
          </div>
        </a>

        <a href="<?= site_url('admin/internet-services') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'internet_services' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
            <span>Data Internet (WMS/HSI)</span>
          </div>
        </a>

        <div class="sidebar-section-title">Integrasi & Laporan</div>

        <a href="<?= site_url('admin/whatsapp') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'whatsapp_gateway' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <span>WhatsApp Gateway</span>
          </div>
        </a>

        <a href="<?= site_url('admin/reports') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'reports' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Laporan</span>
          </div>
        </a>

        <a href="<?= site_url('admin/surveys') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'surveys' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <span>Survei ISP</span>
          </div>
        </a>

        <div class="sidebar-section-title">Sistem</div>

        <a href="<?= site_url('admin/users') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span>Pengguna</span>
          </div>
        </a>

        <a href="<?= site_url('admin/settings') ?>" class="sidebar-link <?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>">
          <div class="sidebar-link-content">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>Pengaturan</span>
          </div>
        </a>

      </nav>

      <!-- Sidebar User Footer -->
      <div class="sidebar-footer">
        <div class="admin-user-info">
          <span class="admin-user-name"><?= esc(session()->get('user_name') ?? 'Admin') ?></span>
          <span class="admin-user-role"><?= esc(session()->get('user_role') ?? 'Superadmin') ?></span>
        </div>
        <a href="<?= site_url('admin/logout') ?>" title="Keluar" style="color: #ef4444; display: flex; align-items: center;">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
      
      <!-- Topbar Header -->
      <header class="admin-header">
        <div class="header-left">
          <button id="sidebar_toggle_btn" class="btn-sidebar-toggle" aria-label="Toggle Sidebar">☰</button>
          <h2 class="header-title"><?= esc($title ?? 'Dashboard') ?></h2>
        </div>

        <div class="header-right">
          <!-- Live Clock WITA -->
          <div class="live-clock-badge">
            <span>⏱️</span>
            <span id="admin_live_clock">--:--:-- WITA</span>
          </div>

          <a href="<?= site_url() ?>" target="_blank" class="btn-header-action" title="Lihat Website Publik">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            <span>Web Publik</span>
          </a>

          <a href="<?= site_url('admin/logout') ?>" class="btn-header-action" style="color: #ef4444; border-color: #fecaca;">
            <span>Keluar</span>
          </a>
        </div>
      </header>

      <!-- Content Area -->
      <main class="admin-content">
        
        <!-- Alerts -->
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert-admin success">
            <span>✓</span>
            <div><?= session()->getFlashdata('success') ?></div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert-admin danger">
            <span>⚠️</span>
            <div><?= session()->getFlashdata('error') ?></div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert-admin danger">
            <span>⚠️</span>
            <div>
              <strong>Terjadi kesalahan:</strong>
              <ul style="margin-left: 18px; margin-top: 2px;">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                  <li><?= esc($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>

      </main>

    </div>

  </div>

  <script src="<?= base_url('assets/js/silani-admin.js') ?>?v=<?= file_exists(FCPATH . 'assets/js/silani-admin.js') ? filemtime(FCPATH . 'assets/js/silani-admin.js') : '2.2' ?>"></script>
</body>
</html>
