<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<style>
  .sv-wrap { max-width: 680px; margin: 0 auto; padding: 12px 12px 80px; }
  .sv-progress-sticky {
    position: sticky; top: 64px; z-index: 40;
    background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
    border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px;
    margin-bottom: 14px; box-shadow: 0 4px 12px rgba(15,23,42,0.06);
  }
  .sv-progress-bar-bg { height: 7px; background: #e2e8f0; border-radius: 99px; overflow: hidden; margin-top: 6px; }
  .sv-progress-bar-fill { height: 100%; width: 0%; background: linear-gradient(90deg, #2563eb, #0ea5e9); border-radius: 99px; transition: width 0.25s ease; }

  .sv-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    color: #fff; border-radius: 16px; padding: 20px 18px; margin-bottom: 16px;
    box-shadow: 0 10px 25px rgba(30,58,138,0.18);
  }
  .sv-card {
    background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
    padding: 18px 16px; margin-bottom: 16px;
    box-shadow: 0 2px 8px rgba(15,23,42,0.04);
  }
  .sv-sec-badge {
    display: inline-block; font-size: 11px; font-weight: 800; letter-spacing: 0.05em;
    text-transform: uppercase; color: #1d4ed8; background: #dbeafe;
    padding: 4px 10px; border-radius: 99px; margin-bottom: 8px;
  }
  .sv-sec-title { font-size: 1.05rem; font-weight: 800; color: #0f172a; margin: 0 0 14px; }
  .sv-field { margin-bottom: 14px; }
  .sv-label { display: block; font-size: 0.85rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; line-height: 1.35; }
  .sv-req { color: #ef4444; }
  .sv-input, .sv-select, .sv-textarea {
    width: 100%; padding: 11px 12px; border: 1.5px solid #cbd5e1; border-radius: 10px;
    font-size: 0.94rem; color: #0f172a; background: #fff; transition: border-color 0.15s, box-shadow 0.15s;
    box-sizing: border-box;
  }
  .sv-input:focus, .sv-select:focus, .sv-textarea:focus {
    outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
  }

  /* Tap-friendly option grids */
  .sv-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
  .sv-grid-1 { display: grid; grid-template-columns: 1fr; gap: 8px; }
  @media (max-width: 420px) { .sv-grid-2 { grid-template-columns: 1fr; } }

  .sv-opt { position: relative; display: block; cursor: pointer; }
  .sv-opt input { position: absolute; opacity: 0; pointer-events: none; }
  .sv-opt-box {
    display: flex; align-items: center; gap: 8px; padding: 11px 12px;
    border: 1.5px solid #cbd5e1; border-radius: 10px; background: #f8fafc;
    font-size: 0.86rem; font-weight: 600; color: #334155; transition: all 0.15s;
    min-height: 44px;
  }
  .sv-opt input:checked + .sv-opt-box {
    border-color: #2563eb; background: #eff6ff; color: #1e3a8a;
    box-shadow: 0 2px 6px rgba(37,99,235,0.16);
  }

  /* Chip pills */
  .sv-chips { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 8px; }
  .sv-chip {
    border: 1.5px solid #cbd5e1; background: #f8fafc; color: #334155;
    padding: 6px 12px; border-radius: 99px; font-size: 0.8rem; font-weight: 700;
    cursor: pointer; transition: all 0.15s;
  }
  .sv-chip.active { border-color: #2563eb; background: #2563eb; color: #fff; }

  /* Rating 1-5 tap buttons */
  .sv-rate-item {
    border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; margin-bottom: 10px;
    background: #fafafa;
  }
  .sv-rate-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-top: 8px; }
  .sv-rate-btn { position: relative; cursor: pointer; }
  .sv-rate-btn input { position: absolute; opacity: 0; pointer-events: none; }
  .sv-rate-pill {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 8px 4px; border: 1.5px solid #cbd5e1; border-radius: 10px; background: #fff;
    font-weight: 800; font-size: 0.95rem; color: #475569; transition: all 0.15s;
  }
  .sv-rate-pill small { font-size: 9.5px; font-weight: 600; margin-top: 2px; text-align: center; line-height: 1.1; }
  .sv-rate-btn input:checked + .sv-rate-pill.r1 { border-color: #dc2626; background: #fef2f2; color: #dc2626; }
  .sv-rate-btn input:checked + .sv-rate-pill.r2 { border-color: #ea580c; background: #fff7ed; color: #ea580c; }
  .sv-rate-btn input:checked + .sv-rate-pill.r3 { border-color: #d97706; background: #fffbeb; color: #d97706; }
  .sv-rate-btn input:checked + .sv-rate-pill.r4 { border-color: #0284c7; background: #f0f9ff; color: #0284c7; }
  .sv-rate-btn input:checked + .sv-rate-pill.r5 { border-color: #16a34a; background: #f0fdf4; color: #16a34a; }

  /* Recommendation cards */
  .sv-rec-box {
    display: flex; align-items: center; gap: 10px; padding: 13px 14px;
    border: 1.5px solid #cbd5e1; border-radius: 12px; background: #fff;
    font-weight: 700; font-size: 0.88rem; transition: all 0.15s;
  }
  .sv-opt input:checked + .sv-rec-box.rec-yes { border-color: #16a34a; background: #f0fdf4; color: #166534; }
  .sv-opt input:checked + .sv-rec-box.rec-note { border-color: #d97706; background: #fffbeb; color: #92400e; }
  .sv-opt input:checked + .sv-rec-box.rec-no { border-color: #dc2626; background: #fef2f2; color: #991b1b; }

  .sv-dynamic-box {
    display: none; background: #fffbeb; border: 1.5px dashed #f59e0b;
    border-radius: 12px; padding: 14px; margin-top: 12px;
  }
  .sv-submit-btn {
    width: 100%; padding: 15px; border: none; border-radius: 12px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff;
    font-size: 1rem; font-weight: 800; cursor: pointer;
    box-shadow: 0 8px 20px rgba(37,99,235,0.28);
  }
</style>

<div class="sv-wrap">
  <!-- Hero Header -->
  <div class="sv-hero">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
      <img src="<?= base_url('assets/img/logo-polman.png') ?>" alt="Logo Polman" style="width: 44px; height: 44px; object-fit: contain; background: #fff; border-radius: 10px; padding: 4px;">
      <div>
        <div style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.06em; color: #93c5fd; text-transform: uppercase;">
          Diskominfo SP • Kab. Polewali Mandar
        </div>
        <h1 style="font-size: 1.15rem; font-weight: 800; margin: 2px 0 0; line-height: 1.25;">
          Kuesioner Survei Kepuasan &amp; Evaluasi Layanan Internet Uji Coba
        </h1>
      </div>
    </div>
    <p style="font-size: 0.82rem; color: #dbeafe; margin: 0 0 12px; line-height: 1.45;">
      Evaluasi objektif kualitas layanan internet penyedia selama masa uji coba (Desember 2026) sebelum penetapan penyedia Tahun Anggaran 2027.
    </p>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
      <button type="button" onclick="copySurveyLink()" style="background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.28); padding: 6px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 700; cursor: pointer;">
        🔗 Salin Link Survei
      </button>
      <a href="https://api.whatsapp.com/send?text=<?= urlencode("Mohon kesediaannya mengisi Survei Evaluasi Layanan Internet Uji Coba (Desember 2026) Diskominfo SP Kab. Polewali Mandar:\n" . $shareUrl) ?>" target="_blank" style="background: #16a34a; color: #fff; text-decoration: none; padding: 6px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;">
        📲 Bagikan ke WA
      </a>
    </div>
  </div>

  <!-- Sticky Progress Bar -->
  <div class="sv-progress-sticky">
    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; font-weight: 700; color: #334155;">
      <span>Progres Pengisian Survei</span>
      <span id="svProgressText" style="color: #2563eb;">0% selesai</span>
    </div>
    <div class="sv-progress-bar-bg">
      <div id="svProgressFill" class="sv-progress-bar-fill"></div>
    </div>
  </div>

  <?php if (session()->getFlashdata('errors')): ?>
    <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
      <strong>Mohon lengkapi data berikut:</strong>
      <ul style="margin: 6px 0 0; padding-left: 18px;">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form id="surveyForm" action="<?= site_url('survei/kirim') ?>" method="post">
    <?= csrf_field() ?>

    <!-- I. IDENTITAS OPD & RESPONDEN -->
    <div class="sv-card">
      <span class="sv-sec-badge">Bagian I</span>
      <h2 class="sv-sec-title">Identitas OPD &amp; Responden</h2>

      <div class="sv-field">
        <label class="sv-label" for="opd_id">Nama OPD / Unit Kerja <span class="sv-req">*</span></label>
        <select name="opd_id" id="opd_id" class="sv-select" required>
          <option value="">-- Pilih OPD Kabupaten Polewali Mandar --</option>
          <?php foreach ($opds as $opd): ?>
            <option value="<?= $opd['id'] ?>" <?= old('opd_id') == $opd['id'] ? 'selected' : '' ?>>
              <?= esc($opd['name']) ?><?= !empty($opd['code']) ? ' (' . esc($opd['code']) . ')' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="sv-field">
        <label class="sv-label" for="isp_name">Nama Penyedia (ISP) yang Diuji <span class="sv-req">*</span></label>
        <div class="sv-chips" id="ispChips">
          <?php
            $chipList = array_unique(array_merge($providers ?? [], ['Iconnet', 'Biznet', 'MyRepublic', 'Starlink', 'Telkom']));
            foreach ($chipList as $prov):
              $isAct = strcasecmp((string) old('isp_name', $preselectedIsp), $prov) === 0;
          ?>
            <button type="button" class="sv-chip <?= $isAct ? 'active' : '' ?>" onclick="pickIsp('<?= esc($prov, 'js') ?>', this)">
              <?= esc($prov) ?>
            </button>
          <?php endforeach; ?>
        </div>
        <input type="text" name="isp_name" id="isp_name" class="sv-input" value="<?= esc(old('isp_name', $preselectedIsp)) ?>" placeholder="Pilih di atas atau ketik nama ISP yang diuji..." required>
      </div>

      <div class="sv-field">
        <label class="sv-label" for="respondent_name">Nama Pengisi Survei <span class="sv-req">*</span></label>
        <input type="text" name="respondent_name" id="respondent_name" class="sv-input" value="<?= esc(old('respondent_name')) ?>" placeholder="Nama lengkap Anda" required>
      </div>

      <div class="sv-field">
        <label class="sv-label">Jabatan / Peran <span class="sv-req">*</span></label>
        <div class="sv-grid-2">
          <label class="sv-opt">
            <input type="radio" name="respondent_role" value="Admin IT OPD" <?= old('respondent_role') === 'Admin IT OPD' ? 'checked' : '' ?> required>
            <span class="sv-opt-box">💻 Admin IT OPD</span>
          </label>
          <label class="sv-opt">
            <input type="radio" name="respondent_role" value="Staf / Pengguna" <?= old('respondent_role') === 'Staf / Pengguna' ? 'checked' : '' ?> required>
            <span class="sv-opt-box">👤 Staf / Pengguna</span>
          </label>
        </div>
      </div>

      <div class="sv-field">
        <label class="sv-label" for="respondent_phone">Nomor HP / WhatsApp <span class="sv-req">*</span></label>
        <input type="tel" name="respondent_phone" id="respondent_phone" class="sv-input" value="<?= esc(old('respondent_phone')) ?>" placeholder="0812xxxxxxxx" required>
      </div>

      <div class="sv-field" style="margin-bottom: 0;">
        <label class="sv-label">Periode Penggunaan Uji Coba</label>
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
          <input type="number" name="period_start" min="1" max="31" value="<?= esc(old('period_start', '1')) ?>" class="sv-input" style="width: 72px; text-align: center;">
          <span style="font-size: 0.86rem; font-weight: 600; color: #475569;">s.d.</span>
          <input type="number" name="period_end" min="1" max="31" value="<?= esc(old('period_end', date('j'))) ?>" class="sv-input" style="width: 72px; text-align: center;">
          <span style="font-size: 0.88rem; font-weight: 700; color: #0f172a;">Desember 2026</span>
        </div>
      </div>
    </div>

    <!-- II. POLA PENGGUNAAN & RIWAYAT GANGGUAN -->
    <div class="sv-card">
      <span class="sv-sec-badge">Bagian II</span>
      <h2 class="sv-sec-title">Pola Penggunaan &amp; Riwayat Gangguan Selama Uji Coba</h2>

      <div class="sv-field">
        <label class="sv-label">1. Perkiraan jumlah perangkat/komputer aktif terhubung bersamaan di kantor OPD Anda <span class="sv-req">*</span></label>
        <div class="sv-grid-2">
          <?php foreach (['< 15 perangkat', '15 - 30 perangkat', '31 - 50 perangkat', '> 50 perangkat'] as $dev): ?>
            <label class="sv-opt">
              <input type="radio" name="device_count" value="<?= $dev ?>" <?= old('device_count') === $dev ? 'checked' : '' ?> required>
              <span class="sv-opt-box"><?= $dev ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sv-field">
        <label class="sv-label">2. Aktivitas utama yang paling sering menggunakan koneksi internet di OPD (boleh pilih lebih dari satu)</label>
        <div class="sv-grid-1">
          <?php
            $acts = [
              'Aplikasi SPBE / Sistem Pemerintahan (SIPD, SRIKANDI, E-Kinerja, dll)',
              'Rapat Daring (Zoom / Google Meet / Video Conference)',
              'Layanan Publik Loket / Pelayanan Masyarakat',
              'Pengiriman / Unggah-Unduh Dokumen Kerja & Email',
            ];
            $oldActs = old('main_activities') ?? [];
            foreach ($acts as $act):
          ?>
            <label class="sv-opt">
              <input type="checkbox" name="main_activities[]" value="<?= esc($act) ?>" <?= in_array($act, $oldActs, true) ? 'checked' : '' ?>>
              <span class="sv-opt-box">✓ <?= esc($act) ?></span>
            </label>
          <?php endforeach; ?>
          <input type="text" name="main_activities_other" class="sv-input" value="<?= esc(old('main_activities_other')) ?>" placeholder="Aktivitas lainnya (opsional)...">
        </div>
      </div>

      <div class="sv-field">
        <label class="sv-label">3. Berapa kali terjadi gangguan koneksi (putus total / melambat parah) selama masa uji coba? <span class="sv-req">*</span></label>
        <div class="sv-grid-2">
          <?php foreach (['Tidak pernah (0 kali)', '1 - 2 kali', '3 - 5 kali', 'Lebih dari 5 kali'] as $freq): ?>
            <label class="sv-opt">
              <input type="radio" name="outage_frequency" value="<?= $freq ?>" <?= old('outage_frequency') === $freq ? 'checked' : '' ?> onchange="handleDynamicQuestions()" required>
              <span class="sv-opt-box"><?= $freq ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sv-field">
        <label class="sv-label">4. Pada jam berapa penurunan kualitas internet paling sering dirasakan di kantor OPD? <span class="sv-req">*</span></label>
        <div class="sv-grid-2">
          <?php foreach (['Pagi (08.00 - 11.00)', 'Siang (11.00 - 14.00)', 'Sore (14.00 - 16.30)', 'Stabil sepanjang hari'] as $jam): ?>
            <label class="sv-opt">
              <input type="radio" name="peak_slow_time" value="<?= $jam ?>" <?= old('peak_slow_time') === $jam ? 'checked' : '' ?> required>
              <span class="sv-opt-box"><?= $jam ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sv-field" style="margin-bottom: 0;">
        <label class="sv-label">5. Jika pernah melapor gangguan ke penyedia (ISP), bagaimana kecepatan respon dan penanganannya? <span class="sv-req">*</span></label>
        <div class="sv-grid-2">
          <?php foreach (['Sangat cepat (< 1 jam)', 'Cukup cepat (1 - 4 jam)', 'Lambat (> 4 jam / keesokan hari)', 'Tidak pernah melapor'] as $resp): ?>
            <label class="sv-opt">
              <input type="radio" name="isp_response_speed" value="<?= $resp ?>" <?= old('isp_response_speed') === $resp ? 'checked' : '' ?> onchange="handleDynamicQuestions()" required>
              <span class="sv-opt-box"><?= $resp ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- PERTANYAAN TAMBAHAN DINAMIS (KHUSUS MOBILE & EVALUASI LAPANGAN) -->
    <div class="sv-card">
      <span class="sv-sec-badge" style="background: #ede9fe; color: #6d28d9;">Pertanyaan Tambahan</span>
      <h2 class="sv-sec-title">Evaluasi Pengalaman Lapangan (Cepat via HP)</h2>

      <div class="sv-field">
        <label class="sv-label">Jangkauan sinyal WiFi / jaringan lokal penyedia di ruangan kerja</label>
        <div class="sv-grid-1">
          <?php foreach (['Merata di seluruh ruangan', 'Sebagian ruangan sinyalnya lemah', 'Banyak titik blank spot / perlu tambahan AP'] as $cov): ?>
            <label class="sv-opt">
              <input type="radio" name="wifi_coverage_area" value="<?= $cov ?>" <?= old('wifi_coverage_area') === $cov ? 'checked' : '' ?>>
              <span class="sv-opt-box">📶 <?= $cov ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sv-field">
        <label class="sv-label">Dibandingkan dengan ISP sebelumnya, bagaimana performa ISP uji coba ini?</label>
        <div class="sv-grid-2">
          <?php foreach (['Jauh lebih baik', 'Lebih baik', 'Sama saja', 'Lebih buruk'] as $cmp): ?>
            <label class="sv-opt">
              <input type="radio" name="comparison_prev_isp" value="<?= $cmp ?>" <?= old('comparison_prev_isp') === $cmp ? 'checked' : '' ?>>
              <span class="sv-opt-box"><?= $cmp ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sv-field" style="margin-bottom: 0;">
        <label class="sv-label">Hasil Speedtest di HP/PC saat ini (Opsional)</label>
        <div class="sv-grid-2">
          <input type="number" step="0.01" name="speedtest_download_mbps" class="sv-input" value="<?= esc(old('speedtest_download_mbps')) ?>" placeholder="Download (Mbps), mis. 45.5">
          <input type="number" step="0.01" name="speedtest_upload_mbps" class="sv-input" value="<?= esc(old('speedtest_upload_mbps')) ?>" placeholder="Upload (Mbps), mis. 20.1">
        </div>
      </div>

      <!-- Muncul dinamis jika ada gangguan / respon lambat / skor rendah -->
      <div id="dynamicImprovementBox" class="sv-dynamic-box">
        <label class="sv-label" style="color: #92400e;">⚡ Karena ada kendala/catatan selama uji coba, apa prioritas utama yang perlu diperbaiki penyedia?</label>
        <div class="sv-chips" style="margin-bottom: 8px;">
          <?php foreach (['Bandwidth kurang saat jam sibuk', 'Sering putus / RTO', 'Jangkauan WiFi belum merata', 'Respon teknisi lambat', 'Kerapian kabel & perangkat'] as $imp): ?>
            <button type="button" class="sv-chip" onclick="pickImprovement('<?= esc($imp, 'js') ?>', this)"><?= esc($imp) ?></button>
          <?php endforeach; ?>
        </div>
        <input type="text" name="most_needed_improvement" id="most_needed_improvement" class="sv-input" value="<?= esc(old('most_needed_improvement')) ?>" placeholder="Pilih cepat di atas atau tulis perbaikan utama...">
      </div>
    </div>

    <!-- III. PENILAIAN KUALITAS LAYANAN (1 - 5) -->
    <div class="sv-card">
      <span class="sv-sec-badge">Bagian III</span>
      <h2 class="sv-sec-title">Penilaian Kualitas Layanan (Skor 1 – 5)</h2>

      <?php
        $aspects = [
          ['name' => 'score_spbe_speed',        'no' => 1, 'text' => 'Kecepatan akses internet saat membuka aplikasi pemerintahan (SPBE) dan web pada jam sibuk kerja.'],
          ['name' => 'score_meeting_stability', 'no' => 2, 'text' => 'Kestabilan koneksi (tidak sering terputus/buffering) saat mengikuti rapat daring (Zoom/Google Meet).'],
          ['name' => 'score_upload_download',   'no' => 3, 'text' => 'Kecepatan unggah (upload) dan unduh (download) file/dokumen kerja berukuran besar.'],
          ['name' => 'score_concurrent_users',  'no' => 4, 'text' => 'Kualitas koneksi saat digunakan secara bersamaan oleh seluruh pegawai di kantor OPD.'],
          ['name' => 'score_tech_response',     'no' => 5, 'text' => 'Kecepatan respon admin/teknisi penyedia saat dihubungi ketika terjadi kendala jaringan.'],
          ['name' => 'score_installation',      'no' => 6, 'text' => 'Kerapian instalasi kabel dan perangkat jaringan yang dipasang penyedia di lingkungan kantor OPD.'],
        ];
        $scaleLabels = [1 => 'Sangat Buruk', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'];
      ?>

      <?php foreach ($aspects as $asp): ?>
        <div class="sv-rate-item">
          <div style="font-size: 0.85rem; font-weight: 700; color: #0f172a; line-height: 1.4;">
            <?= $asp['no'] ?>. <?= esc($asp['text']) ?> <span class="sv-req">*</span>
          </div>
          <div class="sv-rate-row">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <label class="sv-rate-btn">
                <input type="radio" name="<?= $asp['name'] ?>" value="<?= $i ?>" <?= old($asp['name']) == $i ? 'checked' : '' ?> onchange="handleDynamicQuestions()" required>
                <span class="sv-rate-pill r<?= $i ?>">
                  <?= $i ?>
                  <small><?= $scaleLabels[$i] ?></small>
                </span>
              </label>
            <?php endfor; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <div id="liveAvgBox" style="background: #f1f5f9; border-radius: 10px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center; font-size: 0.86rem; font-weight: 700; color: #334155;">
        <span>Rata-rata Skor Penilaian Anda:</span>
        <span id="liveAvgScore" style="font-size: 1.05rem; color: #2563eb;">- / 5.0</span>
      </div>
    </div>

    <!-- IV. REKOMENDASI OPD & CATATAN KENDALA LAPANGAN -->
    <div class="sv-card">
      <span class="sv-sec-badge">Bagian IV</span>
      <h2 class="sv-sec-title">Rekomendasi OPD &amp; Catatan Kendala Lapangan</h2>

      <div class="sv-field">
        <label class="sv-label">Apakah OPD Anda merekomendasikan penyedia ini untuk digunakan pada Tahun Anggaran 2027? <span class="sv-req">*</span></label>
        <div class="sv-grid-1">
          <label class="sv-opt">
            <input type="radio" name="recommendation" value="YA, LAYAK DIGUNAKAN" <?= old('recommendation') === 'YA, LAYAK DIGUNAKAN' ? 'checked' : '' ?> onchange="toggleNotesRequired()" required>
            <span class="sv-rec-box rec-yes">✅ YA, LAYAK DIGUNAKAN</span>
          </label>
          <label class="sv-opt">
            <input type="radio" name="recommendation" value="LAYAK DENGAN CATATAN PERBAIKAN" <?= old('recommendation') === 'LAYAK DENGAN CATATAN PERBAIKAN' ? 'checked' : '' ?> onchange="toggleNotesRequired()" required>
            <span class="sv-rec-box rec-note">⚠️ LAYAK DENGAN CATATAN PERBAIKAN</span>
          </label>
          <label class="sv-opt">
            <input type="radio" name="recommendation" value="TIDAK DIREKOMENDASIKAN" <?= old('recommendation') === 'TIDAK DIREKOMENDASIKAN' ? 'checked' : '' ?> onchange="toggleNotesRequired()" required>
            <span class="sv-rec-box rec-no">❌ TIDAK DIREKOMENDASIKAN</span>
          </label>
        </div>
      </div>

      <div class="sv-field" style="margin-bottom: 0;">
        <label class="sv-label" for="notes">
          Catatan Khusus / Keluhan Teknis yang Dialami di OPD
          <span id="notesReqBadge" style="display: none; color: #dc2626;">* (Wajib diisi)</span>
        </label>
        <textarea name="notes" id="notes" class="sv-textarea" rows="3" placeholder="Tuliskan catatan teknis, keluhan, atau saran perbaikan untuk penyedia..."><?= esc(old('notes')) ?></textarea>
      </div>
    </div>

    <button type="submit" class="sv-submit-btn">
      Kirim Hasil Survei Evaluasi ISP 🚀
    </button>
  </form>
</div>

<script>
function pickIsp(name, btn) {
  document.getElementById('isp_name').value = name;
  document.querySelectorAll('#ispChips .sv-chip').forEach(c => c.classList.remove('active'));
  btn.classList.add('active');
  updateProgress();
}

function pickImprovement(txt, btn) {
  document.getElementById('most_needed_improvement').value = txt;
  btn.parentElement.querySelectorAll('.sv-chip').forEach(c => c.classList.remove('active'));
  btn.classList.add('active');
}

function toggleNotesRequired() {
  const sel = document.querySelector('input[name="recommendation"]:checked');
  const notes = document.getElementById('notes');
  const badge = document.getElementById('notesReqBadge');
  if (sel && (sel.value === 'LAYAK DENGAN CATATAN PERBAIKAN' || sel.value === 'TIDAK DIREKOMENDASIKAN')) {
    notes.required = true;
    badge.style.display = 'inline';
  } else {
    notes.required = false;
    badge.style.display = 'none';
  }
  updateProgress();
}

function handleDynamicQuestions() {
  const scoreNames = [
    'score_spbe_speed', 'score_meeting_stability', 'score_upload_download',
    'score_concurrent_users', 'score_tech_response', 'score_installation'
  ];
  let sum = 0, cnt = 0;
  scoreNames.forEach(n => {
    const checked = document.querySelector(`input[name="${n}"]:checked`);
    if (checked) { sum += parseInt(checked.value, 10); cnt++; }
  });
  const avg = cnt > 0 ? (sum / cnt) : 0;
  document.getElementById('liveAvgScore').innerText = cnt > 0 ? (avg.toFixed(2) + ' / 5.0') : '- / 5.0';

  const freq = document.querySelector('input[name="outage_frequency"]:checked')?.value || '';
  const resp = document.querySelector('input[name="isp_response_speed"]:checked')?.value || '';
  const showDynamic = (freq && freq !== 'Tidak pernah (0 kali)') || resp.includes('Lambat') || (cnt > 0 && avg < 4);
  document.getElementById('dynamicImprovementBox').style.display = showDynamic ? 'block' : 'none';
  updateProgress();
}

function updateProgress() {
  const requiredFields = [
    () => document.getElementById('opd_id').value !== '',
    () => document.getElementById('isp_name').value.trim() !== '',
    () => document.getElementById('respondent_name').value.trim() !== '',
    () => !!document.querySelector('input[name="respondent_role"]:checked'),
    () => document.getElementById('respondent_phone').value.trim() !== '',
    () => !!document.querySelector('input[name="device_count"]:checked'),
    () => !!document.querySelector('input[name="outage_frequency"]:checked'),
    () => !!document.querySelector('input[name="peak_slow_time"]:checked'),
    () => !!document.querySelector('input[name="isp_response_speed"]:checked'),
    () => !!document.querySelector('input[name="score_spbe_speed"]:checked'),
    () => !!document.querySelector('input[name="score_meeting_stability"]:checked'),
    () => !!document.querySelector('input[name="score_upload_download"]:checked'),
    () => !!document.querySelector('input[name="score_concurrent_users"]:checked'),
    () => !!document.querySelector('input[name="score_tech_response"]:checked'),
    () => !!document.querySelector('input[name="score_installation"]:checked'),
    () => !!document.querySelector('input[name="recommendation"]:checked'),
  ];
  const done = requiredFields.filter(fn => fn()).length;
  const pct = Math.round((done / requiredFields.length) * 100);
  document.getElementById('svProgressFill').style.width = pct + '%';
  document.getElementById('svProgressText').innerText = pct + '% selesai';
}

function copySurveyLink() {
  navigator.clipboard.writeText('<?= esc($shareUrl, 'js') ?>').then(() => {
    alert('Link survei berhasil disalin!');
  });
}

document.getElementById('surveyForm').addEventListener('input', updateProgress);
document.getElementById('surveyForm').addEventListener('change', updateProgress);
toggleNotesRequired();
handleDynamicQuestions();
</script>

<?= $this->endSection() ?>
