<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
  <div>
    <h3 style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">Daftar Tim Teknis Lapangan</h3>
    <span style="font-size: 11px; color: var(--admin-text-muted);">Pengelolaan Kontak & Penugasan WhatsApp Teknisi Jaringan Diskominfo SP Kab. Polewali Mandar</span>
  </div>

  <button type="button" onclick="openAddTechModal()" class="btn-admin btn-admin-primary">
    + Tambah Teknisi Baru
  </button>
</div>

<!-- SOP Flow Banner -->
<div style="background: linear-gradient(135deg, #eff6ff 0%, #f0fdf4 100%); border: 1px solid #bfdbfe; border-radius: 6px; padding: 12px 14px; margin-bottom: 14px; display: flex; align-items: flex-start; gap: 12px;">
  <div style="background: #2563eb; color: #fff; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
    📲
  </div>
  <div style="font-size: 11.5px; color: #1e3a8a; line-height: 1.55;">
    <strong style="color: #1e40af; font-size: 12px;">Alur Kerja Tim Teknis Lapangan (100% WhatsApp - Tanpa Akun Web):</strong><br>
    Dinas Kominfo memantau perkembangan aduan dari OPD dan meneruskannya ke WhatsApp teknisi. Teknisi di lapangan tidak perlu login web, melainkan mengupdate status pengerjaan langsung via balasan chat WhatsApp:<br>
    • Ketik <code style="background: #dbeafe; color: #1e40af; padding: 2px 6px; border-radius: 3px; font-weight: 700;">PROSES_NOMORTIKET</code> ➔ Status tiket otomatis berubah menjadi <strong>DIPROSES</strong> & pelapor menerima notifikasi mulai kerja.<br>
    • Ketik <code style="background: #dcfce7; color: #166534; padding: 2px 6px; border-radius: 3px; font-weight: 700;">SELESAI_NOMORTIKET &lt;catatan/solusi&gt;</code> ➔ Status tiket otomatis berubah menjadi <strong>SELESAI</strong> & pelapor menerima konfirmasi hasil perbaikan.
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      Teknisi Lapangan Terdaftar (<?= count($technicians) ?>)
    </div>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Nama Lengkap</th>
            <th>Nomor WhatsApp (Gateway)</th>
            <th>Keahlian / Spesialisasi</th>
            <th style="width: 120px; text-align: center;">Status Kesiapan</th>
            <th style="width: 80px; text-align: center;">Aktif</th>
            <th style="width: 100px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($technicians as $idx => $t): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td style="font-weight: 600; color: #0f172a;">
                <?= esc($t['name']) ?>
                <div style="font-size: 10px; color: var(--admin-text-muted); font-weight: normal;">
                  <?= esc($t['email'] ?: 'Tanpa Email') ?>
                </div>
              </td>
              <td class="mono">
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $t['phone']) ?>" target="_blank" style="color: #16a34a; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                  <span><?= esc($t['phone']) ?></span>
                  <span style="font-size: 12px;">💬</span>
                </a>
              </td>
              <td>
                <span style="font-weight: 500; color: #2563eb;"><?= esc($t['specialization'] ?? 'Teknisi Jaringan') ?></span>
              </td>
              <td style="text-align: center;">
                <?php if ($t['status'] === 'available'): ?>
                  <span class="badge-admin SELESAI" style="font-size: 10px;">Available</span>
                <?php elseif ($t['status'] === 'busy'): ?>
                  <span class="badge-admin DIPROSES" style="font-size: 10px;">Busy (Di Lapangan)</span>
                <?php else: ?>
                  <span class="badge-admin DITOLAK" style="font-size: 10px;">Off Duty</span>
                <?php endif; ?>
              </td>
              <td style="text-align: center;">
                <?= $t['is_active'] ? '<span style="color:#16a34a; font-weight:bold;">✓</span>' : '<span style="color:#ef4444; font-weight:bold;">✗</span>' ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 4px;">
                  <button type="button" class="btn-admin btn-admin-outline btn-admin-xs" onclick='editTech(<?= json_encode($t) ?>)'>
                    Edit
                  </button>
                  <form action="<?= site_url('admin/technicians/delete/' . $t['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete('Hapus data teknisi ini?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-admin btn-admin-danger btn-admin-xs">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Add / Edit Tech -->
