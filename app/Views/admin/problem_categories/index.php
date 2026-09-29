<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
  <div>
    <h3 style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">Kategori Jenis Gangguan Jaringan</h3>
    <span style="font-size: 11px; color: var(--admin-text-muted);">Klasifikasi masalah helpdesk & penentuan tingkat keparahan</span>
  </div>

  <button type="button" onclick="openAddCatModal()" class="btn-admin btn-admin-primary">
    + Tambah Kategori Baru
  </button>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
      Jenis Gangguan Terdaftar (<?= count($categories) ?>)
    </div>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Nama Jenis Gangguan</th>
            <th>Deskripsi / Gejala Masalah</th>
            <th style="width: 120px; text-align: center;">Tingkat Keparahan</th>
            <th style="width: 80px; text-align: center;">Status</th>
            <th style="width: 100px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $idx => $cat): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td style="font-weight: 700; color: #0f172a;">
                <?= esc($cat['name']) ?>
              </td>
              <td style="font-size: 11px; color: #475569; max-width: 320px;">
                <?= esc($cat['description'] ?? '-') ?>
              </td>
              <td style="text-align: center;">
                <?php if ($cat['severity_level'] === 'kritis'): ?>
                  <span class="badge-admin DITOLAK">Kritis</span>
                <?php elseif ($cat['severity_level'] === 'tinggi'): ?>
                  <span class="badge-admin DITUGASKAN">Tinggi</span>
                <?php elseif ($cat['severity_level'] === 'sedang'): ?>
                  <span class="badge-admin BARU">Sedang</span>
                <?php else: ?>
                  <span class="badge-admin SELESAI">Rendah</span>
                <?php endif; ?>
              </td>
              <td style="text-align: center;">
                <?= $cat['is_active'] ? '✓ Aktif' : '✗ Nonaktif' ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 4px;">
                  <button type="button" class="btn-admin btn-admin-outline btn-admin-xs" onclick='editCat(<?= json_encode($cat) ?>)'>
                    Edit
                  </button>
                  <form action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete('Hapus kategori ini?');">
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

<!-- Modal Add / Edit Category -->
<div class="admin-modal-backdrop" id="modal_cat">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title" id="modal_cat_title">Tambah Kategori Baru</div>
      <button class="admin-modal-close" onclick="closeModal('modal_cat')">&times;</button>
    </div>
    <form action="<?= site_url('admin/categories/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="cat_form_id">

      <div class="admin-modal-body">
        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nama Jenis Gangguan <span style="color:#ef4444;">*</span></label>
          <input type="text" name="name" id="cat_form_name" class="filter-input" style="width: 100%;" placeholder="Contoh: Fiber Optic Putus" required>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Tingkat Keparahan / Urgensi <span style="color:#ef4444;">*</span></label>
          <select name="severity_level" id="cat_form_severity" class="filter-input" style="width: 100%;" required>
            <option value="rendah">Rendah (Low)</option>
            <option value="sedang">Sedang (Medium)</option>
            <option value="tinggi">Tinggi (High)</option>
            <option value="kritis">Kritis (Down Total / Critical)</option>
          </select>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Deskripsi / Petunjuk Identifikasi:</label>
          <textarea name="description" id="cat_form_desc" rows="3" class="filter-input" style="width: 100%;" placeholder="Gejala atau karakteristik kendala..."></textarea>
        </div>

        <div>
          <label style="font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
            <input type="checkbox" name="is_active" id="cat_form_active" value="1" checked>
            <span>Tampilkan di formulir aduan publik</span>
          </label>
        </div>
      </div>

      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_cat')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Simpan Kategori</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddCatModal() {
  document.getElementById('modal_cat_title').innerText = 'Tambah Kategori Baru';
  document.getElementById('cat_form_id').value = '';
  document.getElementById('cat_form_name').value = '';
  document.getElementById('cat_form_severity').value = 'sedang';
  document.getElementById('cat_form_desc').value = '';
  document.getElementById('cat_form_active').checked = true;
  openModal('modal_cat');
}

function editCat(cat) {
  document.getElementById('modal_cat_title').innerText = 'Edit Kategori Gangguan';
  document.getElementById('cat_form_id').value = cat.id;
  document.getElementById('cat_form_name').value = cat.name;
  document.getElementById('cat_form_severity').value = cat.severity_level;
  document.getElementById('cat_form_desc').value = cat.description || '';
  document.getElementById('cat_form_active').checked = (cat.is_active == 1);
  openModal('modal_cat');
}
</script>

<?= $this->endSection() ?>
