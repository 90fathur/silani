<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Action Header Bar -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
  <div style="display: flex; align-items: center; gap: 10px;">
    <a href="<?= site_url('admin/complaints') ?>" class="btn-admin btn-admin-outline" title="Kembali ke Daftar">
      ← Kembali
    </a>
    <h3 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0;">
      TIKET: <span class="mono" style="color: #2563eb;"><?= esc($complaint['ticket_number']) ?></span>
    </h3>
    <span class="badge-admin <?= esc($complaint['status']) ?>" style="font-size: 11px; padding: 3px 10px;">
      <?= esc($complaint['status']) ?>
    </span>
  </div>

  <div style="display: flex; gap: 6px; flex-wrap: wrap;">
    <!-- Broadcast ke Grup WhatsApp Langsung -->
    <form action="<?= site_url('admin/complaints/broadcast-group/' . $complaint['id']) ?>" method="post" style="display:inline;">
      <?= csrf_field() ?>
      <button type="submit" class="btn-admin btn-admin-primary" style="background:#15803d; border-color:#166534;" title="Kirim / Broadcast tiket ini ke Grup WhatsApp">
        📢 Kirim ke Grup WA
      </button>
    </form>

    <button type="button" onclick="openModal('modal_assign_tech')" class="btn-admin btn-admin-outline" title="Tugaskan manual ke teknisi tertentu (Opsional)">
      👤 Tugaskan Manual
    </button>

    <button type="button" onclick="openModal('modal_update_status')" class="btn-admin btn-admin-warning">
      ⚙️ Ubah Status
    </button>

    <button type="button" onclick="openModal('modal_resolve')" class="btn-admin btn-admin-success">
      ✓ Tandai Selesai
    </button>

    <a href="<?= site_url('tracking/' . $complaint['tracking_token']) ?>" target="_blank" class="btn-admin btn-admin-outline" title="Lihat Tampilan Publik Pelapor">
      🔗 Link Tracking
    </a>

    <form action="<?= site_url('admin/complaints/delete/' . $complaint['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete('Hapus tiket aduan ini secara permanen?');">
      <?= csrf_field() ?>
      <button type="submit" class="btn-admin btn-admin-danger" title="Hapus Laporan">
        🗑️
      </button>
    </form>
  </div>
</div>

