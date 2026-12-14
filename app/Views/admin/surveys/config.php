<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
  <div>
    <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 4px;">
      Konfigurasi Dinamis Form Survei ISP
    </h2>
    <p style="font-size: 0.84rem; color: #64748b; margin: 0;">
      <?php if (!empty($surveyForm)): ?>
        Sedang mengedit: <strong><?= esc($surveyForm['title']) ?></strong> (Link: <code><?= esc($surveyUrl) ?></code>)
      <?php else: ?>
        Ubah judul, periode, opsi pilihan, 6 aspek penilaian, hingga tambah pertanyaan dinamis dengan logika kondisional tanpa menyentuh kode.
      <?php endif; ?>
    </p>
  </div>
  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="<?= site_url('admin/surveys/forms') ?>" class="btn-admin btn-admin-outline">📋 Daftar Multi-Survei</a>
    <a href="<?= site_url('admin/surveys') ?>" class="btn-admin btn-admin-outline">← Hasil Survei</a>
    <a href="<?= esc($surveyUrl) ?>" target="_blank" class="btn-admin btn-admin-primary">📱 Pratinjau Form</a>
    <form action="<?= site_url('admin/surveys/reset-config') ?>" method="post" onsubmit="return confirm('Kembalikan seluruh isi form ke pengaturan default dokumen resmi?');" style="display:inline;">
      <?= csrf_field() ?>
      <input type="hidden" name="survey_form_id" value="<?= esc($surveyForm['id'] ?? '') ?>">
      <button type="submit" class="btn-admin btn-admin-danger">↺ Reset Default</button>
    </form>
  </div>
</div>