<div class="admin-modal-backdrop" id="modal_tech">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title" id="modal_tech_title">Tambah Teknisi Baru</div>
      <button class="admin-modal-close" onclick="closeModal('modal_tech')">&times;</button>
    </div>
    <form action="<?= site_url('admin/technicians/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="tech_form_id">

      <div class="admin-modal-body">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 8px 10px; margin-bottom: 12px; font-size: 11px; color: #475569;">
          ℹ️ Teknisi tidak memerlukan akun login. Cukup daftarkan nomor WhatsApp aktif yang akan menerima penugasan tiket dan merespons via WA bot.
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nama Lengkap Teknisi <span style="color:#ef4444;">*</span></label>
          <input type="text" name="name" id="tech_form_name" class="filter-input" style="width: 100%;" placeholder="Contoh: Ahmad Fauzi" required>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nomor HP / WhatsApp Aktif <span style="color:#ef4444;">*</span></label>
          <input type="text" name="phone" id="tech_form_phone" class="filter-input" style="width: 100%;" placeholder="08xxxxxxxxxx" required>
          <span style="font-size: 10px; color: var(--admin-text-muted);">Notifikasi WhatsApp penugasan baru akan dikirimkan ke nomor ini.</span>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Email (Opsional):</label>
          <input type="email" name="email" id="tech_form_email" class="filter-input" style="width: 100%;" placeholder="email@polmankab.go.id">
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Bidang Keahlian / Spesialisasi:</label>
          <input type="text" name="specialization" id="tech_form_spec" class="filter-input" style="width: 100%;" placeholder="Contoh: Fiber Optic & Splicing, Mikrotik Router, Access Point">
        </div>

        <div style="margin-bottom: 12px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Status Kesiapan:</label>
          <select name="status" id="tech_form_status" class="filter-input" style="width: 100%;">
            <option value="available">Available (Siap Ditugaskan)</option>
            <option value="busy">Busy (Sedang di Lapangan)</option>
            <option value="off">Off Duty (Libur / Tidak Bertugas)</option>
          </select>
        </div>

        <div>
          <label style="font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
            <input type="checkbox" name="is_active" id="tech_form_active" value="1" checked>
            <span>Aktifkan teknisi untuk penugasan</span>
          </label>
        </div>
      </div>

      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_tech')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Simpan Data Teknisi</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddTechModal() {
  document.getElementById('modal_tech_title').innerText = 'Tambah Teknisi Baru';
  document.getElementById('tech_form_id').value = '';
  document.getElementById('tech_form_name').value = '';
  document.getElementById('tech_form_phone').value = '';
  document.getElementById('tech_form_email').value = '';
  document.getElementById('tech_form_spec').value = '';
  document.getElementById('tech_form_status').value = 'available';
  document.getElementById('tech_form_active').checked = true;
  openModal('modal_tech');
}

function editTech(tech) {
  document.getElementById('modal_tech_title').innerText = 'Edit Data Teknisi';
  document.getElementById('tech_form_id').value = tech.id;
  document.getElementById('tech_form_name').value = tech.name;
  document.getElementById('tech_form_phone').value = tech.phone;
  document.getElementById('tech_form_email').value = tech.email || '';
  document.getElementById('tech_form_spec').value = tech.specialization || '';
  document.getElementById('tech_form_status').value = tech.status;
  document.getElementById('tech_form_active').checked = (tech.is_active == 1);
  openModal('modal_tech');
}
</script>

<?= $this->endSection() ?>