<!-- Main Detail Grid -->
<div class="detail-grid">
  
  <!-- Left Column: Details & Technical Resolution -->
  <div>
    
    <!-- General Information Card -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">
          <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Informasi Pengaduan & Identitas
        </div>
        <span style="font-size: 11px; color: var(--admin-text-muted);">
          Dibuat: <?= date('d M Y, H:i', strtotime($complaint['created_at'])) ?> WITA
        </span>
      </div>

      <div class="admin-card-body" style="padding: 0;">
        <table class="info-table">
          <tr>
            <td class="label">Organisasi Perangkat Daerah</td>
            <td class="val"><strong><?= esc($complaint['opd_name']) ?></strong></td>
          </tr>
          <tr>
            <td class="label">Nama Pelapor</td>
            <td class="val"><?= esc($complaint['reporter_name']) ?></td>
          </tr>
          <tr>
            <td class="label">Jabatan / Bagian</td>
            <td class="val"><?= esc($complaint['reporter_position'] ?? '-') ?></td>
          </tr>
          <tr>
            <td class="label">Nomor WhatsApp</td>
            <td class="val">
              <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $complaint['reporter_phone']) ?>" target="_blank" style="color: #16a34a; font-family: var(--admin-font-mono); font-weight: 700;">
                <?= esc($complaint['reporter_phone']) ?> 💬
              </a>
            </td>
          </tr>
          <tr>
            <td class="label">Jenis Gangguan</td>
            <td class="val">
              <span style="font-weight: 700; color: #b91c1c;"><?= esc($complaint['category_name']) ?></span>
              <span style="font-size: 10.5px; color: var(--admin-text-muted);"> (Tingkat Keparahan: <?= ucfirst(esc($complaint['severity_level'])) ?>)</span>
            </td>
          </tr>
          <tr>
            <td class="label">Lokasi / Ruangan</td>
            <td class="val"><?= esc($complaint['location']) ?></td>
          </tr>
          <tr>
            <td class="label">Waktu Gangguan</td>
            <td class="val"><?= date('d F Y, H:i', strtotime($complaint['incident_at'])) ?> WITA</td>
          </tr>
          <tr>
            <td class="label">Serial Number</td>
            <td class="val"><?= esc($complaint['serial_number'] ?? '-') ?></td>
          </tr>
          <tr>
            <td class="label">Uraian Kendala</td>
            <td class="val" style="line-height: 1.5;"><?= nl2br(esc($complaint['description'])) ?></td>
          </tr>
        </table>
      </div>
    </div>

    <!-- Card Data Internet (WMS / HSI) -->
    <div class="admin-card" style="border-top: 3px solid <?= !empty($complaint['internet_service_id']) ? ($complaint['internet_type'] === 'WMS' ? '#2563eb' : '#10b981') : '#cbd5e1' ?>;">
      <div class="admin-card-header" style="background: <?= !empty($complaint['internet_service_id']) ? ($complaint['internet_type'] === 'WMS' ? '#eff6ff' : '#f0fdf4') : '#f8fafc' ?>;">
        <div class="admin-card-title" style="display: flex; align-items: center; gap: 8px;">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
          <span>Data Jaringan Internet Terdaftar</span>
          <?php if (!empty($complaint['internet_service_id'])): ?>
            <?php if (!empty($complaint['internet_provider']) && strcasecmp($complaint['internet_provider'], 'Telkom') !== 0): ?>
              <span style="background: #7c3aed; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 99px;">🛰️ <?= esc($complaint['internet_provider']) ?> (<?= esc($complaint['internet_type']) ?>)</span>
            <?php elseif ($complaint['internet_type'] === 'WMS'): ?>
              <span style="background: #2563eb; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 99px;">📶 WMS (Sheet 2)</span>
            <?php else: ?>
              <span style="background: #10b981; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 99px;">🌐 HSI / IndiHome (Sheet 1)</span>
            <?php endif; ?>
          <?php else: ?>
            <span style="background: #e2e8f0; color: #64748b; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 99px;">Belum Dicocokkan</span>
          <?php endif; ?>
        </div>

        <div style="display: flex; gap: 6px;">
          <button type="button" onclick="openMatchInternetModal()" class="btn-admin btn-admin-primary" style="padding: 4px 10px; font-size: 11.5px; display: inline-flex; align-items: center; gap: 4px;">
            🔍 <?= !empty($complaint['internet_service_id']) ? 'Ganti Pencocokan' : 'Cocokkan Data Internet' ?>
          </button>
          <?php if (!empty($complaint['internet_service_id'])): ?>
            <a href="<?= site_url('admin/internet-services/unlink-complaint/' . $complaint['id']) ?>" 
               onclick="return confirm('Apakah Anda yakin ingin melepas tautan data internet dari tiket ini?')" 
               class="btn-admin btn-admin-outline" style="padding: 4px 10px; font-size: 11.5px; color: #ef4444; border-color: #fca5a5;">
              Lepas
            </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="admin-card-body">
        <?php if (!empty($complaint['internet_service_id'])): ?>
          <table class="detail-table">
            <tr>
              <td class="label">Instansi / Titik Lokasi</td>
              <td class="val" style="font-weight: 800; color: #0f172a; font-size: 13px;">
                <?= esc($complaint['internet_location']) ?>
                <span style="font-size: 11px; font-weight: normal; color: #64748b;">(<?= esc($complaint['internet_service_type']) ?>)</span>
              </td>
            </tr>

            <?php if ($complaint['internet_type'] === 'WMS'): ?>
              <tr>
                <td class="label">SID (Service ID)</td>
                <td class="val">
                  <span style="font-family: monospace; font-size: 13px; font-weight: 800; color: #1e40af; background: #eff6ff; padding: 2px 8px; border-radius: 4px; border: 1px solid #bfdbfe;">
                    <?= esc($complaint['internet_sid']) ?>
                  </span>
                  <button type="button" onclick="copyText('<?= esc($complaint['internet_sid']) ?>')" style="background: none; border: none; cursor: pointer; color: #64748b;" title="Salin SID">📋</button>
                </td>
              </tr>
              <tr>
                <td class="label">Sales Order</td>
                <td class="val" style="font-family: monospace;"><?= esc($complaint['internet_sales_order'] ?? '-') ?></td>
              </tr>
            <?php else: ?>
              <tr>
                <td class="label">Nomor Internet</td>
                <td class="val">
                  <span style="font-family: monospace; font-size: 13px; font-weight: 800; color: #0f172a; background: #f8fafc; padding: 2px 8px; border-radius: 4px; border: 1px solid #cbd5e1;">
                    <?= esc($complaint['nomor_internet']) ?>
                  </span>
                  <button type="button" onclick="copyText('<?= esc($complaint['nomor_internet']) ?>')" style="background: none; border: none; cursor: pointer; color: #64748b;" title="Salin Nomor">📋</button>
                </td>
              </tr>
              <tr>
                <td class="label">Nomor Telpon</td>
                <td class="val" style="font-family: monospace;"><?= esc($complaint['internet_phone'] ?? '-') ?></td>
              </tr>
              <tr>
                <td class="label">SC (Service Code)</td>
                <td class="val" style="font-family: monospace;"><?= esc($complaint['internet_sc'] ?? '-') ?></td>
              </tr>
            <?php endif; ?>

            <tr>
              <td class="label">Bandwidth & Status</td>
              <td class="val">
                <span style="background: #e0f2fe; color: #0369a1; font-weight: 700; padding: 2px 8px; border-radius: 4px; font-size: 11px;">
                  ⚡ <?= esc($complaint['internet_bandwidth'] ?? '20 Mbps') ?>
                </span>
                <span style="background: #dcfce7; color: #166534; font-weight: 700; padding: 2px 8px; border-radius: 4px; font-size: 11px; margin-left: 6px;">
                  ✓ <?= esc($complaint['internet_status']) ?>
                </span>
              </td>
            </tr>

            <?php if (!empty($complaint['internet_notes'])): ?>
              <tr>
                <td class="label">Catatan / Titik ODP</td>
                <td class="val" style="color: #b45309; font-weight: 600;">
                  📌 <?= esc($complaint['internet_notes']) ?>
                </td>
              </tr>
            <?php endif; ?>
          </table>

        <?php else: ?>
          <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px; text-align: center;">
            <p style="font-size: 12px; color: #64748b; margin: 0 0 10px 0;">
              ℹ️ Tiket aduan dari <strong><?= esc($complaint['opd_name']) ?></strong> ini belum dicocokkan dengan titik layanan internet Telkom.
            </p>

            <?php if (!empty($suggestedInternetServices)): ?>
              <div style="text-align: left; margin-top: 10px; border-top: 1px solid #e2e8f0; padding-top: 10px;">
                <span style="font-size: 11px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                  Rekomendasi Titik Layanan Sesuai OPD Ini:
                </span>
                <div style="display: flex; flex-direction: column; gap: 6px;">
                  <?php foreach (array_slice($suggestedInternetServices, 0, 4) as $sugg): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; background: #fff; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 6px;">
                      <div>
                        <span style="font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 4px; background: <?= $sugg['type'] === 'WMS' ? '#dbeafe; color: #1e40af;' : ($sugg['type'] === 'HSI' ? '#dcfce7; color: #15803d;' : '#ede9fe; color: #6d28d9;') ?>">
                          <?= esc(($sugg['provider'] ?? 'Telkom') !== 'Telkom' ? $sugg['provider'] . ' • ' . $sugg['type'] : $sugg['type']) ?>
                        </span>
                        <strong style="font-size: 12px; color: #0f172a; margin-left: 6px;"><?= esc($sugg['instansi_lokasi']) ?></strong>
                        <span style="font-size: 11px; color: #64748b; margin-left: 8px; font-family: monospace;">
                          <?= !empty($sugg['sid']) ? 'SID: ' . esc($sugg['sid']) : 'No. Internet: ' . esc($sugg['nomor_internet'] ?: '-') ?>
                        </span>
                      </div>
                      <form action="<?= site_url('admin/internet-services/link-complaint') ?>" method="post" style="margin: 0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="complaint_id" value="<?= $complaint['id'] ?>">
                        <input type="hidden" name="internet_service_id" value="<?= $sugg['id'] ?>">
                        <button type="submit" class="btn-admin btn-admin-primary" style="padding: 3px 8px; font-size: 11px;">
                          Tautkan Ini
                        </button>
                      </form>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <div style="margin-top: 12px;">
              <button type="button" onclick="openMatchInternetModal()" class="btn-admin btn-admin-primary" style="font-size: 12px;">
                🔍 Cari & Cocokkan Titik Layanan Lainnya
              </button>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Foto Pelapor Card -->
    <?php if (!empty($reporterPhotos)): ?>
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="admin-card-title">
            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Foto Dilampirkan Pelapor (<?= count($reporterPhotos) ?> Foto)
          </div>
        </div>
        <div class="admin-card-body">
          <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;">
            <?php foreach ($reporterPhotos as $photo): ?>
              <a href="<?= base_url(esc($photo['file_path'])) ?>" target="_blank" style="border: 1px solid var(--admin-border); border-radius: 4px; overflow: hidden; display: block; height: 110px;">
                <img src="<?= base_url(esc($photo['file_path'])) ?>" alt="Foto Aduan" style="width: 100%; height: 100%; object-fit: cover;">
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Technical Resolution Card (If Selesai) -->
    <?php if ($complaint['status'] === 'SELESAI' || !empty($complaint['resolved_at'])): ?>
      <div class="admin-card" style="border-left: 3px solid #10b981;">
        <div class="admin-card-header" style="background: #f0fdf4;">
          <div class="admin-card-title" style="color: #065f46;">
            ✓ Rincian Tindakan Penanganan Selesai
          </div>
          <span style="font-size: 11px; color: #047857;">
            Selesai: <?= date('d M Y, H:i', strtotime($complaint['resolved_at'])) ?> WITA
          </span>
        </div>
        <div class="admin-card-body">
          <div style="display: flex; flex-direction: column; gap: 10px; font-size: 12px;">
            <div>
              <strong style="color: #065f46; display: block; font-size: 11px;">🔍 PENYEBAB MASALAH:</strong>
              <div style="background: #f8fafc; padding: 8px 10px; border-radius: 4px; border: 1px solid #e2e8f0;">
                <?= nl2br(esc($complaint['root_cause'] ?? '-')) ?>
              </div>
            </div>

            <div>
              <strong style="color: #065f46; display: block; font-size: 11px;">🛠️ TINDAKAN / PENANGANAN:</strong>
              <div style="background: #f8fafc; padding: 8px 10px; border-radius: 4px; border: 1px solid #e2e8f0;">
                <?= nl2br(esc($complaint['action_taken'] ?? '-')) ?>
              </div>
            </div>

            <div>
              <strong style="color: #065f46; display: block; font-size: 11px;">💡 SOLUSI / PENCEGAHAN:</strong>
              <div style="background: #f8fafc; padding: 8px 10px; border-radius: 4px; border: 1px solid #e2e8f0;">
                <?= nl2br(esc($complaint['solution'] ?? '-')) ?>
              </div>
            </div>

            <?php if (!empty($resolutionPhotos)): ?>
              <div>
                <strong style="color: #065f46; display: block; font-size: 11px; margin-bottom: 4px;">📷 BUKTI FOTO SETELAH PENANGANAN:</strong>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 8px;">
                  <?php foreach ($resolutionPhotos as $rP): ?>
                    <a href="<?= base_url(esc($rP['file_path'])) ?>" target="_blank" style="border: 1px solid var(--admin-border); border-radius: 4px; overflow: hidden; display: block; height: 100px;">
                      <img src="<?= base_url(esc($rP['file_path'])) ?>" alt="Bukti Penanganan" style="width: 100%; height: 100%; object-fit: cover;">
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Timeline History Log -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">
          <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Audit Timeline & Riwayat Perubahan Status
        </div>
      </div>
      <div class="admin-card-body">
        <div class="timeline-vertical" style="margin-top: 0;">
          <?php foreach ($histories as $h): ?>
            <div class="timeline-node" style="margin-bottom: 14px;">
              <div class="timeline-time">
                <?= date('d M Y H:i', strtotime($h['created_at'])) ?> WITA
              </div>
              <div class="timeline-header" style="font-size: 12px;">
                <span class="badge-admin <?= esc($h['status_to']) ?>" style="font-size: 9.5px; padding: 1px 5px;">
                  <?= esc($h['status_to']) ?>
                </span>
                <span style="font-weight: 600; color: #0f172a;">Oleh: <?= esc($h['actor_name']) ?></span>
                <span style="color: #64748b; font-size: 10.5px;">(<?= esc($h['actor_role']) ?>)</span>
              </div>
              <?php if (!empty($h['notes'])): ?>
                <div class="timeline-body" style="font-size: 11.5px; padding: 6px 10px; margin-top: 3px;">
                  <?= nl2br(esc($h['notes'])) ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Right Column: Status & Assignment Controls, Quick Note, WhatsApp Log -->
  <div>
    
    <!-- Status & Technician Summary Card -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Status Penanganan</div>
      </div>
      <div class="admin-card-body" style="display: flex; flex-direction: column; gap: 10px;">
        <div>
          <span style="font-size: 10.5px; color: var(--admin-text-muted); text-transform: uppercase; font-weight: 600;">Status Terkini</span>
          <div style="margin-top: 2px;">
            <span class="badge-admin <?= esc($complaint['status']) ?>" style="font-size: 12px; padding: 4px 10px;">
              ● <?= esc($complaint['status']) ?>
            </span>
          </div>
        </div>

        <div>
          <span style="font-size: 10.5px; color: var(--admin-text-muted); text-transform: uppercase; font-weight: 600;">Teknisi Bertugas</span>
          <div style="font-size: 12.5px; font-weight: 700; color: #0f172a; margin-top: 2px;">
            <?= esc($complaint['technician_name'] ?: 'Belum ditugaskan') ?>
          </div>
          <?php if (!empty($complaint['technician_phone'])): ?>
            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $complaint['technician_phone']) ?>" target="_blank" style="font-size: 11px; color: #16a34a; font-family: var(--admin-font-mono);">
              <?= esc($complaint['technician_phone']) ?>
            </a>
          <?php endif; ?>
        </div>

        <div>
          <span style="font-size: 10.5px; color: var(--admin-text-muted); text-transform: uppercase; font-weight: 600;">Konfirmasi Pelapor</span>
          <div style="font-size: 11.5px; margin-top: 2px;">
            <?php if ($complaint['reporter_confirmed']): ?>
              <span style="color: #059669; font-weight: 700;">✓ Dikonfirmasi Selesai</span>
            <?php else: ?>
              <span style="color: var(--admin-text-muted);">Belum dikonfirmasi pelapor</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Internal Note Box -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Tambah Catatan Internal</div>
      </div>
      <div class="admin-card-body">
        <form action="<?= site_url('admin/complaints/add-note/' . $complaint['id']) ?>" method="post">
          <?= csrf_field() ?>
          <textarea name="note" rows="3" class="filter-input" style="width: 100%; margin-bottom: 8px;" placeholder="Tuliskan catatan teknis, pengecekan, atau update internal..." required></textarea>
          <button type="submit" class="btn-admin btn-admin-primary" style="width: 100%; justify-content: center;">
            Simpan Catatan ke Timeline
          </button>
        </form>
      </div>
    </div>

    <!-- WhatsApp Logs Box for this Complaint -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">
          <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.071.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.159.57 4.186 1.564 5.942l-1.564 5.716 5.86-1.536c1.716.945 3.69 1.488 5.79 1.488 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/></svg>
          Notifikasi WhatsApp (<?= count($waMessages) ?>)
        </div>
      </div>
      <div class="admin-card-body" style="padding: 0;">
        <?php if (!empty($waMessages)): ?>
          <div style="max-height: 250px; overflow-y: auto;">
            <?php foreach ($waMessages as $wm): ?>
              <div style="padding: 8px 12px; border-bottom: 1px solid #f1f5f9; font-size: 11px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                  <span class="mono" style="font-weight: 600;"><?= esc($wm['phone_number']) ?></span>
                  <span class="badge-admin <?= esc($wm['status']) ?>" style="font-size: 9px; padding: 1px 4px;">
                    <?= esc($wm['status']) ?>
                  </span>
                </div>
                <div style="color: var(--admin-text-muted); font-size: 10px;">
                  <?= date('d M H:i', strtotime($wm['created_at'])) ?>
                  <?= !empty($wm['sent_at']) ? '• Terkirim ' . date('H:i', strtotime($wm['sent_at'])) : '' ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div style="padding: 14px; text-align: center; color: var(--admin-text-muted); font-size: 11px;">
            Belum ada log pesan WhatsApp untuk tiket ini.
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div>

