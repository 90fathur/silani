<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
  <div>
    <h3 style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">Daftar Organisasi Perangkat Daerah (OPD)</h3>
    <span style="font-size: 11px; color: var(--admin-text-muted);">Pemerintah Kabupaten Polewali Mandar</span>
  </div>

  <button type="button" onclick="openAddOpdModal()" class="btn-admin btn-admin-primary">
    + Tambah OPD Baru
  </button>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
      Semua OPD Terdaftar (<?= count($opds) ?>)
    </div>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Nama OPD / Satker</th>
            <th style="width: 130px;">Kode Singkatan</th>
            <th>Kontak / PIC</th>
            <th>Alamat Kantor</th>
            <th style="width: 90px; text-align: center;">Status</th>
            <th style="width: 100px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($opds as $idx => $opd): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td style="font-weight: 600; color: #0f172a;">
                <?= esc($opd['name']) ?>
              </td>
              <td class="mono" style="font-weight: 700; color: #2563eb;">
                <?= esc($opd['code'] ?? '-') ?>
              </td>
              <td>
                <div style="font-weight: 500;"><?= esc($opd['contact_person'] ?? '-') ?></div>
                <div style="font-size: 10.5px; color: var(--admin-text-muted);"><?= esc($opd['phone'] ?? '-') ?></div>
              </td>
              <td style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 11px;">
                <?= esc($opd['address'] ?? '-') ?>
              </td>
              <td style="text-align: center;">
                <?php if ($opd['is_active']): ?>
                  <span class="badge-admin SELESAI">Aktif</span>
                <?php else: ?>
                  <span class="badge-admin DITOLAK">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 4px;">
                  <button type="button" class="btn-admin btn-admin-outline btn-admin-xs" onclick='editOpd(<?= json_encode($opd) ?>)'>
                    Edit
                  </button>
                  <form action="<?= site_url('admin/opd/delete/' . $opd['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete('Hapus OPD ini?');">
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

<!-- Modal Add / Edit OPD -->
<div class="admin-modal-backdrop" id="modal_opd">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title" id="modal_opd_title">Tambah OPD Baru</div>
      <button class="admin-modal-close" onclick="closeModal('modal_opd')">&times;</button>
    </div>
    <form action="<?= site_url('admin/opd/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="opd_form_id">

      <div class="admin-modal-body">
        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nama Resmi OPD / Satker <span style="color:#ef4444;">*</span></label>
          <input type="text" name="name" id="opd_form_name" class="filter-input" style="width: 100%;" placeholder="Contoh: Dinas Kesehatan" required>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Kode Singkatan:</label>
          <input type="text" name="code" id="opd_form_code" class="filter-input" style="width: 100%;" placeholder="Contoh: DINKES">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
          <div>
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nama Kontak / PIC:</label>
            <input type="text" name="contact_person" id="opd_form_pic" class="filter-input" style="width: 100%;" placeholder="PIC Jaringan">
          </div>
          <div>
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">No. HP / WA:</label>
            <input type="text" name="phone" id="opd_form_phone" class="filter-input" style="width: 100%;" placeholder="08xxxxxxxxxx">
          </div>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Alamat Kantor:</label>
          <textarea name="address" id="opd_form_address" rows="2" class="filter-input" style="width: 100%;" placeholder="Jl. ..."></textarea>
        </div>

        <div>
          <label style="font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
            <input type="checkbox" name="is_active" id="opd_form_active" value="1" checked>
            <span>Status Aktif (Ditampilkan pada formulir pengaduan)</span>
          </label>
        </div>
      </div>

      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_opd')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Simpan OPD</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddOpdModal() {
  document.getElementById('modal_opd_title').innerText = 'Tambah OPD Baru';
  document.getElementById('opd_form_id').value = '';
  document.getElementById('opd_form_name').value = '';
  document.getElementById('opd_form_code').value = '';
  document.getElementById('opd_form_pic').value = '';
  document.getElementById('opd_form_phone').value = '';
  document.getElementById('opd_form_address').value = '';
  document.getElementById('opd_form_active').checked = true;
  openModal('modal_opd');
}

function editOpd(opd) {
  document.getElementById('modal_opd_title').innerText = 'Edit Data OPD';
  document.getElementById('opd_form_id').value = opd.id;
  document.getElementById('opd_form_name').value = opd.name;
  document.getElementById('opd_form_code').value = opd.code || '';
  document.getElementById('opd_form_pic').value = opd.contact_person || '';
  document.getElementById('opd_form_phone').value = opd.phone || '';
  document.getElementById('opd_form_address').value = opd.address || '';
  document.getElementById('opd_form_active').checked = (opd.is_active == 1);
  openModal('modal_opd');
}
</script>

<?= $this->endSection() ?>
