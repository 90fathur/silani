<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<main class="container" style="padding-top: 30px; padding-bottom: 60px;">

  <!-- Dedicated Link Header & Branding -->
  <div style="text-align: center; max-width: 820px; margin: 0 auto 28px;">
    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.2); padding: 5px 14px; border-radius: 999px; margin-bottom: 14px;">
      <img src="<?= base_url('assets/img/logo-polman.svg') ?>" alt="Logo Polman" style="width: 18px; height: 18px;">
      <span style="font-size: 0.8rem; font-weight: 700; color: #1e40af; letter-spacing: 0.04em; text-transform: uppercase;">
        Pemerintah Kabupaten Polewali Mandar
      </span>
    </div>

    <h1 style="font-size: 2rem; font-weight: 900; color: #0f172a; line-height: 1.25; margin-bottom: 8px;">
      Formulir Aduan Gangguan Internet OPD
    </h1>
    <p style="font-size: 0.95rem; color: #475569; max-width: 680px; margin: 0 auto; line-height: 1.55;">
      Sistem Layanan Aduan Internet (<strong>SILANI POLMAN</strong>) – Layanan terpadu Trouble Ticket jaringan internet, intranet, WiFi kantor, dan Fiber Optic seluruh Organisasi Perangkat Daerah Kab. Polewali Mandar.
    </p>
  </div>

  <!-- Shareable Link Card (Kotak Khusus untuk Dibagikan ke OPD) -->
  <div style="max-width: 840px; margin: 0 auto 30px; background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%); border: 1.5px dashed #3b82f6; border-radius: 12px; padding: 16px 20px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08);">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
      <div style="display: flex; align-items: center; gap: 10px;">
        <div style="background: #2563eb; color: #fff; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
          🔗
        </div>
        <div>
          <strong style="font-size: 0.9rem; color: #1e3a8a; display: block;">Link Resmi Pembuatan Aduan (Siap Dibagikan):</strong>
          <span style="font-size: 0.8rem; color: #64748b;">Gunakan tautan ini untuk disebarkan ke grup WhatsApp OPD atau ditempel di ruang kerja.</span>
        </div>
      </div>

      <div style="display: flex; align-items: center; gap: 8px; width: 100%; max-width: 520px;">
        <input type="text" id="shareable_link_input" value="<?= current_url() ?>" readonly style="flex: 1; padding: 8px 12px; font-size: 0.85rem; font-family: var(--font-mono, monospace); font-weight: 600; color: #1e293b; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; outline: none;">
        
        <button type="button" onclick="copyShareLink()" id="btn_copy_link" class="quick-track-btn" style="padding: 8px 14px; font-size: 0.85rem; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; font-weight: 700;">
          <span>📋</span> <span id="copy_btn_text">Salin Link</span>
        </button>

        <a href="https://api.whatsapp.com/send?text=<?= urlencode("Formulir Layanan Pengaduan Gangguan Internet OPD Kab. Polewali Mandar (SILANI POLMAN):\n\nSilakan klik tautan resmi di bawah ini untuk melaporkan kendala internet di kantor Anda:\n" . current_url() . "\n\nDiskominfo SP Kab. Polewali Mandar") ?>" target="_blank" class="quick-track-btn" style="padding: 8px 14px; font-size: 0.85rem; background: #16a34a; color: #fff; text-decoration: none; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; font-weight: 700;">
          <span>📲</span> Share WA
        </a>
      </div>
    </div>
  </div>

  <!-- Form Container Card -->
  <div class="silani-card" style="max-width: 840px; margin: 0 auto; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08); border-radius: 14px;">
    <div class="silani-card-header" style="background: #0f172a; color: #fff; border-radius: 13px 13px 0 0; padding: 18px 24px;">
      <div>
        <div style="display: flex; align-items: center; gap: 8px;">
          <svg width="20" height="20" fill="none" stroke="#38bdf8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          <span style="font-size: 1.1rem; font-weight: 800; color: #fff;">Isi Formulir Laporan Gangguan</span>
        </div>
        <span style="font-size: 0.82rem; color: #94a3b8; display: block; margin-top: 2px;">
          Harap isi informasi di bawah ini dengan lengkap & jelas agar teknisi Diskominfo dapat segera memproses perbaikan.
        </span>
      </div>
    </div>

    <div class="silani-card-body" style="padding: 24px 28px;">
      
      <form action="<?= site_url('lapor') ?>" method="post" enctype="multipart/form-data" id="complaint_form">
        <?= csrf_field() ?>

        <!-- 1. Identitas Pelapor & OPD -->
        <div class="form-section-title">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
          1. Identitas Pelapor & OPD
        </div>

        <div class="form-grid">
          <div class="form-group full-width">
            <label class="form-label" for="opd_id">Nama OPD / Instansi <span class="req">*</span></label>
            <select name="opd_id" id="opd_id" class="form-select" required>
              <option value="">-- Pilih OPD Kabupaten Polewali Mandar --</option>
              <?php foreach ($opds as $opd): ?>
                <option value="<?= $opd['id'] ?>" <?= old('opd_id') == $opd['id'] ? 'selected' : '' ?>>
                  <?= esc($opd['name']) ?> <?= !empty($opd['code']) ? '(' . esc($opd['code']) . ')' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="reporter_name">Nama Lengkap Pelapor <span class="req">*</span></label>
            <input type="text" name="reporter_name" id="reporter_name" class="form-control" placeholder="Contoh: Hasriani, S.Kom" value="<?= old('reporter_name') ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="reporter_phone">Nomor HP / WhatsApp Aktif <span class="req">*</span></label>
            <input type="tel" name="reporter_phone" id="reporter_phone" class="form-control" placeholder="Contoh: 081234567890" value="<?= old('reporter_phone') ?>" required>
            <span class="form-hint" style="color: #2563eb; font-weight: 500;">
              📲 Nomor tiket & notifikasi penanganan teknisi akan dikirimkan ke WhatsApp ini.
            </span>
          </div>

          <div class="form-group full-width">
            <label class="form-label" for="reporter_position">Jabatan / Bagian / Ruangan <span style="color:var(--muted); font-weight:normal;">(Opsional)</span></label>
            <input type="text" name="reporter_position" id="reporter_position" class="form-control" placeholder="Contoh: Staf Pelayanan / Kasubag Umum & Kepegawaian" value="<?= old('reporter_position') ?>">
          </div>
        </div>

        <!-- 2. Detail Gangguan -->
        <div class="form-section-title" style="margin-top: 24px;">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
          2. Detail Kendala Jaringan
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="problem_category_id">Jenis Gangguan <span class="req">*</span></label>
            <select name="problem_category_id" id="problem_category_id" class="form-select" required>
              <option value="">-- Pilih Jenis Gangguan --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= old('problem_category_id') == $cat['id'] ? 'selected' : '' ?>>
                  <?= esc($cat['name']) ?> (Prioritas: <?= ucfirst(esc($cat['severity_level'])) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="serial_number">Serial Number / Merk Modem <span style="color:var(--muted); font-weight:normal;">(Opsional)</span></label>
            <input type="text" name="serial_number" id="serial_number" class="form-control" placeholder="Contoh: ZTE-F609 / Mikrotik RB4011" value="<?= old('serial_number') ?>">
          </div>

          <div class="form-group full-width">
            <label class="form-label" for="location">Lokasi / Ruangan Spesifik <span class="req">*</span></label>
            <input type="text" name="location" id="location" class="form-control" placeholder="Contoh: Gedung A Lantai 2, Ruang Pelayanan Terpadu" value="<?= old('location') ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="incident_date">Tanggal Terjadinya Gangguan <span class="req">*</span></label>
            <input type="date" name="incident_date" id="incident_date" class="form-control" value="<?= old('incident_date') ?: date('Y-m-d') ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="incident_time">Jam Terjadinya Gangguan <span class="req">*</span></label>
            <input type="time" name="incident_time" id="incident_time" class="form-control" value="<?= old('incident_time') ?: date('H:i') ?>" required>
          </div>

          <div class="form-group full-width">
            <label class="form-label" for="description">Deskripsi Kendala Secara Jelas <span class="req">*</span></label>
            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Jelaskan kendala yang dialami, misalnya lampu indikator LOS merah, internet mati semua PC atau hanya sebagian, koneksi putus nyambung, dll." required><?= old('description') ?></textarea>
          </div>
        </div>

        <!-- 3. Unggah Foto Bukti -->
        <div class="form-section-title" style="margin-top: 24px;">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/></svg>
          3. Foto Perangkat / Bukti Kendala (Maksimal 3 Foto)
        </div>

        <div class="form-group full-width">
          <label class="form-label">Unggah Foto (Kamera HP / File Komputer):</label>
          
          <div class="upload-area" id="upload_drop_zone" onclick="document.getElementById('photo_input').click()">
            <svg width="36" height="36" fill="none" stroke="#2563eb" viewBox="0 0 24 24" style="margin-bottom:8px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            <p style="font-weight: 700; color: #1e293b; margin-bottom: 2px;">Klik atau Geser Foto ke Sini</p>
            <p style="font-size: 0.8rem; color: #64748b;">Maksimal 3 foto (Format: JPG, PNG, WEBP). Maks 3MB per foto.</p>
            <input type="file" name="photos[]" id="photo_input" accept="image/jpeg,image/png,image/webp" multiple style="display:none;" onchange="handlePhotoSelect(this)">
          </div>

          <div id="photo_preview_container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px; margin-top: 12px;"></div>
        </div>

        <!-- 4. Captcha Keamanan -->
        <div class="form-section-title" style="margin-top: 24px;">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          4. Verifikasi Keamanan
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
          <div>
            <label class="form-label" style="margin-bottom: 2px;">Berapakah hasil dari:</label>
            <span class="captcha-badge" style="font-size: 1.15rem; font-weight: 800; color: #2563eb; background: #dbeafe; padding: 4px 14px; border-radius: 6px; display: inline-block;">
              <?= $captcha ?>
            </span>
          </div>

          <div style="width: 140px;">
            <label class="form-label" for="captcha_answer">Jawaban Anda <span class="req">*</span></label>
            <input type="number" name="captcha_answer" id="captcha_answer" class="form-control" placeholder="Angka" required style="font-weight: 700; text-align: center; font-size: 1.1rem;">
          </div>
        </div>

        <!-- Tombol Submit -->
        <div style="text-align: center;">
          <button type="submit" class="btn-submit" id="btn_submit_aduan" style="font-size: 1.05rem; padding: 14px 36px; border-radius: 8px; font-weight: 800; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
            🚀 Kirim Laporan Gangguan Sekarang
          </button>
          
          <div style="margin-top: 14px; font-size: 0.85rem; color: #64748b;">
            Setelah terkirim, Anda akan mendapatkan <strong>Nomor Tiket</strong> otomatis untuk memantau pengerjaan oleh Tim Teknis.
          </div>
        </div>

      </form>
    </div>
  </div>

  <!-- Bottom Helper Links -->
  <div style="text-align: center; margin-top: 24px;">
    <span style="font-size: 0.9rem; color: #64748b;">Sudah memiliki tiket aduan sebelumnya?</span><br>
    <a href="<?= site_url('tracking') ?>" style="color: #2563eb; font-weight: 700; font-size: 0.95rem; text-decoration: underline;">
      🔍 Lacak Status & Perkembangan Tiket Anda di Sini
    </a>
  </div>

</main>

<script>
function copyShareLink() {
  const input = document.getElementById('shareable_link_input');
  input.select();
  input.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(input.value).then(() => {
    const btnText = document.getElementById('copy_btn_text');
    const oldText = btnText.innerText;
    btnText.innerText = '✓ Berhasil Disalin!';
    document.getElementById('btn_copy_link').style.background = '#16a34a';
    setTimeout(() => {
      btnText.innerText = oldText;
      document.getElementById('btn_copy_link').style.background = '#2563eb';
    }, 2500);
  }).catch(() => {
    document.execCommand('copy');
    alert('Link berhasil disalin: ' + input.value);
  });
}
</script>

<?= $this->endSection() ?>