<form action="<?= site_url('admin/surveys/save-config') ?>" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="survey_form_id" value="<?= esc($surveyForm['id'] ?? '') ?>">

  <!-- 1. Header & Identitas -->
  <div class="admin-card" style="margin-bottom: 16px;">
    <div class="admin-card-header">
      <div class="admin-card-title">1. Header, Periode &amp; Chip ISP Cepat</div>
    </div>
    <div class="admin-card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px;">
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Judul Form Survei</label>
        <input type="text" name="survey_title" class="filter-input" style="width: 100%;" value="<?= esc($cfg['survey_title']) ?>" required>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Label Periode (mis. Desember 2026 / Januari 2027)</label>
        <input type="text" name="period_label" class="filter-input" style="width: 100%;" value="<?= esc($cfg['period_label']) ?>" required>
      </div>
      <div style="grid-column: 1 / -1;">
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">ISP yang Diuji (Terkunci oleh Admin)</label>
        <input type="text" name="fixed_isp" class="filter-input" style="width: 100%; border-color: #7c3aed;" value="<?= esc($cfg['fixed_isp'] ?? '') ?>" placeholder="Contoh: Pricom (kosongkan jika responden boleh memilih ISP)">
        <small style="color: #64748b; font-size: 11px;">Jika diisi (mis. <strong>Pricom</strong>), di form publik tidak ada pilihan ISP lain dan responden tidak bisa mengubahnya.</small>
      </div>
      <div style="grid-column: 1 / -1;">
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Subjudul / Keterangan Singkat</label>
        <textarea name="survey_subtitle" class="filter-input" style="width: 100%;" rows="2"><?= esc($cfg['survey_subtitle']) ?></textarea>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Chip Pilihan Cepat ISP (1 baris = 1 ISP)</label>
        <textarea name="isp_chips" class="filter-input" style="width: 100%;" rows="4"><?= esc(implode("\n", $cfg['isp_chips'] ?? [])) ?></textarea>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Opsi Jabatan / Peran Responden (1 baris = 1 opsi)</label>
        <textarea name="role_options" class="filter-input" style="width: 100%;" rows="4"><?= esc(implode("\n", $cfg['role_options'] ?? [])) ?></textarea>
      </div>
    </div>
  </div>

  <!-- 2. Bagian II -->
  <div class="admin-card" style="margin-bottom: 16px;">
    <div class="admin-card-header">
      <div class="admin-card-title">2. Bagian II — Pola Penggunaan &amp; Riwayat Gangguan (1 baris = 1 opsi)</div>
    </div>
    <div class="admin-card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 14px;">
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Pertanyaan Jumlah Perangkat</label>
        <input type="text" name="q_device_label" class="filter-input" style="width: 100%; margin-bottom: 6px;" value="<?= esc($cfg['q_device_label']) ?>">
        <textarea name="device_options" class="filter-input" style="width: 100%;" rows="4"><?= esc(implode("\n", $cfg['device_options'] ?? [])) ?></textarea>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Pertanyaan Aktivitas Utama (Multi-pilih)</label>
        <input type="text" name="q_activity_label" class="filter-input" style="width: 100%; margin-bottom: 6px;" value="<?= esc($cfg['q_activity_label']) ?>">
        <textarea name="activity_options" class="filter-input" style="width: 100%;" rows="4"><?= esc(implode("\n", $cfg['activity_options'] ?? [])) ?></textarea>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Pertanyaan Frekuensi Gangguan</label>
        <input type="text" name="q_outage_label" class="filter-input" style="width: 100%; margin-bottom: 6px;" value="<?= esc($cfg['q_outage_label']) ?>">
        <textarea name="outage_options" class="filter-input" style="width: 100%;" rows="4"><?= esc(implode("\n", $cfg['outage_options'] ?? [])) ?></textarea>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Pertanyaan Jam Penurunan Kualitas</label>
        <input type="text" name="q_slow_label" class="filter-input" style="width: 100%; margin-bottom: 6px;" value="<?= esc($cfg['q_slow_label']) ?>">
        <textarea name="slow_options" class="filter-input" style="width: 100%;" rows="4"><?= esc(implode("\n", $cfg['slow_options'] ?? [])) ?></textarea>
      </div>
      <div style="grid-column: 1 / -1;">
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Pertanyaan Kecepatan Respon Penyedia</label>
        <input type="text" name="q_response_label" class="filter-input" style="width: 100%; margin-bottom: 6px;" value="<?= esc($cfg['q_response_label']) ?>">
        <textarea name="response_options" class="filter-input" style="width: 100%;" rows="3"><?= esc(implode("\n", $cfg['response_options'] ?? [])) ?></textarea>
      </div>
    </div>
  </div>

  <!-- 3. Bagian III: 6 Aspek & Skala -->
  <div class="admin-card" style="margin-bottom: 16px;">
    <div class="admin-card-header">
      <div class="admin-card-title">3. Bagian III — 6 Aspek Penilaian &amp; Label Skala (1–5)</div>
    </div>
    <div class="admin-card-body">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 12px; margin-bottom: 14px;">
        <?php $idx = 1; foreach ($cfg['aspects'] as $aKey => $aText): ?>
          <div>
            <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Aspek #<?= $idx++ ?></label>
            <input type="text" name="aspects[<?= esc($aKey) ?>]" class="filter-input" style="width: 100%;" value="<?= esc($aText) ?>" required>
          </div>
        <?php endforeach; ?>
      </div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; padding-top: 12px; border-top: 1px solid #e2e8f0;">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <div>
            <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 4px;">Label Skor <?= $i ?></label>
            <input type="text" name="scale_labels[<?= $i ?>]" class="filter-input" style="width: 100%;" value="<?= esc($cfg['scale_labels'][$i] ?? '') ?>" required>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <!-- 4. Pertanyaan Tambahan & Smart Custom Question Builder -->
  <div class="admin-card" style="margin-bottom: 16px;">
    <div class="admin-card-header" style="display: flex; justify-content: space-between; align-items: center;">
      <div class="admin-card-title">4. Pertanyaan Tambahan &amp; Smart Conditional Questions</div>
      <button type="button" onclick="addCustomQuestion()" class="btn-admin btn-admin-primary btn-admin-xs">+ Tambah Pertanyaan Kustom</button>
    </div>
    <div class="admin-card-body">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 10px; margin-bottom: 14px; padding: 12px; background: #f8fafc; border-radius: 8px;">
        <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
          <input type="checkbox" name="show_wifi_coverage" value="1" <?= !empty($cfg['show_wifi_coverage']) ? 'checked' : '' ?>>
          Tampilkan Jangkauan Sinyal WiFi
        </label>
        <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
          <input type="checkbox" name="show_comparison_prev" value="1" <?= !empty($cfg['show_comparison_prev']) ? 'checked' : '' ?>>
          Tampilkan Perbandingan ISP Sebelumnya
        </label>
        <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
          <input type="checkbox" name="show_speedtest" value="1" <?= !empty($cfg['show_speedtest']) ? 'checked' : '' ?>>
          Tampilkan Input Speedtest (Mbps)
        </label>
        <label style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
          <input type="checkbox" name="show_dynamic_improvement" value="1" <?= !empty($cfg['show_dynamic_improvement']) ? 'checked' : '' ?>>
          Tampilkan Prioritas Perbaikan Dinamis
        </label>
      </div>

      <div style="margin-bottom: 16px;">
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Chip Prioritas Perbaikan (1 baris = 1 chip)</label>
        <textarea name="improvement_chips" class="filter-input" style="width: 100%;" rows="3"><?= esc(implode("\n", $cfg['improvement_chips'] ?? [])) ?></textarea>
      </div>

      <div style="margin-bottom: 16px;">
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Pertanyaan Rekomendasi Akhir (Bagian IV)</label>
        <input type="text" name="rec_question" class="filter-input" style="width: 100%;" value="<?= esc($cfg['rec_question']) ?>" required>
      </div>

      <h4 style="font-size: 13px; font-weight: 800; color: #0f172a; margin: 14px 0 8px;">Daftar Pertanyaan Kustom Dinamis</h4>
      <div id="customQuestionsList" style="display: flex; flex-direction: column; gap: 10px;">
        <?php foreach ($cfg['custom_questions'] ?? [] as $cq): ?>
          <div class="cq-row" style="border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px; background: #fff; display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr auto; gap: 8px; align-items: end;">
            <input type="hidden" name="cq_id[]" value="<?= esc($cq['id'] ?? '') ?>">
            <div>
              <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Teks Pertanyaan *</label>
              <input type="text" name="cq_label[]" class="filter-input" style="width: 100%;" value="<?= esc($cq['label'] ?? '') ?>" required>
            </div>
            <div>
              <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Tipe Input</label>
              <select name="cq_type[]" class="filter-input" style="width: 100%;">
                <?php foreach (['text' => 'Isian Singkat', 'textarea' => 'Paragraf', 'radio' => 'Pilihan Tunggal', 'checkbox' => 'Pilih Banyak', 'rating' => 'Skor 1-5'] as $tKey => $tLbl): ?>
                  <option value="<?= $tKey ?>" <?= ($cq['type'] ?? 'text') === $tKey ? 'selected' : '' ?>><?= $tLbl ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Kondisi Tampil (Cerdas)</label>
              <select name="cq_condition[]" class="filter-input" style="width: 100%;">
                <?php foreach (['always' => 'Selalu Tampil', 'if_outage' => 'Jika Ada Gangguan', 'if_low_score' => 'Jika Skor < 4', 'if_not_recommended' => 'Jika Ada Catatan/Ditolak'] as $cKey => $cLbl): ?>
                  <option value="<?= $cKey ?>" <?= ($cq['condition'] ?? 'always') === $cKey ? 'selected' : '' ?>><?= $cLbl ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Opsi (pisahkan koma, utk Radio/Checkbox)</label>
              <input type="text" name="cq_options[]" class="filter-input" style="width: 100%;" value="<?= esc(implode(', ', $cq['options'] ?? [])) ?>" placeholder="Opsi A, Opsi B, Opsi C">
            </div>
            <div style="display: flex; gap: 6px; align-items: center;">
              <label style="font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 4px; white-space: nowrap;">
                <input type="hidden" name="cq_required[]" value="<?= !empty($cq['required']) ? '1' : '0' ?>">
                <input type="checkbox" <?= !empty($cq['required']) ? 'checked' : '' ?> onchange="this.previousElementSibling.value = this.checked ? '1' : '0'"> Wajib
              </label>
              <button type="button" onclick="this.closest('.cq-row').remove()" class="btn-admin btn-admin-danger btn-admin-xs">✕</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div style="display: flex; justify-content: flex-end; gap: 10px;">
    <button type="submit" class="btn-admin btn-admin-primary" style="padding: 12px 24px; font-size: 0.95rem;">
      💾 Simpan Konfigurasi Form Survei
    </button>
  </div>
