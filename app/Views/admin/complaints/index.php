<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Filter & Search Bar -->
<div class="filter-bar">
  <form action="<?= site_url('admin/complaints') ?>" method="get" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; width:100%;">
    
    <!-- Search keyword -->
    <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" class="filter-input" placeholder="Cari tiket, pelapor, OPD, lokasi..." style="width: 220px;">

    <!-- Status Filter -->
    <select name="status" class="filter-input">
      <option value="">-- Semua Status --</option>
      <?php 
        $allStatuses = ['BARU', 'DIVERIFIKASI', 'DITUGASKAN', 'DIPROSES', 'MENUNGGU', 'SELESAI', 'REOPENED', 'DITOLAK'];
        foreach ($allStatuses as $st):
      ?>
        <option value="<?= $st ?>" <?= ($filters['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
      <?php endforeach; ?>
    </select>

    <!-- OPD Filter -->
    <select name="opd_id" class="filter-input" style="max-width: 200px;">
      <option value="">-- Semua OPD --</option>
      <?php foreach ($opds as $opd): ?>
        <option value="<?= $opd['id'] ?>" <?= ($filters['opd_id'] ?? '') == $opd['id'] ? 'selected' : '' ?>>
          <?= esc($opd['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <!-- Problem Category -->
    <select name="problem_category_id" class="filter-input" style="max-width: 180px;">
      <option value="">-- Semua Kategori --</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= ($filters['problem_category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
          <?= esc($cat['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <!-- Date Range -->
    <input type="date" name="start_date" value="<?= esc($filters['start_date'] ?? '') ?>" class="filter-input" title="Tanggal Mulai">
    <input type="date" name="end_date" value="<?= esc($filters['end_date'] ?? '') ?>" class="filter-input" title="Tanggal Sampai">

    <button type="submit" class="btn-admin btn-admin-primary">
      <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      Filter
    </button>

    <?php if (!empty($filters)): ?>
      <a href="<?= site_url('admin/complaints') ?>" class="btn-admin btn-admin-outline" title="Reset Filter">Reset</a>
    <?php endif; ?>

    <div style="margin-left: auto; display:flex; gap:6px;">
      <a href="<?= site_url('admin/reports') ?>" class="btn-admin btn-admin-outline">
        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        Cetak / Laporan
      </a>
    </div>
  </form>
</div>

<!-- Complaints Table Card -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      Daftar Aduan Gangguan Internet
    </div>
    <span style="font-size: 11px; color: var(--admin-text-muted);">
      Total: <strong><?= count($complaints) ?></strong> tiket ditemukan
    </span>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 140px;">No. Tiket</th>
            <th style="width: 110px;">Tanggal</th>
            <th>OPD & Ruangan</th>
            <th>Pelapor</th>
            <th>Jenis Kendala</th>
            <th>Teknisi</th>
            <th style="text-align: center;">Status</th>
            <th style="text-align: center; width: 100px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($complaints)): ?>
            <?php foreach ($complaints as $c): ?>
              <tr>
                <td class="mono" style="font-weight: 700; color: #1e3a8a;">
                  <a href="<?= site_url('admin/complaints/detail/' . $c['id']) ?>">
                    <?= esc($c['ticket_number']) ?>
                  </a>
                </td>
                <td style="font-size: 11px; color: var(--admin-text-muted);">
                  <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                </td>
                <td>
                  <div style="font-weight: 600; color: var(--admin-text-main);"><?= esc($c['opd_name']) ?></div>
                  <div style="font-size: 11px; color: var(--admin-text-muted);">📍 <?= esc($c['location']) ?></div>
                </td>
                <td>
                  <div style="font-weight: 500;"><?= esc($c['reporter_name']) ?></div>
                  <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $c['reporter_phone']) ?>" target="_blank" style="font-size: 10.5px; color: #16a34a; font-family: var(--admin-font-mono);">
                    <?= esc($c['reporter_phone']) ?>
                  </a>
                </td>
                <td>
                  <span style="font-weight: 500;"><?= esc($c['category_name']) ?></span>
                </td>
                <td>
                  <?= esc($c['technician_name'] ?: '-') ?>
                </td>
                <td style="text-align: center;">
                  <span class="badge-admin <?= esc($c['status']) ?>">
                    <?= esc($c['status']) ?>
                  </span>
                </td>
                <td style="text-align: center;">
                  <a href="<?= site_url('admin/complaints/detail/' . $c['id']) ?>" class="btn-admin btn-admin-primary btn-admin-xs">
                    Kelola
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 30px; color: var(--admin-text-muted);">
                Tidak ada data aduan yang sesuai dengan filter pencarian.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