<!-- Modal 1: Assign Technician -->
<div class="admin-modal-backdrop" id="modal_assign_tech">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title">📲 Teruskan Aduan ke Tim Teknis via WhatsApp</div>
      <button class="admin-modal-close" onclick="closeModal('modal_assign_tech')">&times;</button>
    </div>
    <form action="<?= site_url('admin/complaints/assign-technician/' . $complaint['id']) ?>" method="post">
      <?= csrf_field() ?>
      <div class="admin-modal-body">
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 4px; padding: 8px 10px; margin-bottom: 12px; font-size: 11px; color: #1e40af; line-height: 1.45;">
          <strong>Alur Kerja Tanpa Akun Web:</strong><br>
          Dinas Kominfo memantau aduan OPD dan meneruskannya ke Tim Teknis. Rincian tiket gangguan dan tautan foto publik akan otomatis dikirimkan ke WhatsApp teknisi. Teknisi merespons pengerjaan langsung via WhatsApp (ketik <code>PROSES_<?= esc($complaint['ticket_number']) ?></code> dan <code>SELESAI_<?= esc($complaint['ticket_number']) ?></code>).
        </div>

        <p style="font-size: 11.5px; color: #475569; margin-bottom: 10px;">
          Pilih teknisi yang akan menangani gangguan di <strong><?= esc($complaint['opd_name']) ?></strong>:
        </p>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:4px; font-size:11.5px;">Pilih Teknisi Lapangan:</label>
          <select name="technician_id" class="filter-input" style="width: 100%;" required>
            <option value="">-- Pilih Teknisi Jaringan --</option>
            <?php foreach ($technicians as $tech): ?>
              <option value="<?= $tech['id'] ?>" <?= $complaint['technician_id'] == $tech['id'] ? 'selected' : '' ?>>
                <?= esc($tech['name']) ?> (WA: <?= esc($tech['phone']) ?>) - <?= esc($tech['specialization'] ?? 'Umum') ?> [<?= strtoupper(esc($tech['status'])) ?>]
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_assign_tech')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Kirim Penugasan ke WhatsApp Teknisi</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 2: Update Status -->
<div class="admin-modal-backdrop" id="modal_update_status">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title">⚙️ Perbarui Status Aduan</div>
      <button class="admin-modal-close" onclick="closeModal('modal_update_status')">&times;</button>
    </div>
    <form action="<?= site_url('admin/complaints/update-status/' . $complaint['id']) ?>" method="post">
      <?= csrf_field() ?>
      <div class="admin-modal-body">
        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:4px; font-size:11.5px;">Pilih Status Baru:</label>
          <select name="status" class="filter-input" style="width: 100%;" required>
            <option value="DIVERIFIKASI" <?= $complaint['status'] === 'DIVERIFIKASI' ? 'selected' : '' ?>>DIVERIFIKASI (Aduan disetujui helpdesk)</option>
            <option value="DIPROSES" <?= $complaint['status'] === 'DIPROSES' ? 'selected' : '' ?>>DIPROSES (Teknisi mulai menangani)</option>
            <option value="MENUNGGU" <?= $complaint['status'] === 'MENUNGGU' ? 'selected' : '' ?>>MENUNGGU (Menunggu sparepart/vendor/pihak ketiga)</option>
            <option value="DITOLAK" <?= $complaint['status'] === 'DITOLAK' ? 'selected' : '' ?>>DITOLAK (Aduan tidak valid/duplikat)</option>
            <option value="BARU" <?= $complaint['status'] === 'BARU' ? 'selected' : '' ?>>BARU (Kembalikan ke antrean baru)</option>
          </select>
        </div>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:4px; font-size:11.5px;">Catatan Perubahan (Akan dikirim ke Pelapor jika ada):</label>
          <textarea name="notes" rows="3" class="filter-input" style="width: 100%;" placeholder="Alasan penolakan / komponen yang ditunggu..."></textarea>
        </div>
      </div>
      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_update_status')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-warning">Simpan & Kirim Notifikasi</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 3: Resolve (Mark Selesai) -->
