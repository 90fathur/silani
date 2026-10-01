<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Gateway Connection Status & Counter Cards -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
  <div style="display: flex; align-items: center; gap: 12px;">
    <?php if ($isEnabled): ?>
      <span class="badge-admin SELESAI" style="font-size: 12px; padding: 4px 10px;">
        ● Gateway Aktif
      </span>
    <?php else: ?>
      <span class="badge-admin DITOLAK" style="font-size: 12px; padding: 4px 10px;">
        ● Gateway Nonaktif
      </span>
    <?php endif; ?>

    <span style="font-size: 12px; color: var(--admin-text-muted);">
      Provider: <strong>CloudChat WhatsApp API</strong>
      <?= !empty($gatewayNumber) ? ' (No: ' . esc($gatewayNumber) . ')' : '' ?>
    </span>
  </div>

  <div style="display: flex; gap: 8px;">
    <form action="<?= site_url('admin/whatsapp/test-connection') ?>" method="post" style="display: inline;">
      <?= csrf_field() ?>
      <button type="submit" class="btn-admin btn-admin-outline">
        ⚡ Cek Koneksi (Ping)
      </button>
    </form>

    <button type="button" onclick="openModal('modal_test_message')" class="btn-admin btn-admin-primary">
      📤 Kirim Pesan Tes
    </button>

    <button type="button" onclick="openModal('modal_test_group')" class="btn-admin btn-admin-outline" style="background:#f0fdf4; border-color:#86efac; color:#166534;">
      👥 Tes Kirim ke Grup
    </button>

    <form action="<?= site_url('admin/whatsapp/process-queue') ?>" method="post" style="display: inline;">
      <?= csrf_field() ?>
      <button type="submit" class="btn-admin btn-admin-warning">
        🔄 Proses Antrean (<?= $stats['pending'] ?>)
      </button>
    </form>
  </div>
</div>

<!-- Metric Counters -->
<div class="metric-grid">
  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Pesan Hari Ini</span>
      <div class="metric-icon-wrap" style="background:#eff6ff; color:#2563eb;">💬</div>
    </div>
    <div class="metric-value"><?= number_format($stats['total_today']) ?></div>
    <span class="metric-sub">Total inbound + outbound</span>
  </div>

  <div class="metric-card" style="border-left: 3px solid #10b981;">
    <div class="metric-header">
      <span class="metric-label">Berhasil Terkirim</span>
      <div class="metric-icon-wrap" style="background:#ecfdf5; color:#059669;">✓</div>
    </div>
    <div class="metric-value" style="color:#059669;"><?= number_format($stats['success']) ?></div>
    <span class="metric-sub">Terkirim / Terbaca</span>
  </div>

  <div class="metric-card" style="border-left: 3px solid #ef4444;">
    <div class="metric-header">
      <span class="metric-label">Gagal Terkirim</span>
      <div class="metric-icon-wrap" style="background:#fef2f2; color:#dc2626;">✗</div>
    </div>
    <div class="metric-value" style="color:#dc2626;"><?= number_format($stats['failed']) ?></div>
    <span class="metric-sub">Perlu kirim ulang</span>
  </div>

  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Pesan Masuk (Bot)</span>
      <div class="metric-icon-wrap" style="background:#fdf4ff; color:#a21caf;">📥</div>
    </div>
    <div class="metric-value"><?= number_format($stats['inbound']) ?></div>
    <span class="metric-sub">Incoming messages</span>
  </div>

  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Pesan Keluar</span>
      <div class="metric-icon-wrap" style="background:#f0f9ff; color:#0284c7;">📤</div>
    </div>
    <div class="metric-value"><?= number_format($stats['outbound']) ?></div>
    <span class="metric-sub">Outgoing notifications</span>
  </div>

  <div class="metric-card" style="border-left: 3px solid #f59e0b;">
    <div class="metric-header">
      <span class="metric-label">Antrean Tertunda</span>
      <div class="metric-icon-wrap" style="background:#fffbeb; color:#d97706;">⏳</div>
    </div>
    <div class="metric-value" style="color:#d97706;"><?= number_format($stats['pending']) ?></div>
    <span class="metric-sub">Pending Queue Job</span>
  </div>
