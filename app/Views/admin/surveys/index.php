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
        <option value="LAYAK DENGAN CATATAN PERBAIKAN" <?= ($filters['recommendation'] ?? '') === 'LAYAK DENGAN CATATAN PERBAIKAN' ? 'selected' : '' ?>>LAYAK DENGAN CATATAN</option>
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
    <div style="font-size: 11px; font-weight: 700; color: #d97706; text-transform: uppercase;">Layak dgn Catatan</div>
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
            <th>No</th>
            <th>Tanggal</th>
            <th>OPD &amp; Responden</th>
            <th>ISP Diuji</th>
            <th>Gangguan &amp; Respon</th>
            <th>Skor Rata2</th>
            <th>Rekomendasi</th>
            <th>Catatan / Perbaikan</th>
            <th style="text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($surveys)): ?>
            <tr>
              <td colspan="9" style="text-align: center; padding: 28px; color: #94a3b8;">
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
                $recBadge = $rec === 'YA, LAYAK DIGUNAKAN' ? 'SELESAI' : ($rec === 'TIDAK DIREKOMENDASIKAN' ? 'DITOLAK' : 'MENUNGGU');
              ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td style="font-size: 11px; white-space: nowrap;"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                <td>
                  <div style="font-weight: 700; color: #0f172a;"><?= esc($s['opd_name'] ?? $s['opd_name_custom'] ?? '-') ?></div>
                  <div style="font-size: 11px; color: #64748b;"><?= esc($s['respondent_name']) ?> (<?= esc($s['respondent_role']) ?>) • <?= esc($s['respondent_phone']) ?></div>
                </td>
                <td><span style="background: #ede9fe; color: #6d28d9; font-weight: 700; font-size: 11px; padding: 2px 8px; border-radius: 6px;"><?= esc($s['isp_name']) ?></span></td>
                <td style="font-size: 11.5px;">
                  <div>Gangguan: <strong><?= esc($s['outage_frequency']) ?></strong></div>
                  <div style="color: #64748b;">Respon: <?= esc($s['isp_response_speed']) ?></div>
                </td>
                <td><strong style="font-size: 13px; color: #1e3a8a;"><?= $avg ?></strong> / 5</td>
                <td><span class="badge-admin <?= $recBadge ?>"><?= esc($rec) ?></span></td>
                <td style="max-width: 240px; font-size: 11.5px;">
                  <?php if (!empty($s['most_needed_improvement'])): ?>
                    <div style="color: #b45309; font-weight: 600;">⚡ <?= esc($s['most_needed_improvement']) ?></div>
                  <?php endif; ?>
                  <div><?= esc($s['notes'] ?: '-') ?></div>
                  <?php
                    $extraArr = json_decode((string) ($s['extra_answers'] ?? '[]'), true);
                    if (is_array($extraArr) && !empty($extraArr)):
                  ?>
                    <div style="margin-top: 4px; padding-top: 4px; border-top: 1px dashed #e2e8f0; font-size: 10.5px; color: #475569;">
                      <?php foreach ($extraArr as $ea): ?>
                        <div>• <strong><?= esc($ea['label'] ?? '') ?>:</strong> <?= esc($ea['answer'] ?? '') ?></div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td style="text-align: center;">
                  <form action="<?= site_url('admin/surveys/delete/' . $s['id']) ?>" method="post" onsubmit="return confirm('Hapus data survei ini?');" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-admin btn-admin-danger btn-admin-xs">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function copySurveyLink() {
  navigator.clipboard.writeText('<?= esc($surveyUrl, 'js') ?>').then(() => {
    alert('Link survei berhasil disalin: <?= esc($surveyUrl, 'js') ?>');
  });
}
</script>

<?= $this->endSection() ?>
