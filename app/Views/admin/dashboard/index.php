<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Quick Share Link Banner -->
<div style="background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%); border-radius: 8px; padding: 14px 18px; margin-bottom: 16px; color: #fff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);">
  <div style="display: flex; align-items: center; gap: 12px;">
    <div style="background: rgba(255,255,255,0.15); width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
      📢
    </div>
    <div>
      <div style="font-size: 13px; font-weight: 800; color: #fff; display: flex; align-items: center; gap: 8px;">
        <span>Link Khusus Pembuatan Aduan OPD (Siap Dishare)</span>
        <span style="background: #10b981; color: #fff; font-size: 9.5px; font-weight: 700; padding: 2px 6px; border-radius: 999px;">PUBLIK</span>
      </div>
      <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">
        Bagikan tautan ini ke grup WhatsApp OPD atau surat edaran agar OPD langsung mengakses form pengaduan.
      </div>
    </div>
  </div>

  <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
    <input type="text" id="admin_share_link" value="<?= site_url('lapor') ?>" readonly style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.25); color: #38bdf8; font-family: var(--admin-font-mono); font-size: 11.5px; padding: 6px 10px; border-radius: 4px; width: 240px; outline: none; font-weight: 600;">
    
    <button type="button" onclick="copyAdminShareLink()" id="btn_admin_copy" class="btn-admin" style="background: #2563eb; color: #fff; font-size: 11px; padding: 6px 12px; border: none; font-weight: 700; cursor: pointer;">
      📋 Salin Link
    </button>

    <a href="https://api.whatsapp.com/send?text=<?= urlencode("Formulir Layanan Pengaduan Gangguan Internet OPD Kab. Polewali Mandar (SILANI POLMAN):\n\nSilakan klik tautan resmi di bawah ini untuk melaporkan kendala internet di kantor Anda:\n" . site_url('lapor') . "\n\nDiskominfo SP Kab. Polewali Mandar") ?>" target="_blank" class="btn-admin" style="background: #16a34a; color: #fff; font-size: 11px; padding: 6px 12px; border: none; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
      📲 Share ke WhatsApp
    </a>

    <a href="<?= site_url('lapor') ?>" target="_blank" class="btn-admin btn-admin-outline" style="color: #fff; border-color: rgba(255,255,255,0.3); font-size: 11px; padding: 6px 10px;">
      👁️ Buka Form
    </a>
  </div>
</div>

<!-- Metric Counters Grid -->
<div class="metric-grid">
  <!-- Total Aduan -->
  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Total Aduan</span>
      <div class="metric-icon-wrap" style="background: #eff6ff; color: #2563eb;">📊</div>
    </div>
    <div class="metric-value"><?= number_format($totalComplaints) ?></div>
    <span class="metric-sub">Semua tiket yang masuk</span>
  </div>

  <!-- Hari Ini -->
  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Aduan Hari Ini</span>
      <div class="metric-icon-wrap" style="background: #fdf4ff; color: #c026d3;">📅</div>
    </div>
    <div class="metric-value"><?= number_format($todayComplaints) ?></div>
    <span class="metric-sub">Laporan masuk hari ini</span>
  </div>

  <!-- Status: Baru -->
  <div class="metric-card" style="border-left: 3px solid #3b82f6;">
    <div class="metric-header">
      <span class="metric-label">Aduan Baru</span>
      <div class="metric-icon-wrap" style="background: #dbeafe; color: #1d4ed8;">⚡</div>
    </div>
    <div class="metric-value" style="color: #1d4ed8;"><?= number_format($newComplaints) ?></div>
    <span class="metric-sub">Menunggu verifikasi helpdesk</span>
  </div>

  <!-- Status: Diproses -->
  <div class="metric-card" style="border-left: 3px solid #8b5cf6;">
    <div class="metric-header">
      <span class="metric-label">Sedang Diproses</span>
      <div class="metric-icon-wrap" style="background: #ede9fe; color: #7c3aed;">🔧</div>
    </div>
    <div class="metric-value" style="color: #7c3aed;"><?= number_format($processComplaints) ?></div>
    <span class="metric-sub">Dalam penanganan teknisi</span>
  </div>

  <!-- Status: Selesai -->
  <div class="metric-card" style="border-left: 3px solid #10b981;">
    <div class="metric-header">
      <span class="metric-label">Selesai Ditangani</span>
      <div class="metric-icon-wrap" style="background: #dcfce7; color: #15803d;">✓</div>
    </div>
    <div class="metric-value" style="color: #15803d;"><?= number_format($doneComplaints) ?></div>
    <span class="metric-sub">Normal dan teratasi</span>
  </div>

  <!-- WhatsApp Gateway Widget -->
  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">WhatsApp Hari Ini</span>
      <div class="metric-icon-wrap" style="background: #ecfdf5; color: #059669;">💬</div>
    </div>
    <div class="metric-value" style="font-size: 1.3rem;"><?= $waSentToday ?> <span style="font-size: 11px; font-weight: normal; color:#64748b;">Kirim</span></div>
    <span class="metric-sub">Antrean tertunda: <strong><?= $waPending ?></strong></span>
  </div>
</div>