<div class="admin-modal-backdrop" id="modal_resolve">
  <div class="admin-modal" style="max-width: 580px;">
    <div class="admin-modal-header" style="background: #f0fdf4;">
      <div class="admin-modal-title" style="color: #065f46; display: flex; align-items: center; gap: 6px;">
        <span>✓ Tandai Selesai (Penyelesaian Tiket)</span>
      </div>
      <button class="admin-modal-close" onclick="closeModal('modal_resolve')">&times;</button>
    </div>
    <form action="<?= site_url('admin/complaints/resolve/' . $complaint['id']) ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="admin-modal-body">
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 10px 12px; border-radius: 6px; font-size: 11.5px; color: #1e40af; margin-bottom: 14px; line-height: 1.5;">
          Tiket akan ditutup dengan status <strong>SELESAI</strong> dan notifikasi rincian penyelesaian otomatis dikirimkan ke WhatsApp pelapor.
        </div>

        <!-- 1. Tindakan Penanganan (Utama & Wajib) -->
        <div style="margin-bottom: 12px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
            <label style="font-weight:700; font-size:12px; color: #0f172a;">
              Tindakan Penanganan yang Dilakukan <span style="color:#ef4444;">*</span>
            </label>
            <span style="font-size: 10.5px; color: var(--admin-text-muted);">Wajib diisi</span>
          </div>

          <!-- Quick Templates / Chip Pilihan Cepat -->
          <div style="display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 6px;">
            <button type="button" class="btn-admin" style="padding: 2px 8px; font-size: 10.5px; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;" onclick="setQuickAction('Konfigurasi SSID / Mode WMS dan password telah berhasil diperbarui. Koneksi Wi-Fi berfungsi normal.')">
              ⚡ Ganti Mode WMS/Wi-Fi
            </button>
            <button type="button" class="btn-admin" style="padding: 2px 8px; font-size: 10.5px; background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;" onclick="setQuickAction('Koneksi kabel LAN/FO telah diperbaiki dan distabilkan. Akses internet kembali normal.')">
              ⚡ Perbaikan Kabel/Jaringan
            </button>
            <button type="button" class="btn-admin" style="padding: 2px 8px; font-size: 10.5px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a;" onclick="setQuickAction('Perangkat modem/router/AP telah direstart dan dikonfigurasi ulang. Jaringan kembali aktif.')">
              ⚡ Reset/Setting Perangkat
            </button>
          </div>

          <textarea id="resolve_action_taken" name="action_taken" rows="2" class="filter-input" style="width: 100%; font-size: 12px;" placeholder="Tuliskan tindakan yang dilakukan, misal: Perubahan mode Wi-Fi WMS ke WPA selesai dan koneksi telah normal..." required><?= esc($complaint['action_taken'] ?? '') ?></textarea>
        </div>

        <!-- 2. Penyebab Masalah (Opsional) -->
        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px; color: #475569;">
            Penyebab Masalah (Opsional)
          </label>
          <input type="text" name="root_cause" class="filter-input" style="width: 100%; font-size: 12px;" placeholder="Misal: Permintaan perubahan sandi Wi-Fi / core FO putus (Boleh dikosongkan)" value="<?= esc($complaint['root_cause'] ?? '') ?>">
        </div>

        <!-- 3. Solusi / Catatan Lanjutan (Opsional) -->
        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px; color: #475569;">
            Solusi / Rekomendasi Tambahan (Opsional)
          </label>
          <input type="text" name="solution" class="filter-input" style="width: 100%; font-size: 12px;" placeholder="Misal: Koneksi dipantau berkala / perangkat ditempatkan aman (Boleh dikosongkan)" value="<?= esc($complaint['solution'] ?? '') ?>">
        </div>

        <!-- 4. Foto Bukti Selesai (Opsional) -->
        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px; color: #475569;">
            Foto Bukti Penanganan (Opsional - Lampirkan jika ada)
          </label>
          <input type="file" name="resolution_photo" accept="image/*" class="filter-input" style="width: 100%; padding: 6px; font-size: 11.5px;">
          <span style="font-size: 10.5px; color: var(--admin-text-muted);">Jika berupa perbaikan fisik lapangan, lampirkan foto sesudah penanganan (JPG/PNG/WebP maks 5MB).</span>
        </div>
      </div>
      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_resolve')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-success" style="font-weight: 700;">✓ Simpan Selesai & Kirim Notifikasi WA</button>
      </div>
    </form>
  </div>