</div>

<!-- Configuration Form Card -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Konfigurasi CloudChat WhatsApp Gateway API
    </div>
    <span style="font-size: 11px; color: #16a34a; font-weight: 600;">🔒 Token tersimpan aman & terenkripsi di server</span>
  </div>

  <div class="admin-card-body">
    <form action="<?= site_url('admin/whatsapp/update-settings') ?>" method="post">
      <?= csrf_field() ?>

      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 12px;">
        <div>
          <label style="display:block; font-weight:600; font-size:11.5px; margin-bottom:4px;">API URL Endpoint:</label>
          <input type="text" name="api_url" value="<?= esc($settings['api_url']) ?>" class="filter-input" style="width: 100%;" placeholder="https://app.cloudchat.id/api/public/v1" required>
          <span style="font-size: 10px; color: var(--admin-text-muted);">Gunakan: <strong>https://app.cloudchat.id/api/public/v1</strong></span>
        </div>

        <div>
          <label style="display:block; font-weight:600; font-size:11.5px; margin-bottom:4px;">API Token CloudChat:</label>
          <div style="position: relative; display: flex; align-items: center;">
            <input type="password" id="input_api_token" name="api_token" value="<?= esc($decryptedToken ?? '') ?>" class="filter-input" style="width: 100%; padding-right: 32px;" placeholder="Masukkan API Token CloudChat">
            <button type="button" onclick="toggleTokenView()" style="position: absolute; right: 6px; background: none; border: none; cursor: pointer; padding: 4px 6px; font-size: 13px; color: var(--admin-text-muted);" title="Lihat / Sembunyikan Token">
              👁️
            </button>
          </div>
          <span style="font-size: 10px; color: var(--admin-text-muted);">Token tersimpan dan terenkripsi. Klik ikon mata untuk melihat/mengedit.</span>
        </div>

        <div>
          <label style="display:block; font-weight:600; font-size:11.5px; margin-bottom:4px;">Instance / Device ID:</label>
          <input type="text" name="instance_id" value="<?= esc($settings['instance_id']) ?>" class="filter-input" style="width: 100%;" placeholder="inst_123456">
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display:block; font-weight:600; font-size:11.5px; margin-bottom:4px;">Nomor Pengirim Gateway:</label>
          <input type="text" name="gateway_number" value="<?= esc($settings['gateway_number']) ?>" class="filter-input" style="width: 100%;" placeholder="081242334400">
        </div>

        <div>
          <label style="display:block; font-weight:600; font-size:11.5px; margin-bottom:4px;">Webhook Secret / Signature Token:</label>
          <input type="text" name="webhook_secret" value="<?= esc($settings['webhook_secret']) ?>" class="filter-input" style="width: 100%; font-family:var(--admin-font-mono);">
        </div>

        <div>
          <label style="display:block; font-weight:600; font-size:11.5px; margin-bottom:4px;">Status Gateway WhatsApp:</label>
          <div style="margin-top: 6px;">
            <label style="font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
              <input type="checkbox" name="is_enabled" value="1" <?= $settings['is_enabled'] ? 'checked' : '' ?>>
              <span>Aktifkan pengiriman pesan otomatis</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Pengaturan Notifikasi ke Nomor HP Admin (Verifikator) -->
      <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 12px 14px; margin-bottom: 14px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
          <div style="display: flex; align-items: center; gap: 6px;">
            <span style="font-size: 14px;">👨‍💻</span>
            <strong style="font-size: 12px; color: #1e40af;">Nomor WhatsApp Admin (Verifikator Aduan Pertama)</strong>
            <span class="badge-admin DIPROSES" style="font-size: 10px;">Filter Verifikasi</span>
          </div>
          <span style="font-size: 11px; color: #1e3a8a;">Aduan baru masuk ke Admin dulu sebelum diteruskan ke grup</span>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; align-items: start;">
          <div>
            <label style="display:block; font-weight:600; font-size:11px; margin-bottom:4px; color: #1e40af;">
              Nomor WhatsApp Admin:
            </label>
            <input type="text" name="admin_phone" value="<?= esc($settings['admin_phone'] ?? '08124148559') ?>" class="filter-input" style="width: 100%; font-family: var(--admin-font-mono);" placeholder="Contoh: 08124148559">
            <div style="font-size: 10.5px; color: #1e40af; margin-top: 4px; line-height: 1.4;">
              Setiap kali ada laporan masuk dari OPD, pesan notifikasi beserta link detail akan dikirimkan ke nomor ini terlebih dahulu agar Admin dapat memeriksa, memverifikasi, dan menautkan nomor internet/SID sebelum disiarkan ke grup teknisi.
            </div>
          </div>

          <div>
            <label style="display:block; font-weight:600; font-size:11px; margin-bottom:4px; color: #1e40af;">
              Status Notifikasi Admin:
            </label>
            <label style="font-size: 11.5px; cursor: pointer; display: flex; align-items: center; gap: 6px; margin-top: 4px;">
              <input type="checkbox" name="notify_admin_new_complaint" value="1" <?= (!empty($settings['notify_admin_new_complaint'])) ? 'checked' : '' ?>>
              <span style="color: #1e3a8a; font-weight: 500;">📲 Kirim aduan baru ke WA Admin</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Pengaturan Broadcast Grup WhatsApp Tim Teknis -->
      <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px 14px; margin-bottom: 14px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
          <div style="display: flex; align-items: center; gap: 6px;">
            <span style="font-size: 14px;">👥</span>
            <strong style="font-size: 12px; color: #166534;">Grup WhatsApp Tim Teknis / Monitoring (Siaga Aduan OPD)</strong>
            <span class="badge-admin SELESAI" style="font-size: 10px;">Disiarkan Pasca Verifikasi</span>
          </div>
          <span style="font-size: 11px; color: #15803d;">Otomatis disiarkan ke grup setelah Admin memverifikasi & menautkan data internet</span>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; align-items: start;">
          <div>
            <label style="display:block; font-weight:600; font-size:11px; margin-bottom:4px; color: #166534;">
              ID / JID Grup WhatsApp Tim Teknis:
            </label>
            <div style="display: flex; gap: 6px;">
              <input type="text" name="team_group_id" value="<?= esc($settings['team_group_id'] ?? '') ?>" class="filter-input" style="width: 100%; font-family: var(--admin-font-mono);" placeholder="Contoh: 120363028391829384@g.us">
            </div>
            <div style="font-size: 10.5px; color: #15803d; margin-top: 4px; line-height: 1.4;">
              💡 <strong>Cara setting:</strong> Masukkan nomor bot gateway (<code><?= esc($settings['gateway_number'] ?: '081242334400') ?></code>) sebagai anggota grup WA tim teknisi. Salin <strong>Group ID (@g.us)</strong> dari dashboard CloudChat atau dari log pesan di bawah saat ada chat di grup.
            </div>
          </div>

          <div>
            <label style="display:block; font-weight:600; font-size:11px; margin-bottom:4px; color: #166534;">
              Otomasi Broadcast:
            </label>
            <label style="font-size: 11.5px; cursor: pointer; display: flex; align-items: center; gap: 6px; margin-top: 4px;">
              <input type="checkbox" name="notify_group_new_complaint" value="1" <?= (!empty($settings['notify_group_new_complaint'])) ? 'checked' : '' ?>>
              <span style="color: #14532d; font-weight: 500;">🚨 Kirim tiket baru otomatis ke grup</span>
            </label>
            <div style="margin-top: 8px;">
              <button type="button" onclick="openModal('modal_test_group')" class="btn-admin btn-admin-outline btn-admin-xs" style="background: white; border-color: #86efac; color: #166534;">
                ⚡ Tes Kirim Pesan ke Grup
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Webhook URL Display for copy-paste to CloudChat Dashboard -->
      <div style="background: #f8fafc; border: 1px solid var(--admin-border); border-radius: 6px; padding: 10px 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between;">
        <div>
          <strong style="font-size: 11px; color: #334155; display: block;">Webhook Callback URL (Pasang di Dashboard CloudChat Anda):</strong>
          <code class="mono" id="webhook_url_text" style="color: #2563eb; font-weight: 700; font-size: 12px;"><?= esc($settings['webhook_url'] ?: site_url('api/webhooks/cloudchat')) ?></code>
        </div>
        <button type="button" class="btn-admin btn-admin-outline btn-admin-xs" onclick="navigator.clipboard.writeText(document.getElementById('webhook_url_text').innerText); alert('URL Webhook berhasil disalin!');">
          📋 Salin URL
        </button>
      </div>

      <div style="display: flex; justify-content: flex-end;">
        <button type="submit" class="btn-admin btn-admin-primary">
          Simpan Konfigurasi Gateway
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Message Logs Table Card -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      Log Riwayat Pesan WhatsApp
    </div>

    <!-- Filter Form -->
    <form action="<?= site_url('admin/whatsapp') ?>" method="get" style="display:flex; align-items:center; gap:6px;">
      <select name="status" class="filter-input" style="padding: 3px 6px; font-size: 11px;">
        <option value="">-- Status --</option>
        <option value="SENT" <?= ($filters['status'] ?? '') === 'SENT' ? 'selected' : '' ?>>SENT</option>
        <option value="DELIVERED" <?= ($filters['status'] ?? '') === 'DELIVERED' ? 'selected' : '' ?>>DELIVERED</option>
        <option value="READ" <?= ($filters['status'] ?? '') === 'READ' ? 'selected' : '' ?>>READ</option>
        <option value="PENDING" <?= ($filters['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>PENDING</option>
        <option value="FAILED" <?= ($filters['status'] ?? '') === 'FAILED' ? 'selected' : '' ?>>FAILED</option>
      </select>

      <select name="direction" class="filter-input" style="padding: 3px 6px; font-size: 11px;">
        <option value="">-- Arah --</option>
        <option value="OUTBOUND" <?= ($filters['direction'] ?? '') === 'OUTBOUND' ? 'selected' : '' ?>>OUTBOUND (Keluar)</option>
        <option value="INBOUND" <?= ($filters['direction'] ?? '') === 'INBOUND' ? 'selected' : '' ?>>INBOUND (Masuk)</option>
      </select>

      <input type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" class="filter-input" placeholder="Cari nomor/tiket..." style="padding: 3px 6px; font-size: 11px; width: 130px;">
      <button type="submit" class="btn-admin btn-admin-primary btn-admin-xs">Filter</button>
    </form>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 50px;">ID</th>
            <th style="width: 80px;">Arah</th>
            <th style="width: 120px;">Nomor WA</th>
            <th style="width: 120px;">Tiket Terkait</th>
            <th>Isi Pesan (Preview)</th>
            <th style="width: 90px; text-align: center;">Status</th>
            <th style="width: 110px;">Waktu</th>
            <th style="width: 90px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($logs)): ?>
            <?php foreach ($logs as $l): ?>
              <tr>
                <td class="mono">#<?= $l['id'] ?></td>
                <td>
                  <?php if ($l['direction'] === 'OUTBOUND'): ?>
                    <span style="color: #2563eb; font-weight: 600;">📤 Out</span>
                  <?php else: ?>
                    <span style="color: #a21caf; font-weight: 600;">📥 In</span>
                  <?php endif; ?>
                </td>
                <td class="mono" style="font-weight: 600;">
                  <?= esc($l['phone_number']) ?>
                </td>
                <td class="mono">
                  <?php if (!empty($l['ticket_number'])): ?>
                    <a href="<?= site_url('admin/complaints/detail/' . $l['complaint_id']) ?>" style="font-weight: 700;">
                      <?= esc($l['ticket_number']) ?>
                    </a>
                  <?php else: ?>
                    <span style="color: var(--admin-text-muted);">-</span>
                  <?php endif; ?>
                </td>
                <td style="max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                  <?= esc(substr(strip_tags($l['message']), 0, 90)) ?>...
                </td>
                <td style="text-align: center;">
                  <span class="badge-admin <?= esc($l['status']) ?>">
                    <?= esc($l['status']) ?>
                  </span>
                </td>
                <td style="font-size: 11px; color: var(--admin-text-muted);">
                  <?= date('d/m/Y H:i', strtotime($l['created_at'])) ?>
                </td>
                <td style="text-align: center;">
                  <?php if ($l['direction'] === 'OUTBOUND' && in_array($l['status'], ['FAILED', 'PENDING'])): ?>
                    <form action="<?= site_url('admin/whatsapp/resend/' . $l['id']) ?>" method="post" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn-admin btn-admin-primary btn-admin-xs" title="Kirim Ulang Pesan">
                        🔄 Kirim Ulang
                      </button>
                    </form>
                  <?php else: ?>
                    <span style="font-size: 10px; color: #10b981;">✓ Selesai</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 24px; color: var(--admin-text-muted);">
                Belum ada riwayat pesan WhatsApp yang sesuai.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Send Test Message -->
<div class="admin-modal-backdrop" id="modal_test_message">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title">📤 Kirim Pesan Tes WhatsApp</div>
      <button class="admin-modal-close" onclick="closeModal('modal_test_message')">&times;</button>
    </div>
    <form action="<?= site_url('admin/whatsapp/test-message') ?>" method="post">
      <?= csrf_field() ?>
      <div class="admin-modal-body">
        <p style="font-size: 11.5px; color: #475569; margin-bottom: 12px;">
          Gunakan fitur ini untuk memvalidasi apakah koneksi CloudChat API berhasil mengirimkan pesan langsung ke nomor WhatsApp Anda.
        </p>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:4px; font-size:11.5px;">Nomor WhatsApp Tujuan:</label>
          <input type="text" name="test_phone" class="filter-input" style="width: 100%;" placeholder="Contoh: 081234567890" required>
        </div>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:4px; font-size:11.5px;">Isi Pesan Tes:</label>
          <textarea name="test_message" rows="3" class="filter-input" style="width: 100%;" required>Halo! Ini adalah pesan tes koneksi WhatsApp Gateway SILANI POLMAN - Kabupaten Polewali Mandar.</textarea>
        </div>
      </div>
      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_test_message')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Kirim Pesan Sekarang</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Send Test Group Message -->
<div class="admin-modal-backdrop" id="modal_test_group">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title">👥 Tes Kirim Pesan ke Grup WhatsApp</div>
      <button class="admin-modal-close" onclick="closeModal('modal_test_group')">&times;</button>
    </div>
    <form action="<?= site_url('admin/whatsapp/test-group-message') ?>" method="post">
      <?= csrf_field() ?>
      <div class="admin-modal-body">
        <p style="font-size: 11.5px; color: #475569; margin-bottom: 12px;">
          Gunakan fitur ini untuk memastikan bot Gateway dapat mengirimkan broadcast pesan ke Grup WhatsApp Tim Teknis / Monitoring.
        </p>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:4px; font-size:11.5px;">ID / JID Grup WhatsApp Tujuan:</label>
          <input type="text" name="team_group_id" value="<?= esc($settings['team_group_id'] ?? '') ?>" class="filter-input" style="width: 100%; font-family: var(--admin-font-mono);" placeholder="Contoh: 120363028391829384@g.us" required>
          <span style="font-size: 10.5px; color: var(--admin-text-muted); display: block; margin-top: 3px;">
            Pastikan nomor bot WhatsApp gateway telah di-invite ke dalam grup tersebut.
          </span>
        </div>
      </div>
      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_test_group')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Kirim Broadcast Tes ke Grup</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleTokenView() {
  const el = document.getElementById('input_api_token');
  if (el.type === 'password') {
    el.type = 'text';
  } else {
    el.type = 'password';
  }
}
</script>

<?= $this->endSection() ?>
