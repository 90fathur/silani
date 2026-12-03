<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Filter Bar -->
<div class="filter-bar">
  <form action="<?= site_url('admin/reports') ?>" method="get" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; width:100%;">
    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display:block;">DARI TANGGAL:</label>
      <input type="date" name="start_date" value="<?= esc($filters['start_date']) ?>" class="filter-input">
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display:block;">SAMPAI TANGGAL:</label>
      <input type="date" name="end_date" value="<?= esc($filters['end_date']) ?>" class="filter-input">
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display:block;">OPD / SATKER:</label>
      <select name="opd_id" class="filter-input" style="max-width: 180px;">
        <option value="">-- Semua OPD --</option>
        <?php foreach ($opds as $opd): ?>
          <option value="<?= $opd['id'] ?>" <?= ($filters['opd_id'] ?? '') == $opd['id'] ? 'selected' : '' ?>>
            <?= esc($opd['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display:block;">JENIS GANGGUAN:</label>
      <select name="problem_category_id" class="filter-input" style="max-width: 170px;">
        <option value="">-- Semua Kategori --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= ($filters['problem_category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
            <?= esc($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display:block;">STATUS:</label>
      <select name="status" class="filter-input">
        <option value="">-- Semua Status --</option>
        <option value="SELESAI" <?= ($filters['status'] ?? '') === 'SELESAI' ? 'selected' : '' ?>>SELESAI</option>
        <option value="DIPROSES" <?= ($filters['status'] ?? '') === 'DIPROSES' ? 'selected' : '' ?>>DIPROSES</option>
        <option value="BARU" <?= ($filters['status'] ?? '') === 'BARU' ? 'selected' : '' ?>>BARU</option>
        <option value="DITOLAK" <?= ($filters['status'] ?? '') === 'DITOLAK' ? 'selected' : '' ?>>DITOLAK</option>
      </select>
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display:block;">ISP / PROVIDER:</label>
      <select name="provider" class="filter-input">
        <option value="">-- Semua ISP --</option>
        <?php foreach ($providers ?? [] as $prov): ?>
          <option value="<?= esc($prov) ?>" <?= ($filters['provider'] ?? '') === $prov ? 'selected' : '' ?>>
            <?= esc($prov) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="align-self: flex-end;">
      <button type="submit" class="btn-admin btn-admin-primary">
        Tampilkan Data
      </button>
    </div>

    <div style="margin-left: auto; align-self: flex-end; display: flex; gap: 8px;">
      <?php
        $printQuery = http_build_query($filters);
      ?>
      <a href="<?= site_url('admin/reports/export-excel?' . $printQuery) ?>" class="btn-admin" style="background: #059669; color: #fff; font-weight: 600;">
        📥 Ekspor Excel (CSV)
      </a>
      <a href="<?= site_url('admin/reports/print?' . $printQuery) ?>" target="_blank" class="btn-admin btn-admin-success">
        🖨️ Cetak Rekap Resmi (PDF/Print)
      </a>
    </div>
  </form>
</div>

<!-- KPI Cards -->
<div class="metric-grid" style="margin-bottom: 14px;">
  <div class="metric-card">
    <div class="metric-label">Total Laporan Periode Ini</div>
    <div class="metric-value"><?= number_format($stats['total']) ?></div>
    <span class="metric-sub"><?= date('d M Y', strtotime($filters['start_date'])) ?> s/d <?= date('d M Y', strtotime($filters['end_date'])) ?></span>
  </div>

  <div class="metric-card" style="border-left: 3px solid #10b981;">
    <div class="metric-label">Berhasil Diselesaikan</div>
    <div class="metric-value" style="color: #059669;"><?= number_format($stats['resolved']) ?></div>
    <span class="metric-sub"><?= $stats['total'] > 0 ? round(($stats['resolved'] / $stats['total']) * 100, 1) : 0 ?>% Tingkat Penyelesaian</span>
  </div>

  <div class="metric-card" style="border-left: 3px solid #8b5cf6;">
    <div class="metric-label">Dalam Penanganan</div>
    <div class="metric-value" style="color: #7c3aed;"><?= number_format($stats['process']) ?></div>
    <span class="metric-sub">Baru / Diverifikasi / Diproses</span>
  </div>

  <div class="metric-card" style="border-left: 3px solid #ef4444;">
    <div class="metric-label">Ditolak / Batal</div>
    <div class="metric-value" style="color: #dc2626;"><?= number_format($stats['rejected']) ?></div>
    <span class="metric-sub">Di luar wewenang / duplikat</span>
  </div>
</div>

<!-- Report Table Card -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      Rekapitulasi Tiket Pengaduan Internet
    </div>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 40px;">No</th>
            <th>No. Tiket</th>
            <th>Tgl Masuk</th>
            <th>OPD & Ruangan</th>
            <th>Pelapor</th>
            <th>Jenis Kendala</th>
            <th>Teknisi</th>
            <th>Tgl Selesai</th>
            <th style="text-align: center;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($complaints)): ?>
            <?php foreach ($complaints as $i => $c): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td class="mono" style="font-weight: 700; color: #1e3a8a;">
                  <a href="<?= site_url('admin/complaints/detail/' . $c['id']) ?>" target="_blank">
                    <?= esc($c['ticket_number']) ?>
                  </a>
                </td>
                <td style="font-size: 11px;">
                  <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                </td>
                <td>
                  <div style="font-weight: 600;"><?= esc($c['opd_name']) ?></div>
                  <div style="font-size: 10.5px; color: var(--admin-text-muted);"><?= esc($c['location']) ?></div>
                  <?php if (!empty($c['internet_type'])): ?>
                    <div style="margin-top: 4px;">
                      <?php
                        $prov = trim($c['internet_provider'] ?? '');
                        $type = $c['internet_type'];
                        $idLabel = !empty($c['internet_sid']) ? 'SID: ' . $c['internet_sid'] : 'No: ' . ($c['nomor_internet'] ?: '-');
                        if ($type === 'WMS' && ($prov === '' || strcasecmp($prov, 'Telkom') === 0)):
                      ?>
                        <span style="display: inline-block; padding: 2px 6px; font-size: 9.5px; font-weight: 700; border-radius: 4px; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;">
                          🌐 Telkom WMS | <?= esc($idLabel) ?>
                        </span>
                      <?php elseif ($type === 'HSI' && ($prov === '' || strcasecmp($prov, 'Telkom') === 0)): ?>
                        <span style="display: inline-block; padding: 2px 6px; font-size: 9.5px; font-weight: 700; border-radius: 4px; background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                          🌐 Telkom HSI | <?= esc($idLabel) ?>
                        </span>
                      <?php else: ?>
                        <span style="display: inline-block; padding: 2px 6px; font-size: 9.5px; font-weight: 700; border-radius: 4px; background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe;">
                          🛰️ <?= esc(($prov ?: 'ISP') . ' • ' . $type) ?> | <?= esc($idLabel) ?>
                        </span>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <div><?= esc($c['reporter_name']) ?></div>
                  <div style="font-size: 10.5px; color: var(--admin-text-muted);"><?= esc($c['reporter_phone']) ?></div>
                </td>
                <td>
                  <?= esc($c['category_name']) ?>
                </td>
                <td>
                  <?= esc($c['technician_name'] ?: '-') ?>
                </td>
                <td style="font-size: 11px;">
                  <?= !empty($c['resolved_at']) ? date('d/m/Y H:i', strtotime($c['resolved_at'])) : '-' ?>
                </td>
                <td style="text-align: center;">
                  <span class="badge-admin <?= esc($c['status']) ?>">
                    <?= esc($c['status']) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" style="text-align: center; padding: 24px; color: var(--admin-text-muted);">
                Tidak ada data aduan pada rentang filter yang dipilih.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