</div>

<script>
function setQuickAction(text) {
  const el = document.getElementById('resolve_action_taken');
  if (el) {
    el.value = text;
    el.focus();
  }
}
</script>

<!-- Modal 4: Cocokkan Data Internet (WMS / HSI) -->
<div class="admin-modal-backdrop" id="modal_match_internet">
  <div class="admin-modal" style="max-width: 680px; max-height: 85vh; display: flex; flex-direction: column;">
    <div class="admin-modal-header" style="background: #eff6ff;">
      <div class="admin-modal-title" style="color: #1e40af; display: flex; align-items: center; gap: 8px;">
        <span>🌐 Cocokkan Titik Jaringan Internet (Telkom WMS / HSI)</span>
      </div>
      <button class="admin-modal-close" onclick="closeModal('modal_match_internet')">&times;</button>
    </div>
    
    <div class="admin-modal-body" style="padding: 16px 20px; overflow-y: auto; flex: 1;">
      <p style="font-size: 11.5px; color: #64748b; margin: 0 0 12px 0;">
        Pilih titik layanan resmi dari Telkom yang sesuai dengan aduan dari <strong><?= esc($complaint['opd_name']) ?></strong> (<?= esc($complaint['location']) ?>):
      </p>

      <!-- Live Search Box -->
      <div style="margin-bottom: 14px;">
        <input type="text" id="internet_service_search" onkeyup="filterInternetList(this.value)" placeholder="Ketik kata kunci: nama instansi, nomor internet, SID, telpon, atau ODP..." 
               class="filter-input" style="width: 100%; padding: 10px 14px; font-size: 12.5px; border: 2px solid #93c5fd; border-radius: 8px; box-sizing: border-box;">
      </div>

      <!-- Container list of internet services -->
      <div id="internet_list_container" style="display: flex; flex-direction: column; gap: 8px; max-height: 380px; overflow-y: auto; padding-right: 4px;">
        <div id="internet_loading" style="text-align: center; padding: 20px; color: #94a3b8;">
          Memuat data layanan internet...
        </div>
      </div>
    </div>

    <div class="admin-modal-footer">
      <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_match_internet')">Tutup</button>
    </div>
  </div>
