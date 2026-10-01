<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 16px;">
  
  <!-- Left: General App Settings -->
  <div>
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">
          <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          Pengaturan Umum Sistem
        </div>
      </div>

      <div class="admin-card-body">
        <form action="<?= site_url('admin/settings/save-general') ?>" method="post">
          <?= csrf_field() ?>

          <div style="margin-bottom: 10px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nama Aplikasi:</label>
            <input type="text" name="app_name" value="<?= esc($config['app_name'] ?? 'SILANI POLMAN') ?>" class="filter-input" style="width: 100%;" required>
          </div>

          <div style="margin-bottom: 10px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Tagline / Keterangan:</label>
            <input type="text" name="app_tagline" value="<?= esc($config['app_tagline'] ?? '') ?>" class="filter-input" style="width: 100%;">
          </div>

          <div style="margin-bottom: 10px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Instansi Pengelola:</label>
            <input type="text" name="office_name" value="<?= esc($config['office_name'] ?? '') ?>" class="filter-input" style="width: 100%;">
          </div>

          <div style="margin-bottom: 10px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Alamat Kantor:</label>
            <textarea name="office_address" rows="2" class="filter-input" style="width: 100%;"><?= esc($config['office_address'] ?? '') ?></textarea>
          </div>

          <div style="margin-bottom: 10px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nomor WA Helpdesk (Publik):</label>
            <input type="text" name="helpdesk_phone" value="<?= esc($config['helpdesk_phone'] ?? '') ?>" class="filter-input" style="width: 100%;" placeholder="08xxxxxxxxxx">
          </div>

          <div style="margin-bottom: 10px; background: #eff6ff; border: 1px solid #bfdbfe; padding: 10px; border-radius: 6px;">
            <label style="display:block; font-weight:700; margin-bottom:3px; font-size:11.5px; color: #1e40af;">
              👨‍💻 Nomor WhatsApp Admin (Penerima Laporan Pertama):
            </label>
            <input type="text" name="admin_phone" value="<?= esc($waSettings['admin_phone'] ?? '08124148559') ?>" class="filter-input mono" style="width: 100%; font-weight: 700; color: #1e40af;" placeholder="08124148559">
            <span style="font-size: 10px; color: #1e40af; display: block; margin-top: 3px;">
              Laporan baru dari OPD masuk ke nomor ini terlebih dahulu untuk diverifikasi & ditautkan nomor internet/SID sebelum disiarkan ke grup teknisi.
            </span>
          </div>

          <div style="margin-bottom: 10px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Email Helpdesk:</label>
            <input type="email" name="helpdesk_email" value="<?= esc($config['helpdesk_email'] ?? '') ?>" class="filter-input" style="width: 100%;">
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Awalan Nomor Tiket:</label>
            <input type="text" name="ticket_prefix" value="<?= esc($config['ticket_prefix'] ?? 'NET') ?>" class="filter-input mono" style="width: 100%;">
            <span style="font-size: 10px; color: var(--admin-text-muted);">Format akhir: {PREFIX}-YYYY-XXXXXX</span>
          </div>

          <button type="submit" class="btn-admin btn-admin-primary" style="width: 100%; justify-content: center;">
            Simpan Pengaturan Umum
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Right: WhatsApp Notification Templates -->
  <div>
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">
          <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
          Kelola Template Notifikasi WhatsApp Otomatis
        </div>
      </div>

      <div class="admin-card-body" style="padding: 0;">
        <div style="background: #f8fafc; border-bottom: 1px solid var(--admin-border); padding: 10px 14px; font-size: 11px; color: #475569;">
          <strong>Variabel Dinamis yang Tersedia:</strong><br>
          <code class="mono" style="color: #2563eb;">{{ticket_number}}</code>,
          <code class="mono" style="color: #2563eb;">{{nama_pelapor}}</code>,
          <code class="mono" style="color: #2563eb;">{{opd}}</code>,
          <code class="mono" style="color: #2563eb;">{{problem}}</code>,
          <code class="mono" style="color: #2563eb;">{{location}}</code>,
          <code class="mono" style="color: #2563eb;">{{sid}}</code>,
          <code class="mono" style="color: #2563eb;">{{nomor_internet}}</code>,
          <code class="mono" style="color: #2563eb;">{{internet_info}}</code>,
          <code class="mono" style="color: #2563eb;">{{technician_name}}</code>,
          <code class="mono" style="color: #2563eb;">{{technician_phone}}</code>,
          <code class="mono" style="color: #2563eb;">{{tracking_url}}</code>,
          <code class="mono" style="color: #2563eb;">{{action_taken}}</code>,
          <code class="mono" style="color: #2563eb;">{{solution}}</code>,
          <code class="mono" style="color: #2563eb;">{{notes}}</code>
        </div>

        <div style="display: flex; flex-direction: column;">
          <?php foreach ($templates as $tmpl): ?>
            <div style="border-bottom: 1px solid #f1f5f9; padding: 12px 14px;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <div>
                  <strong style="font-size: 12px; color: #0f172a;"><?= esc($tmpl['name']) ?></strong>
                  <code class="mono" style="font-size: 10px; color: #2563eb; margin-left: 6px;">[<?= esc($tmpl['code']) ?>]</code>
                </div>
                <div>
                  <button type="button" class="btn-admin btn-admin-outline btn-admin-xs" onclick='editTemplate(<?= json_encode($tmpl) ?>)'>
                    ✏️ Edit Template
                  </button>
                </div>
              </div>

              <p style="font-size: 11px; color: var(--admin-text-muted); margin-bottom: 6px;"><?= esc($tmpl['description'] ?? '') ?></p>

              <pre style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 8px 10px; font-size: 11px; font-family: var(--admin-font-mono); white-space: pre-wrap; margin: 0; color: #334155; max-height: 120px; overflow-y: auto;"><?= esc($tmpl['template']) ?></pre>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- Modal Edit Template -->
<div class="admin-modal-backdrop" id="modal_template">
  <div class="admin-modal" style="max-width: 580px;">
    <div class="admin-modal-header">
      <div class="admin-modal-title" id="modal_template_title">Edit Template Pesan WhatsApp</div>
      <button class="admin-modal-close" onclick="closeModal('modal_template')">&times;</button>
    </div>
    <form action="<?= site_url('admin/settings/save-template') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="template_id" id="tmpl_form_id">

      <div class="admin-modal-body">
        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Kode Template:</label>
          <input type="text" id="tmpl_form_code" class="filter-input mono" style="width: 100%; background: #f1f5f9;" readonly>
        </div>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Isi Template Pesan (Mendukung Markdown WhatsApp: *tebal*, _miring_):</label>
          <textarea name="template" id="tmpl_form_content" rows="10" class="filter-input mono" style="width: 100%; line-height: 1.4;" required></textarea>
        </div>

        <div>
          <label style="font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
            <input type="checkbox" name="is_active" id="tmpl_form_active" value="1" checked>
            <span>Aktifkan template notifikasi ini</span>
          </label>
        </div>
      </div>

      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_template')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Simpan Template</button>
      </div>
    </form>
  </div>
</div>

<script>
function editTemplate(tmpl) {
  document.getElementById('modal_template_title').innerText = 'Edit Template: ' + tmpl.name;
  document.getElementById('tmpl_form_id').value = tmpl.id;
  document.getElementById('tmpl_form_code').value = tmpl.code;
  document.getElementById('tmpl_form_content').value = tmpl.template;
  document.getElementById('tmpl_form_active').checked = (tmpl.is_active == 1);
  openModal('modal_template');
}
</script>

<?= $this->endSection() ?>
