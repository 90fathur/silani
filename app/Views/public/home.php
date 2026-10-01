<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-banner">
  <div class="container hero-content">
    <div class="badge-hero">
      <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
      DISKOMINFO SP KABUPATEN POLEWALI MANDAR
    </div>

    <h2 class="hero-title">Layanan Trouble Ticket Aduan Internet & Jaringan OPD</h2>
    <p class="hero-subtitle">
      Sistem resmi pelaporan gangguan jaringan intra pemerintah, fiber optic, akses internet, dan perangkat jaringan di seluruh Organisasi Perangkat Daerah Kabupaten Polewali Mandar.
    </p>

    <div class="hero-actions">
      <a href="#form-aduan" class="btn-nav-primary" style="padding: 13px 26px; font-size: 0.95rem;">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat Laporan Aduan Baru
      </a>
      <a href="<?= site_url('tracking') ?>" style="background: rgba(255,255,255,0.15); color:#fff; padding:13px 24px; border-radius:999px; font-size:0.95rem; font-weight:600; display:inline-flex; align-items:center; gap:8px; border:1px solid rgba(255,255,255,0.3);">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        Lacak Status Tiket
      </a>
    </div>

    <!-- Quick Tracking Search -->
    <div class="hero-quick-track">
      <form action="<?= site_url('tracking/search') ?>" method="post" class="quick-track-form">
        <?= csrf_field() ?>
        <input type="text" name="ticket_number" placeholder="Nomor Tiket (Contoh: NET-2026-000001)" required style="text-transform: uppercase;">
        <input type="tel" name="phone" placeholder="Nomor WhatsApp Pelapor" required>
        <button type="submit" class="quick-track-btn">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          Lacak
        </button>
      </form>
    </div>
  </div>
</section>