<!-- Charts Section -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 16px;">
  
  <!-- 30-Day Activity Line Chart -->
  <div class="admin-card" style="margin-bottom: 0;">
    <div class="admin-card-header">
      <div class="admin-card-title">
        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
        Tren Aduan Gangguan Internet (30 Hari Terakhir)
      </div>
    </div>
    <div class="admin-card-body" style="padding: 12px;">
      <div style="height: 220px; position: relative;">
        <canvas id="chart30Days"></canvas>
      </div>
    </div>
  </div>

  <!-- Top Problem Categories Doughnut Chart -->
  <div class="admin-card" style="margin-bottom: 0;">
    <div class="admin-card-header">
      <div class="admin-card-title">
        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
        Jenis Gangguan Terbanyak
      </div>
    </div>
    <div class="admin-card-body" style="padding: 12px;">
      <div style="height: 220px; position: relative;">
        <canvas id="chartCategories"></canvas>
      </div>
    </div>
  </div>

</div>

<!-- Breakdown By OPD & Recent Complaints Grid -->
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 14px;">
  
  <!-- Aduan per OPD Compact Table -->
  <div class="admin-card" style="margin-bottom: 0;">
    <div class="admin-card-header">
      <div class="admin-card-title">
        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        Aduan Terbanyak per OPD
      </div>
      <a href="<?= site_url('admin/reports') ?>" style="font-size: 11px;">Lihat Rekap</a>
    </div>
    <div class="admin-card-body" style="padding: 0;">
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Nama OPD</th>
              <th style="text-align: right;">Jumlah</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($opdStats)): ?>
              <?php foreach ($opdStats as $opd): ?>
                <tr>
                  <td style="font-weight: 500;"><?= esc($opd['opd_name']) ?></td>
                  <td style="text-align: right; font-weight: 700; color: #2563eb;"><?= $opd['total'] ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="2" style="text-align: center; color: var(--admin-text-muted);">Belum ada data OPD</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Aduan Terbaru Table -->
  <div class="admin-card" style="margin-bottom: 0;">
    <div class="admin-card-header">
      <div class="admin-card-title">
        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Tiket Aduan Terbaru Masuk
      </div>
      <a href="<?= site_url('admin/complaints') ?>" style="font-size: 11px;">Semua Tiket →</a>
    </div>
    <div class="admin-card-body" style="padding: 0;">
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>No. Tiket</th>
              <th>OPD</th>
              <th>Kendala</th>
              <th>Teknisi</th>
              <th>Status</th>
              <th style="text-align: center;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recentComplaints)): ?>
              <?php foreach ($recentComplaints as $rc): ?>
                <tr>
                  <td class="mono" style="font-weight: 700; color: #1e3a8a;">
                    <?= esc($rc['ticket_number']) ?>
                  </td>
                  <td>
                    <div style="font-weight: 600;"><?= esc($rc['opd_name']) ?></div>
                    <div style="font-size: 10.5px; color: var(--admin-text-muted);"><?= esc($rc['reporter_name']) ?></div>
                  </td>
                  <td style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?= esc($rc['category_name']) ?>
                  </td>
                  <td>
                    <?= esc($rc['technician_name'] ?: '-') ?>
                  </td>
                  <td>
                    <span class="badge-admin <?= esc($rc['status']) ?>">
                      <?= esc($rc['status']) ?>
                    </span>
                  </td>
                  <td style="text-align: center;">
                    <a href="<?= site_url('admin/complaints/detail/' . $rc['id']) ?>" class="btn-admin btn-admin-outline btn-admin-xs">
                      Buka
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" style="text-align: center; color: var(--admin-text-muted); padding: 20px;">
                  Belum ada tiket pengaduan
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- Initialize Charts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Line Chart 30 Days
  const ctx30 = document.getElementById('chart30Days');
  if (ctx30) {
    new Chart(ctx30, {
      type: 'line',
      data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
          label: 'Aduan Masuk',
          data: <?= json_encode($chartData) ?>,
          borderColor: '#2563eb',
          backgroundColor: 'rgba(37, 99, 235, 0.1)',
          fill: true,
          tension: 0.3,
          pointRadius: 3,
          pointHoverRadius: 5,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision: 0, font: { size: 10 } }
          },
          x: {
            ticks: { font: { size: 10 } }
          }
        }
      }
    });
  }

  // Doughnut Chart Categories
  const ctxCat = document.getElementById('chartCategories');
  if (ctxCat) {
    const catLabels = <?= json_encode(array_column($categoryStats, 'cat_name')) ?>;
    const catData   = <?= json_encode(array_column($categoryStats, 'total')) ?>;

    new Chart(ctxCat, {
      type: 'doughnut',
      data: {
        labels: catLabels,
        datasets: [{
          data: catData,
          backgroundColor: [
            '#ef4444',
            '#f59e0b',
            '#3b82f6',
            '#8b5cf6',
            '#10b981',
            '#06b6d4',
          ]
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: { boxWidth: 10, font: { size: 9.5 } }
          }
        }
      }
    });
  }
});

function copyAdminShareLink() {
  const input = document.getElementById('admin_share_link');
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(() => {
    const btn = document.getElementById('btn_admin_copy');
    const old = btn.innerText;
    btn.innerText = '✓ Tersalin!';
    btn.style.background = '#10b981';
    setTimeout(() => {
      btn.innerText = old;
      btn.style.background = '#2563eb';
    }, 2500);
  }).catch(() => {
    document.execCommand('copy');
    alert('Link berhasil disalin: ' + input.value);
  });
}
</script>

<?= $this->endSection() ?>
