<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
  <div>
    <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 4px;">
      Hasil Survei Kepuasan &amp; Evaluasi ISP Uji Coba
    </h2>
    <p style="font-size: 0.84rem; color: #64748b; margin: 0;">
      Rekapitulasi penilaian OPD untuk evaluasi penetapan penyedia internet Tahun Anggaran 2027.
    </p>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="<?= site_url('admin/surveys/forms') ?>" class="btn-admin btn-admin-outline" style="border-color: #2563eb; color: #1d4ed8; font-weight: 700;">
      📋 Kelola Multi-Survei
    </a>
    <a href="<?= site_url('admin/surveys/config') ?>" class="btn-admin btn-admin-outline" style="border-color: #7c3aed; color: #6d28d9; font-weight: 700;">
      ⚙️ Atur Form Survei
    </a>
    <button type="button" onclick="copySurveyLink()" class="btn-admin btn-admin-outline">
      🔗 Salin Link Survei
    </button>
    <a href="<?= esc($surveyUrl) ?>" target="_blank" class="btn-admin btn-admin-primary">
      📱 Buka Form Survei
    </a>
    <a href="<?= site_url('admin/surveys/export-excel?' . http_build_query(array_filter($filters))) ?>" class="btn-admin" style="background: #059669; color: #fff; font-weight: 700;">
      📥 Ekspor Excel (CSV)
    </a>
  </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar" style="margin-bottom: 16px;">
  <form action="<?= site_url('admin/surveys') ?>" method="get" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; width: 100%;">
    <?php if (!empty($forms)): ?>
    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display: block;">SURVEI / FORM:</label>
      <select name="survey_form_id" class="filter-input" style="max-width: 220px;">
        <option value="">-- Semua Survei --</option>
        <?php foreach ($forms as $fm): ?>
          <option value="<?= $fm['id'] ?>" <?= ($filters['survey_form_id'] ?? '') == $fm['id'] ? 'selected' : '' ?>>
            <?= esc($fm['title']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display: block;">ISP DIUJI:</label>
      <select name="isp_name" class="filter-input">
        <option value="">-- Semua ISP --</option>
        <?php foreach ($isps as $isp): ?>
          <option value="<?= esc($isp) ?>" <?= ($filters['isp_name'] ?? '') === $isp ? 'selected' : '' ?>><?= esc($isp) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display: block;">OPD:</label>
      <select name="opd_id" class="filter-input" style="max-width: 220px;">
        <option value="">-- Semua OPD --</option>
        <?php foreach ($opds as $opd): ?>
          <option value="<?= $opd['id'] ?>" <?= ($filters['opd_id'] ?? '') == $opd['id'] ? 'selected' : '' ?>><?= esc($opd['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label style="font-size: 10px; font-weight: 700; color: var(--admin-text-muted); display: block;">REKOMENDASI:</label>
      <select name="recommendation" class="filter-input">
        <option value="">-- Semua --</option>
        <option value="YA, LAYAK DIGUNAKAN" <?= ($filters['recommendation'] ?? '') === 'YA, LAYAK DIGUNAKAN' ? 'selected' : '' ?>>YA, LAYAK DIGUNAKAN</option>
        <option value="TIDAK LAYAK" <?= ($filters['recommendation'] ?? '') === 'TIDAK LAYAK' ? 'selected' : '' ?>>TIDAK LAYAK</option>
        <option value="TIDAK DIREKOMENDASIKAN" <?= ($filters['recommendation'] ?? '') === 'TIDAK DIREKOMENDASIKAN' ? 'selected' : '' ?>>TIDAK DIREKOMENDASIKAN</option>
      </select>
    </div>

    <button type="submit" class="btn-admin btn-admin-primary">Tampilkan</button>
    <?php if (array_filter($filters)): ?>
      <a href="<?= site_url('admin/surveys') ?>" class="btn-admin btn-admin-outline">Reset</a>
    <?php endif; ?>
  </form>
</div>

<!-- Summary Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 16px;">
  <div class="admin-card" style="padding: 14px 16px;">
    <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Responden</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-top: 4px;"><?= $stats['total'] ?></div>
  </div>
  <div class="admin-card" style="padding: 14px 16px;">
    <div style="font-size: 11px; font-weight: 700; color: #2563eb; text-transform: uppercase;">Skor Rata-rata</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #1e3a8a; margin-top: 4px;"><?= $stats['overall_avg'] ?> <span style="font-size: 0.85rem; color: #64748b;">/ 5.0</span></div>
  </div>
  <div class="admin-card" style="padding: 14px 16px; border-left: 4px solid #16a34a;">
    <div style="font-size: 11px; font-weight: 700; color: #16a34a; text-transform: uppercase;">Layak Digunakan</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #166534; margin-top: 4px;"><?= $stats['rec_yes'] ?></div>
  </div>
  <div class="admin-card" style="padding: 14px 16px; border-left: 4px solid #d97706;">
    <div style="font-size: 11px; font-weight: 700; color: #d97706; text-transform: uppercase;">Tidak Layak</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #92400e; margin-top: 4px;"><?= $stats['rec_note'] ?></div>
  </div>
  <div class="admin-card" style="padding: 14px 16px; border-left: 4px solid #dc2626;">
    <div style="font-size: 11px; font-weight: 700; color: #dc2626; text-transform: uppercase;">Tidak Direkomendasikan</div>
    <div style="font-size: 1.5rem; font-weight: 800; color: #991b1b; margin-top: 4px;"><?= $stats['rec_no'] ?></div>
  </div>
</div>

<!-- Rata-rata per Aspek -->
<div class="admin-card" style="margin-bottom: 16px;">
  <div class="admin-card-header">
    <div class="admin-card-title">Rata-Rata Skor per Aspek Penilaian (Skala 1 – 5)</div>
  </div>
  <div class="admin-card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px;">
    <?php
      $aspectLabels = [
        'spbe'       => '1. Kecepatan Akses SPBE (Jam Sibuk)',
        'meeting'    => '2. Kestabilan Rapat Daring (Zoom/Meet)',
        'updown'     => '3. Kecepatan Upload & Download',
        'concurrent' => '4. Kualitas Saat Dipakai Bersamaan',
        'response'   => '5. Kecepatan Respon Admin/Teknisi',
        'install'    => '6. Kerapian Instalasi Kabel & Perangkat',
      ];
      foreach ($aspectLabels as $k => $lbl):
        $val = $stats['aspect_avgs'][$k] ?? 0;
        $pct = min(100, round(($val / 5) * 100));
    ?>
      <div>
        <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; margin-bottom: 4px;">
          <span><?= esc($lbl) ?></span>
          <span style="color: #2563eb;"><?= $val ?> / 5</span>
        </div>
        <div style="height: 8px; background: #e2e8f0; border-radius: 99px; overflow: hidden;">
          <div style="height: 100%; width: <?= $pct ?>%; background: <?= $val >= 4 ? '#16a34a' : ($val >= 3 ? '#f59e0b' : '#dc2626') ?>;"></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Table Responses -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Daftar Jawaban Responden (<?= count($surveys) ?>)</div>
  </div>
  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 45px;">No</th>
            <th>Tanggal</th>
            <th>OPD &amp; Responden</th>
            <th>ISP Diuji</th>
            <th>Gangguan</th>
            <th>Skor Rata2</th>
            <th>Rekomendasi</th>
            <th style="text-align: center; width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($surveys)): ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 28px; color: #94a3b8;">
                Belum ada data survei masuk. Bagikan link <code><?= esc($surveyUrl) ?></code> ke grup WhatsApp OPD.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($surveys as $i => $s): ?>
              <?php
                $avg = round((
                  (int) $s['score_spbe_speed'] +
                  (int) $s['score_meeting_stability'] +
                  (int) $s['score_upload_download'] +
                  (int) $s['score_concurrent_users'] +
                  (int) $s['score_tech_response'] +
                  (int) $s['score_installation']
                ) / 6, 2);
                $rec = $s['recommendation'];
                if ($rec === 'LAYAK DENGAN CATATAN PERBAIKAN') {
                    $rec = 'TIDAK LAYAK';
                    $s['recommendation'] = 'TIDAK LAYAK';
                }
                $recBadge = $rec === 'YA, LAYAK DIGUNAKAN' ? 'SELESAI' : ($rec === 'TIDAK DIREKOMENDASIKAN' ? 'DITOLAK' : 'MENUNGGU');
                $s['avg_score'] = $avg;
              ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td style="font-size: 11px; white-space: nowrap;"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                <td>
                  <div style="font-weight: 700; color: #0f172a;"><?= esc($s['opd_name'] ?? $s['opd_name_custom'] ?? '-') ?></div>
                  <div style="font-size: 11px; color: #64748b;"><?= esc($s['respondent_name']) ?> (<?= esc($s['respondent_role']) ?>) • <?= esc($s['respondent_phone']) ?></div>
                </td>
                <td><span style="background: #ede9fe; color: #6d28d9; font-weight: 700; font-size: 11px; padding: 2px 8px; border-radius: 6px; white-space: nowrap;"><?= esc($s['isp_name']) ?></span></td>
                <td style="font-size: 11.5px;">
                  <div><strong><?= esc($s['outage_frequency']) ?></strong></div>
                  <div style="color: #64748b; font-size: 10.5px;"><?= esc($s['isp_response_speed']) ?></div>
                </td>
                <td style="white-space: nowrap;"><strong style="font-size: 13px; color: #1e3a8a;"><?= $avg ?></strong> / 5</td>
                <td><span class="badge-admin <?= $recBadge ?>"><?= esc($rec) ?></span></td>
                <td style="text-align: center; white-space: nowrap;">
                  <div style="display: inline-flex; gap: 4px;">
                    <button type="button" onclick='openSurveyDetail(<?= json_encode($s, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)' class="btn-admin btn-admin-primary btn-admin-xs">
                      👁️ Detail
                    </button>
                    <form action="<?= site_url('admin/surveys/delete/' . $s['id']) ?>" method="post" onsubmit="return confirm('Hapus data survei ini?');" style="display: inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn-admin btn-admin-danger btn-admin-xs">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Detail Jawaban Survei -->
<div id="surveyDetailModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.65); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #fff; width: 100%; max-width: 720px; max-height: 90vh; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
    <div style="padding: 14px 20px; background: #0f172a; color: #fff; display: flex; justify-content: space-between; align-items: center;">
      <div>
        <div id="sdModalTitle" style="font-weight: 800; font-size: 1rem;">Detail Jawaban Survei</div>
        <div id="sdModalSub" style="font-size: 11.5px; color: #94a3b8;"></div>
      </div>
      <button type="button" onclick="closeSurveyDetail()" style="background: none; border: none; color: #cbd5e1; font-size: 20px; cursor: pointer;">✕</button>
    </div>
    <div id="sdModalBody" style="padding: 18px 20px; overflow-y: auto; font-size: 12.5px; line-height: 1.5; color: #1e293b;"></div>
    <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; text-align: right;">
      <button type="button" onclick="closeSurveyDetail()" class="btn-admin btn-admin-outline">Tutup</button>
    </div>
  </div>
</div>

<script>
function copySurveyLink() {
  navigator.clipboard.writeText('<?= esc($surveyUrl, 'js') ?>').then(() => {
    alert('Link survei berhasil disalin: <?= esc($surveyUrl, 'js') ?>');
  });
}

function escHtml(str) {
  return String(str ?? '-').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function openSurveyDetail(s) {
  document.getElementById('sdModalTitle').innerText = (s.opd_name || s.opd_name_custom || '-') + ' — ' + (s.isp_name || '-');
  document.getElementById('sdModalSub').innerText = (s.respondent_name || '-') + ' (' + (s.respondent_role || '-') + ') • ' + (s.respondent_phone || '-') + ' • Periode: ' + (s.usage_period || '-');

  let acts = [];
  try { acts = JSON.parse(s.main_activities || '[]'); } catch(e) {}
  let extras = [];
  try { extras = JSON.parse(s.extra_answers || '[]'); } catch(e) {}

  const scores = [
    ['1. Kecepatan Akses SPBE (Jam Sibuk)', s.score_spbe_speed],
    ['2. Kestabilan Rapat Daring (Zoom/Meet)', s.score_meeting_stability],
    ['3. Kecepatan Upload & Download', s.score_upload_download],
    ['4. Kualitas Saat Dipakai Bersamaan', s.score_concurrent_users],
    ['5. Kecepatan Respon Admin/Teknisi', s.score_tech_response],
    ['6. Kerapian Instalasi Kabel & Perangkat', s.score_installation],
  ];

  let html = `
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; margin-bottom: 14px;">
      <div><strong>Jumlah Perangkat:</strong><br>${escHtml(s.device_count)}</div>
      <div><strong>Frekuensi Gangguan:</strong><br>${escHtml(s.outage_frequency)}</div>
      <div><strong>Jam Penurunan Kualitas:</strong><br>${escHtml(s.peak_slow_time)}</div>
      <div><strong>Kecepatan Respon ISP:</strong><br>${escHtml(s.isp_response_speed)}</div>
      <div style="grid-column: 1 / -1;"><strong>Aktivitas Utama:</strong><br>${acts.length ? acts.map(a => '• ' + escHtml(a)).join('<br>') : '-'}</div>
    </div>

    <div style="margin-bottom: 14px;">
      <div style="font-weight: 800; color: #0f172a; margin-bottom: 6px;">Skor Kualitas Layanan (Rata-rata: ${escHtml(s.avg_score)} / 5.0)</div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 6px;">
        ${scores.map(([lbl, val]) => `
          <div style="display:flex; justify-content:space-between; padding:6px 10px; border:1px solid #e2e8f0; border-radius:8px;">
            <span>${escHtml(lbl)}</span>
            <strong style="color:#2563eb;">${escHtml(val)} / 5</strong>
          </div>
        `).join('')}
      </div>
    </div>

    <div style="background: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 10px; padding: 12px; margin-bottom: 14px;">
      <div style="font-weight: 800; color: #5b21b6; margin-bottom: 6px;">Evaluasi Lapangan &amp; Pertanyaan Tambahan</div>
      <div><strong>Jangkauan WiFi:</strong> ${escHtml(s.wifi_coverage_area || '-')}</div>
      <div><strong>Perbandingan ISP Sebelumnya:</strong> ${escHtml(s.comparison_prev_isp || '-')}</div>
      <div><strong>Speedtest:</strong> Download ${escHtml(s.speedtest_download_mbps || '-')} Mbps | Upload ${escHtml(s.speedtest_upload_mbps || '-')} Mbps</div>
      ${s.most_needed_improvement ? `<div style="color:#b45309;"><strong>⚡ Prioritas Perbaikan:</strong> ${escHtml(s.most_needed_improvement)}</div>` : ''}
      ${extras.length ? `<div style="margin-top:8px; padding-top:8px; border-top:1px dashed #c4b5fd;">
        ${extras.map(ex => `<div style="margin-bottom:5px;"><strong>${escHtml(ex.label)}:</strong><br><span style="color:#0f172a;">${escHtml(ex.answer)}</span></div>`).join('')}
      </div>` : ''}
    </div>

    <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px;">
      <div><strong>Rekomendasi 2027:</strong> <span style="font-weight:800;">${escHtml(s.recommendation)}</span></div>
      <div style="margin-top:4px;"><strong>Catatan Khusus / Keluhan:</strong><br>${escHtml(s.notes || '-')}</div>
    </div>
  `;

  document.getElementById('sdModalBody').innerHTML = html;
  document.getElementById('surveyDetailModal').style.display = 'flex';
}

function closeSurveyDetail() {
  document.getElementById('surveyDetailModal').style.display = 'none';
}
</script>

<?= $this->endSection() ?>