</form>

<script>
function addCustomQuestion() {
  const wrap = document.getElementById('customQuestionsList');
  const row = document.createElement('div');
  row.className = 'cq-row';
  row.style.cssText = 'border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px; background: #fff; display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr auto; gap: 8px; align-items: end;';
  row.innerHTML = `
    <input type="hidden" name="cq_id[]" value="">
    <div>
      <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Teks Pertanyaan *</label>
      <input type="text" name="cq_label[]" class="filter-input" style="width: 100%;" placeholder="Contoh: Apakah butuh tambahan Access Point?" required>
    </div>
    <div>
      <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Tipe Input</label>
      <select name="cq_type[]" class="filter-input" style="width: 100%;">
        <option value="text">Isian Singkat</option>
        <option value="textarea">Paragraf</option>
        <option value="radio">Pilihan Tunggal</option>
        <option value="checkbox">Pilih Banyak</option>
        <option value="rating">Skor 1-5</option>
      </select>
    </div>
    <div>
      <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Kondisi Tampil (Cerdas)</label>
      <select name="cq_condition[]" class="filter-input" style="width: 100%;">
        <option value="always">Selalu Tampil</option>
        <option value="if_outage">Jika Ada Gangguan</option>
        <option value="if_low_score">Jika Skor &lt; 4</option>
        <option value="if_not_recommended">Jika Ada Catatan/Ditolak</option>
      </select>
    </div>
    <div>
      <label style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 3px;">Opsi (pisahkan koma)</label>
      <input type="text" name="cq_options[]" class="filter-input" style="width: 100%;" placeholder="Ya, Tidak">
    </div>
    <div style="display: flex; gap: 6px; align-items: center;">
      <label style="font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 4px; white-space: nowrap;">
        <input type="hidden" name="cq_required[]" value="0">
        <input type="checkbox" onchange="this.previousElementSibling.value = this.checked ? '1' : '0'"> Wajib
      </label>
      <button type="button" onclick="this.closest('.cq-row').remove()" class="btn-admin btn-admin-danger btn-admin-xs">✕</button>
    </div>
  `;
  wrap.appendChild(row);
}
</script>

<?= $this->endSection() ?>