</div>

<script>
function openMatchInternetModal() {
  openModal('modal_match_internet');
  const searchInput = document.getElementById('internet_service_search');
  if (searchInput) searchInput.value = '';
  loadInternetServices('');
}

function loadInternetServices(keyword) {
  const container = document.getElementById('internet_list_container');
  container.innerHTML = '<div style="text-align:center; padding:20px; color:#94a3b8;">Memuat data titik layanan...</div>';

  fetch('<?= site_url("admin/internet-services/ajax-search") ?>?opd_id=<?= $complaint["opd_id"] ?>&q=' + encodeURIComponent(keyword))
    .then(r => r.json())
    .then(data => {
      if (!data.results || data.results.length === 0) {
        container.innerHTML = '<div style="text-align:center; padding:30px; color:#94a3b8;">Tidak ada data titik layanan yang cocok. Coba kata kunci lain.</div>';
        return;
      }
      let html = '';
      data.results.forEach(s => {
        const isWms = s.type === 'WMS';
        const isHsi = s.type === 'HSI';
        const provLabel = (s.provider && s.provider.toLowerCase() !== 'telkom') ? `${s.provider} • ` : '';
        const badgeStyle = isWms
          ? 'background:#dbeafe; color:#1e40af;'
          : (isHsi ? 'background:#dcfce7; color:#15803d;' : 'background:#ede9fe; color:#6d28d9;');
        const typeBadge = `<span style="${badgeStyle} font-size:10px; font-weight:800; padding:2px 6px; border-radius:4px;">${provLabel}${s.type}</span>`;

        const parts = [];
        if (s.sid) parts.push(`<span style="font-family:monospace; font-weight:700; color:#1e40af;">SID: ${s.sid}</span>`);
        if (s.nomor_internet) parts.push(`<span style="font-family:monospace; font-weight:700; color:#0f172a;">No: ${s.nomor_internet}</span>`);
        if (s.sales_order) parts.push(`SO: ${s.sales_order}`);
        if (s.nomor_telpon) parts.push(`Telp: ${s.nomor_telpon}`);
        if (s.sc_number) parts.push(`SC: ${s.sc_number}`);
        const ident = parts.join(' | ');

        html += `
          <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center; background: #fff; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
            <div>
              <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 3px;">
                ${typeBadge}
                <strong style="font-size: 12.5px; color: #0f172a;">${s.instansi_lokasi}</strong>
              </div>
              <div style="font-size: 11px; color: #64748b;">
                ${ident} ${s.bandwidth ? ' • ⚡ ' + s.bandwidth : ''}
              </div>
              ${s.notes ? `<div style="font-size: 10.5px; color: #b45309; margin-top: 2px;">📌 ${s.notes}</div>` : ''}
            </div>
            <form action="<?= site_url('admin/internet-services/link-complaint') ?>" method="post" style="margin: 0; flex-shrink: 0; margin-left: 10px;">
              <?= csrf_field() ?>
              <input type="hidden" name="complaint_id" value="<?= $complaint['id'] ?>">
              <input type="hidden" name="internet_service_id" value="${s.id}">
              <button type="submit" class="btn-admin btn-admin-primary" style="padding: 4px 10px; font-size: 11.5px; white-space: nowrap;">
                ✓ Pilih & Tautkan
              </button>
            </form>
          </div>
        `;
      });
      container.innerHTML = html;
    })
    .catch(err => {
      container.innerHTML = '<div style="color:#ef4444; padding:20px; text-align:center;">Gagal memuat data: ' + err + '</div>';
    });
}

let searchTimer;
function filterInternetList(val) {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    loadInternetServices(val);
  }, 250);
}

function copyText(txt) {
  navigator.clipboard.writeText(txt).then(() => {
    alert('Tersalin ke clipboard: ' + txt);
  });
}
</script>

<?= $this->endSection() ?>
