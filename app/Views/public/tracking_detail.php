<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<main class="container-narrow" style="padding-top: 36px; padding-bottom: 60px;">
  
  <!-- Success Banner If Just Submitted -->
  <?php if (session()->getFlashdata('new_submission')): ?>
    <?php $sub = session()->getFlashdata('new_submission'); ?>
    <div style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border: 2px solid #34d399; border-radius: var(--radius); padding: 24px; margin-bottom: 24px; box-shadow: var(--shadow-sm); text-align: center;">
      <div style="font-size: 2.2rem; margin-bottom: 8px;">🎉</div>
      <h3 style="font-size: 1.3rem; font-weight: 800; color: #065f46; margin-bottom: 6px;">Aduan Gangguan Berhasil Terkirim!</h3>
      <p style="color: #047857; font-size: 0.92rem; margin-bottom: 14px;">
        Halo <strong><?= esc($sub['reporter_name']) ?></strong>, aduan Anda telah diterima dengan nomor tiket resmi:
      </p>
      <div style="display: inline-block; background: #fff; border: 2px dashed #059669; border-radius: 8px; padding: 10px 24px; font-size: 1.4rem; font-weight: 800; letter-spacing: 2px; color: #065f46; margin-bottom: 14px;">
        <?= esc($sub['ticket_number']) ?>
      </div>
      <p style="font-size: 0.82rem; color: #047857;">
        Notifikasi konfirmasi & link pemantauan telah dikirimkan ke nomor WhatsApp Anda. Simpan tautan halaman ini untuk memantau status secara langsung.
      </p>
    </div>
  <?php endif; ?>

  <!-- Ticket Main Header Card -->
  <div class="silani-card" style="margin-bottom: 24px;">
    <div class="silani-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; padding: 20px 24px;">
      <div>
        <span style="font-size: 0.75rem; font-weight: 700; color: #38bdf8; text-transform: uppercase; letter-spacing: 1px;">STATUS TIKET ADUAN INTERNET</span>
        <h2 style="font-size: 1.6rem; font-weight: 800; color: #fff; margin-top: 2px; letter-spacing: 0.5px;"><?= esc($complaint['ticket_number']) ?></h2>
      </div>

      <div style="text-align: right;">
        <span class="badge-status <?= esc($complaint['status']) ?>" style="font-size: 0.88rem; padding: 8px 16px;">
          ● <?= esc($complaint['status']) ?>
        </span>
      </div>
    </div>

    <!-- Visual Stepper Indicator -->
    <div style="padding: 16px 24px 0;">
      <?php
        $statusLevels = [
          'BARU'         => 1,
          'DIVERIFIKASI' => 2,
          'DITUGASKAN'   => 3,
          'DIPROSES'     => 4,
          'SELESAI'      => 5,
        ];
        $currentLevel = $statusLevels[$complaint['status']] ?? 2;
        if ($complaint['status'] === 'REOPENED') $currentLevel = 4;
      ?>
      <div class="tracking-stepper">
        <div class="step-item <?= $currentLevel >= 1 ? ($currentLevel > 1 ? 'completed' : 'active') : '' ?>">
          <div class="step-circle"><?= $currentLevel > 1 ? '✓' : '1' ?></div>
          <div class="step-label">Diterima</div>
        </div>

        <div class="step-item <?= $currentLevel >= 2 ? ($currentLevel > 2 ? 'completed' : 'active') : '' ?>">
          <div class="step-circle"><?= $currentLevel > 2 ? '✓' : '2' ?></div>
          <div class="step-label">Verifikasi</div>
        </div>

        <div class="step-item <?= $currentLevel >= 3 ? ($currentLevel > 3 ? 'completed' : 'active') : '' ?>">
          <div class="step-circle"><?= $currentLevel > 3 ? '✓' : '3' ?></div>
          <div class="step-label">Ditugaskan</div>
        </div>

        <div class="step-item <?= $currentLevel >= 4 ? ($currentLevel > 4 ? 'completed' : 'active') : '' ?>">
          <div class="step-circle"><?= $currentLevel > 4 ? '✓' : '4' ?></div>
          <div class="step-label">Diproses</div>
        </div>

        <div class="step-item <?= $currentLevel >= 5 ? 'completed active' : '' ?>">
          <div class="step-circle"><?= $currentLevel >= 5 ? '✓' : '5' ?></div>
          <div class="step-label">Selesai</div>
        </div>
      </div>
    </div>

    <!-- Ticket Summary Grid -->
    <div class="silani-card-body" style="border-top: 1px solid var(--border); padding-top: 20px;">
      <div class="form-grid" style="margin-bottom: 0;">
        <div>
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase;">Organisasi Perangkat Daerah (OPD)</span>
          <p style="font-weight: 700; color: var(--dark); font-size: 0.95rem;"><?= esc($complaint['opd_name']) ?></p>
        </div>

        <div>
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase;">Jenis Kendala</span>
          <p style="font-weight: 700; color: var(--dark); font-size: 0.95rem;"><?= esc($complaint['category_name']) ?></p>
        </div>

        <div>
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase;">Lokasi / Ruangan</span>
          <p style="font-weight: 600; color: var(--slate); font-size: 0.9rem;"><?= esc($complaint['location']) ?></p>
        </div>

        <div>
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase;">Waktu Terjadinya Gangguan</span>
          <p style="font-weight: 600; color: var(--slate); font-size: 0.9rem;">
            <?= date('d F Y, H:i', strtotime($complaint['incident_at'])) ?> WITA
          </p>
        </div>

        <div>
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase;">Nama Pelapor</span>
          <p style="font-weight: 600; color: var(--slate); font-size: 0.9rem;">
            <?= esc($complaint['reporter_name']) ?> <?= !empty($complaint['reporter_position']) ? '(' . esc($complaint['reporter_position']) . ')' : '' ?>
          </p>
        </div>

        <div>
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase;">Serial Number Perangkat</span>
          <p style="font-weight: 600; color: var(--slate); font-size: 0.9rem;">
            <?= esc($complaint['serial_number'] ?? '-') ?>
          </p>
        </div>

        <div class="full-width" style="background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px solid var(--border);">
          <span style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase; display: block; margin-bottom: 4px;">Uraian Kendala yang Dilaporkan:</span>
          <p style="font-size: 0.88rem; color: var(--slate); line-height: 1.5;"><?= nl2br(esc($complaint['description'])) ?></p>
        </div>

        <?php if (!empty($complaint['internet_service_id'])): ?>
          <div class="full-width" style="background: <?= ($complaint['internet_type'] ?? '') === 'WMS' ? '#eff6ff' : '#f0fdf4' ?>; border: 1px solid <?= ($complaint['internet_type'] ?? '') === 'WMS' ? '#bfdbfe' : '#bbf7d0' ?>; padding: 12px 16px; border-radius: 6px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 1.3rem;">🌐</span>
              <div>
                <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: <?= ($complaint['internet_type'] ?? '') === 'WMS' ? '#1d4ed8' : '#15803d' ?>;">
                  Titik Jaringan Resmi Terverifikasi Diskominfo SP
                </span>
                <p style="margin: 0; font-size: 0.88rem; font-weight: 700; color: var(--dark);">
                  <?php $provLabel = (!empty($complaint['internet_provider']) && strcasecmp($complaint['internet_provider'], 'Telkom') !== 0) ? $complaint['internet_provider'] . ' ' : ''; ?>
                  <?= esc($provLabel . ($complaint['internet_type'] ?? 'Internet')) ?> — <?= esc($complaint['internet_location'] ?? $complaint['opd_name']) ?>
                </p>
              </div>
            </div>
            <div>
              <span style="display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 0.78rem; font-weight: 700; background: <?= ($complaint['internet_type'] ?? '') === 'WMS' ? '#2563eb' : '#16a34a' ?>; color: #fff;">
                <?= !empty($complaint['internet_sid']) ? 'SID: ' . esc($complaint['internet_sid']) : 'No. Internet: ' . esc(!empty($complaint['nomor_internet']) ? $complaint['nomor_internet'] : '-') ?>
              </span>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($reporterPhotos)): ?>
          <div class="full-width" style="margin-top: 14px; padding-top: 14px; border-top: 1px dashed var(--border);">
            <span style="font-size: 0.75rem; color: var(--muted); font-weight: 700; text-transform: uppercase; display: flex; align-items: center; gap: 6px; margin-bottom: 10px;">
              📸 Lampiran Foto Bukti Kendala / Perangkat (<?= count($reporterPhotos) ?> Foto):
            </span>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px;">
              <?php foreach ($reporterPhotos as $idx => $p): ?>
                <a href="<?= base_url($p['file_path']) ?>" target="_blank" rel="noopener noreferrer" style="display: block; border-radius: 8px; overflow: hidden; border: 2px solid #e2e8f0; aspect-ratio: 4/3; position: relative; background: #0f172a; box-shadow: 0 2px 6px rgba(0,0,0,0.08); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                  <img src="<?= base_url($p['file_path']) ?>" alt="Foto Kendala <?= $idx + 1 ?>" style="width: 100%; height: 100%; object-fit: cover;">
                  <span style="position: absolute; bottom: 4px; left: 4px; background: rgba(15,23,42,0.85); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px;">Foto <?= $idx + 1 ?> 🔍</span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Technician Assignment Box (If assigned) -->
  <?php if (!empty($complaint['technician_name'])): ?>
    <div class="silani-card" style="margin-bottom: 24px; border-left: 4px solid var(--primary);">
      <div class="silani-card-body" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 14px;">
          <div style="width: 48px; height: 48px; border-radius: 50%; background: #eff6ff; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px;">
            👨‍🔧
          </div>
          <div>
            <span style="font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase;">Teknisi Ditugaskan</span>
            <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);"><?= esc($complaint['technician_name']) ?></h4>
            <span style="font-size: 0.8rem; color: var(--muted);">Spesialisasi Tim Jaringan Diskominfo SP</span>
          </div>
        </div>

        <?php if (!empty($complaint['technician_phone'])): ?>
          <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $complaint['technician_phone']) ?>" target="_blank" style="background: #25d366; color: #fff; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px;">
            <span>WhatsApp Teknisi</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Resolution / Tindakan Lapangan (When SELESAI) -->
  <?php if ($complaint['status'] === 'SELESAI' || !empty($complaint['resolved_at'])): ?>
    <div class="silani-card" style="margin-bottom: 24px; border-left: 4px solid #10b981;">
      <div class="silani-card-header" style="background: #f0fdf4;">
        <div class="silani-card-title" style="color: #065f46;">
          <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          Hasil Tindakan & Penanganan Masalah
        </div>
        <span style="font-size: 0.78rem; font-weight: 600; color: #047857;">
          Selesai pada: <?= date('d M Y, H:i', strtotime($complaint['resolved_at'])) ?> WITA
        </span>
      </div>

      <div class="silani-card-body">
        <div style="display: flex; flex-direction: column; gap: 14px;">
          <div>
            <strong style="font-size: 0.82rem; color: #065f46; display: block; margin-bottom: 2px;">🔍 Penyebab Gangguan:</strong>
            <p style="font-size: 0.9rem; color: var(--slate); background: #f8fafc; padding: 10px; border-radius: 6px;"><?= nl2br(esc($complaint['root_cause'] ?? '-')) ?></p>
          </div>

          <div>
            <strong style="font-size: 0.82rem; color: #065f46; display: block; margin-bottom: 2px;">🛠️ Tindakan yang Dilakukan:</strong>
            <p style="font-size: 0.9rem; color: var(--slate); background: #f8fafc; padding: 10px; border-radius: 6px;"><?= nl2br(esc($complaint['action_taken'] ?? '-')) ?></p>
          </div>

          <div>
            <strong style="font-size: 0.82rem; color: #065f46; display: block; margin-bottom: 2px;">💡 Solusi & Rekomendasi:</strong>
            <p style="font-size: 0.9rem; color: var(--slate); background: #f8fafc; padding: 10px; border-radius: 6px;"><?= nl2br(esc($complaint['solution'] ?? '-')) ?></p>
          </div>

          <!-- Proof Photos of Resolution -->
          <?php if (!empty($resolutionPhotos)): ?>
            <div>
              <strong style="font-size: 0.82rem; color: #065f46; display: block; margin-bottom: 6px;">📷 Dokumentasi Foto Setelah Penanganan:</strong>
              <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px;">
                <?php foreach ($resolutionPhotos as $rPhoto): ?>
                  <a href="<?= base_url(esc($rPhoto['file_path'])) ?>" target="_blank" style="border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; display: block; height: 140px;">
                    <img src="<?= base_url(esc($rPhoto['file_path'])) ?>" alt="Bukti Penanganan" style="width: 100%; height: 100%; object-fit: cover;">
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Feature 14: Konfirmasi Pelapor Box (When SELESAI) -->
  <?php if ($complaint['status'] === 'SELESAI'): ?>
    <div class="silani-card" style="margin-bottom: 24px; border: 2px solid #3b82f6; background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);">
      <div class="silani-card-body" style="text-align: center; padding: 26px;">
        <?php if ($complaint['reporter_confirmed']): ?>
          <div style="display: inline-flex; align-items: center; gap: 8px; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 10px 20px; border-radius: 999px; font-weight: 700; font-size: 0.95rem;">
            ✅ Terima Kasih! Anda Telah Mengonfirmasi Gangguan Selesai
          </div>
          <p style="font-size: 0.82rem; color: #047857; margin-top: 8px;">
            Dikonfirmasi pada: <?= date('d F Y, H:i', strtotime($complaint['reporter_confirmed_at'])) ?> WITA
          </p>
        <?php else: ?>
          <h3 style="font-size: 1.15rem; font-weight: 800; color: #1e3a8a; margin-bottom: 6px;">
            Konfirmasi Hasil Penanganan Gangguan
          </h3>
          <p style="font-size: 0.88rem; color: #334155; max-width: 600px; margin: 0 auto 20px;">
            Teknisi kami telah menyelesaikan penanganan. Mohon periksa kembali apakah jaringan internet / perangkat di ruangan Anda sudah berfungsi dengan baik.
          </p>

          <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
            <!-- Button 1: Solved -->
            <form action="<?= site_url('tracking/confirm/' . $complaint['tracking_token']) ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="confirm_solved">
              <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 0.95rem; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);">
                ✅ Gangguan Sudah Selesai
              </button>
            </form>

            <!-- Button 2: Reopen Modal Trigger -->
            <button type="button" onclick="document.getElementById('reopen_modal').style.display='flex';" style="background: #f59e0b; color: #0f172a; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 0.95rem; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);">
              ⚠️ Gangguan Masih Terjadi
            </button>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Modal for Reopen Reason -->
  <div id="reopen_modal" style="display: none; position: fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.6); z-index:999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:12px; width:90%; max-width:480px; padding:24px; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
      <h3 style="font-size: 1.1rem; font-weight: 800; color: #b91c1c; margin-bottom: 8px;">Buka Kembali Laporan Aduan</h3>
      <p style="font-size: 0.85rem; color: #475569; margin-bottom: 16px;">
        Silakan jelaskan kendala atau gejala yang masih dialami agar teknisi kami dapat melakukan pengecekan ulang:
      </p>

      <form action="<?= site_url('tracking/confirm/' . $complaint['tracking_token']) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="reopen">
        <textarea name="reopen_reason" rows="4" class="form-control" placeholder="Contoh: Internet sempat lancar 10 menit kemudian lampu modem kembali berkedip merah..." required style="margin-bottom: 16px;"></textarea>
        
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" onclick="document.getElementById('reopen_modal').style.display='none';" class="quick-track-btn" style="background: #e2e8f0; color: #334155;">Batal</button>
          <button type="submit" class="quick-track-btn" style="background: #ef4444; color: #fff;">Kirim & Buka Kembali</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Reporter's Initial Photos Gallery -->
  <?php if (!empty($reporterPhotos)): ?>
    <div class="silani-card" style="margin-bottom: 24px;">
      <div class="silani-card-header">
        <div class="silani-card-title">
          <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          Foto Kendala yang Dilampirkan Pelapor
        </div>
      </div>
      <div class="silani-card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px;">
          <?php foreach ($reporterPhotos as $photo): ?>
            <a href="<?= base_url(esc($photo['file_path'])) ?>" target="_blank" style="border: 1px solid var(--border); border-radius: 8px; overflow: hidden; display: block; height: 140px;">
              <img src="<?= base_url(esc($photo['file_path'])) ?>" alt="Foto Kendala" style="width: 100%; height: 100%; object-fit: cover;">
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Timeline Penanganan (History Log) -->
  <div class="silani-card">
    <div class="silani-card-header">
      <div class="silani-card-title">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Riwayat & Timeline Penanganan
      </div>
    </div>

    <div class="silani-card-body">
      <div class="timeline-vertical">
        <?php foreach ($histories as $hist): ?>
          <div class="timeline-node">
            <div class="timeline-time">
              <?= date('d M Y, H:i', strtotime($hist['created_at'])) ?> WITA
            </div>
            <div class="timeline-header">
              <span class="badge-status <?= esc($hist['status_to']) ?>" style="font-size:0.7rem; padding: 2px 8px; vertical-align: middle; margin-right: 6px;">
                <?= esc($hist['status_to']) ?>
              </span>
              Oleh: <?= esc($hist['actor_name']) ?> (<?= esc($hist['actor_role']) ?>)
            </div>
            <?php if (!empty($hist['notes'])): ?>
              <div class="timeline-body">
                <?= nl2br(esc($hist['notes'])) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div style="text-align: center; margin-top: 30px;">
    <a href="<?= site_url() ?>" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600; color: var(--muted); font-size: 0.9rem;">
      ← Kembali ke Halaman Utama SILANI POLMAN
    </a>
  </div>

</main>

<?= $this->endSection() ?>