<!-- Main Container -->
<main class="container" style="margin-top: -30px; position: relative; z-index: 20;">
  
  <div class="home-grid-layout">
    
    <!-- Left: Form Aduan Card -->
    <div class="silani-card" id="form-aduan">
      <div class="silani-card-header">
        <div class="silani-card-title">
          <svg width="20" height="20" fill="none" stroke="#2563eb" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          Formulir Pengaduan Gangguan Internet OPD
        </div>
        <span style="font-size:0.75rem; color:var(--muted); font-weight:600;">Kabupaten Polewali Mandar</span>
      </div>

      <div class="silani-card-body">
        <form action="<?= site_url('submit-complaint') ?>" method="post" enctype="multipart/form-data" id="complaint_form">
          <?= csrf_field() ?>
          <input type="hidden" name="captcha_token" value="<?= esc($captcha_token ?? '') ?>">

          <!-- 1. Identitas Pelapor -->
          <div class="form-section-title">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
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
              <span class="form-hint">Tiket & notifikasi update penanganan akan dikirimkan ke nomor ini.</span>
            </div>

            <div class="form-group full-width">
              <label class="form-label" for="reporter_position">Jabatan / Bagian / Bidang <span style="color:var(--muted); font-weight:normal;">(Opsional)</span></label>
              <input type="text" name="reporter_position" id="reporter_position" class="form-control" placeholder="Contoh: Staf Pelayanan / Kasubag Umum" value="<?= old('reporter_position') ?>">
            </div>
          </div>

          <!-- 2. Detail Gangguan -->
          <div class="form-section-title">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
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
              <label class="form-label" for="serial_number">Serial Number Perangkat / Modem <span style="color:var(--muted); font-weight:normal;">(Opsional)</span></label>
              <input type="text" name="serial_number" id="serial_number" class="form-control" placeholder="Contoh: ZTE-F609-02 / RB4011" value="<?= old('serial_number') ?>">
            </div>

            <div class="form-group full-width">
              <label class="form-label" for="location">Lokasi / Ruangan Gangguan <span class="req">*</span></label>
              <input type="text" name="location" id="location" class="form-control" placeholder="Contoh: Gedung A Lantai 2, Ruang Rapat Sekretariat" value="<?= old('location') ?>" required>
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
              <textarea name="description" id="description" class="form-control" rows="3" placeholder="Jelaskan kendala yang dialami, misalnya lampu indikator LOS merah, internet mati semua PC atau hanya sebagian, dll." required><?= old('description') ?></textarea>
            </div>
          </div>

          <!-- 3. Foto Bukti Perangkat / Gangguan -->
          <div class="form-section-title">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/></svg>
            3. Lampiran Bukti Foto (Maksimal 3 Foto)
          </div>

          <div class="form-group full-width" style="margin-bottom: 20px;">
            <input type="file" name="photos[]" id="complaint_photos" multiple accept="image/*" style="display: none;" onchange="handlePhotoSelect(this)">
            <div class="photo-upload-container" onclick="document.getElementById('complaint_photos').click();" style="cursor: pointer;">
              <div class="upload-icon">📷</div>
              <p style="font-weight: 700; color:var(--slate); margin-bottom: 2px;">Klik untuk Memilih / Mengambil Foto Perangkat</p>
              <p class="form-hint">Format JPG, PNG, WebP, HEIC. Maksimal 3 foto (Ukuran maks 10MB per file).</p>
            </div>
            <!-- Live Preview Container -->
            <div class="photo-preview-grid" id="photo_preview_grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; margin-top: 14px;"></div>
          </div>

          <!-- 4. Captcha Matematika Dinamis -->
          <div class="form-section-title">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            4. Keamanan & Verifikasi
          </div>

          <div class="captcha-box" style="margin-bottom: 24px;">
            <div style="flex: 1;">
              <p style="font-size: 0.82rem; font-weight: 700; color:var(--primary-dark); margin-bottom: 4px;">Hitung Hasil Penjumlahan Berikut:</p>
              <div class="captcha-question"><?= esc($captcha) ?> = ?</div>
            </div>
            <div>
              <label class="form-label" for="captcha_answer" style="margin-bottom: 4px;">Jawaban Anda <span class="req">*</span></label>
              <input type="number" name="captcha_answer" id="captcha_answer" class="form-control captcha-input" placeholder="Hasil" required autocomplete="off">
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" id="btn_submit_complaint" class="btn-primary-lg">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            Kirim Aduan Gangguan Internet
          </button>
        </form>
      </div>
    </div>

    <!-- Right: Sidebar Information & Guides -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
      
      <!-- Alur Penanganan -->
      <div class="silani-card">
        <div class="silani-card-header">
          <div class="silani-card-title" style="font-size: 0.95rem;">
            <svg width="18" height="18" fill="none" stroke="#0284c7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Alur Penanganan Laporan
          </div>
        </div>
        <div class="silani-card-body" style="padding: 18px;">
          <div class="timeline-vertical" style="padding-left: 24px; margin-top: 0;">
            
            <div class="timeline-node" style="margin-bottom: 16px;">
              <div class="timeline-time">Langkah 1</div>
              <div class="timeline-header" style="font-size: 0.85rem;">Pelapor Kirim Aduan</div>
              <div class="timeline-body" style="font-size: 0.78rem;">Nomor tiket otomatis terbit (NET-2026-XXXXXX) dan dikirim ke WhatsApp Anda.</div>
            </div>

            <div class="timeline-node" style="margin-bottom: 16px;">
              <div class="timeline-time">Langkah 2</div>
              <div class="timeline-header" style="font-size: 0.85rem;">Verifikasi & Penugasan</div>
              <div class="timeline-body" style="font-size: 0.78rem;">Helpdesk Diskominfo SP menugaskan teknisi jaringan spesialis ke lokasi Anda.</div>
            </div>

            <div class="timeline-node" style="margin-bottom: 16px;">
              <div class="timeline-time">Langkah 3</div>
              <div class="timeline-header" style="font-size: 0.85rem;">Penanganan Lapangan</div>
              <div class="timeline-body" style="font-size: 0.78rem;">Teknisi melakukan perbaikan kabel, router, ODP, atau konfigurasi traffic.</div>
            </div>

            <div class="timeline-node" style="margin-bottom: 0;">
              <div class="timeline-time">Langkah 4</div>
              <div class="timeline-header" style="font-size: 0.85rem;">Selesai & Konfirmasi</div>
              <div class="timeline-body" style="font-size: 0.78rem;">Pelapor menerima notif selesai dan mengonfirmasi bahwa koneksi sudah normal.</div>
            </div>

          </div>
        </div>
      </div>

      <!-- Panduan Perintah WhatsApp -->
      <div class="silani-card" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-color: #86efac;">
        <div class="silani-card-header" style="background: transparent; border-bottom: 1px solid #bbf7d0;">
          <div class="silani-card-title" style="color: #166534; font-size: 0.95rem;">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.071.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.159.57 4.186 1.564 5.942l-1.564 5.716 5.86-1.536c1.716.945 3.69 1.488 5.79 1.488 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/></svg>
            Tracking Lewat WhatsApp
          </div>
        </div>
        <div class="silani-card-body" style="padding: 16px; font-size: 0.82rem; color: #166534;">
          <p style="margin-bottom: 10px;">Anda dapat mengecek progres laporan langsung melalui pesan WhatsApp ke nomor Helpdesk kami:</p>
          
          <div style="background: rgba(255,255,255,0.8); border: 1px solid #86efac; border-radius: 6px; padding: 10px; margin-bottom: 8px;">
            <strong style="color: #047857; display:block; font-size: 0.78rem;">1. Cek Detail Tiket:</strong>
            <code style="font-size:0.85rem; font-weight:700; color:#065f46;">STATUS NET-2026-000001</code>
          </div>

          <div style="background: rgba(255,255,255,0.8); border: 1px solid #86efac; border-radius: 6px; padding: 10px; margin-bottom: 8px;">
            <strong style="color: #047857; display:block; font-size: 0.78rem;">2. Cek Semua Tiket Aktif:</strong>
            <code style="font-size:0.85rem; font-weight:700; color:#065f46;">TIKET</code>
          </div>

          <div style="background: rgba(255,255,255,0.8); border: 1px solid #86efac; border-radius: 6px; padding: 10px;">
            <strong style="color: #047857; display:block; font-size: 0.78rem;">3. Panduan Perintah:</strong>
            <code style="font-size:0.85rem; font-weight:700; color:#065f46;">BANTUAN</code>
          </div>
        </div>
      </div>

    </div>

  </div>

</main>

<?= $this->endSection() ?>
