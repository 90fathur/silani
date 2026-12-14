<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
  <div>
    <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0 0 4px;">
      Kelola Daftar Survei (Multi-Survei)
    </h2>
    <p style="font-size: 0.84rem; color: #64748b; margin: 0;">
      Buat survei baru untuk ISP atau periode berbeda tanpa mengubah survei yang sudah ada. Setiap survei memiliki link dan rekapitulasi terpisah.
    </p>
  </div>
  <div style="display: flex; gap: 8px;">
    <a href="<?= site_url('admin/surveys') ?>" class="btn-admin btn-admin-outline">← Hasil Survei</a>
    <button type="button" onclick="document.getElementById('newSurveyModal').style.display='flex'" class="btn-admin btn-admin-primary">
      + Buat Survei Baru
    </button>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Daftar Form Survei Terdaftar (<?= count($forms) ?>)</div>
  </div>
  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Judul Survei</th>
            <th>ISP Terkunci</th>
            <th>Periode</th>
            <th>Link Publik</th>
            <th>Responden</th>
            <th>Status</th>
            <th style="text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($forms as $f): ?>
            <?php $pubUrl = !empty($f['is_default']) ? site_url('survei') : site_url('survei/f/' . $f['slug']); ?>
            <tr>
              <td>
                <div style="font-weight: 700; color: #0f172a;"><?= esc($f['title']) ?></div>
                <?php if (!empty($f['is_default'])): ?>
                  <span style="display: inline-block; font-size: 10px; font-weight: 800; background: #dbeafe; color: #1e40af; padding: 1px 7px; border-radius: 99px; margin-top: 2px;">★ Default (/survei)</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (!empty($f['isp_name'])): ?>
                  <span style="background: #ede9fe; color: #6d28d9; font-weight: 700; font-size: 11px; padding: 2px 8px; border-radius: 6px;">🔒 <?= esc($f['isp_name']) ?></span>
                <?php else: ?>
                  <span style="color: #64748b; font-size: 11.5px;">Bebas / Pilih</span>
                <?php endif; ?>
              </td>
              <td style="font-size: 12px;"><?= esc($f['period_label']) ?></td>
              <td>
                <div style="display: flex; align-items: center; gap: 6px;">
                  <code style="font-size: 11px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;"><?= esc($pubUrl) ?></code>
                  <button type="button" onclick="copyLink('<?= esc($pubUrl, 'js') ?>')" class="btn-admin btn-admin-outline btn-admin-xs">Salin</button>
                  <a href="<?= esc($pubUrl) ?>" target="_blank" class="btn-admin btn-admin-outline btn-admin-xs">Buka</a>
                </div>
              </td>
              <td>
                <a href="<?= site_url('admin/surveys?survey_form_id=' . $f['id']) ?>" style="font-weight: 800; color: #2563eb; text-decoration: none;">
                  <?= (int) ($f['response_count'] ?? 0) ?> Responden
                </a>
              </td>
              <td>
                <?php if (!empty($f['is_active'])): ?>
                  <span class="badge-admin SELESAI">Aktif</span>
                <?php else: ?>
                  <span class="badge-admin DITOLAK">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 4px; flex-wrap: wrap; justify-content: center;">
                  <a href="<?= site_url('admin/surveys/config/' . $f['id']) ?>" class="btn-admin btn-admin-primary btn-admin-xs">⚙️ Atur</a>
                  <?php if (empty($f['is_default'])): ?>
                    <form action="<?= site_url('admin/surveys/set-default-form/' . $f['id']) ?>" method="post" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn-admin btn-admin-outline btn-admin-xs">Jadikan Default</button>
                    </form>
                  <?php endif; ?>
                  <form action="<?= site_url('admin/surveys/toggle-form/' . $f['id']) ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-admin btn-admin-outline btn-admin-xs"><?= !empty($f['is_active']) ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                  </form>
                  <?php if (empty($f['is_default'])): ?>
                    <form action="<?= site_url('admin/surveys/delete-form/' . $f['id']) ?>" method="post" onsubmit="return confirm('Hapus form survei ini?');" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn-admin btn-admin-danger btn-admin-xs">Hapus</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Buat Survei Baru -->
<div id="newSurveyModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #fff; width: 100%; max-width: 520px; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
    <div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
      <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #0f172a;">Buat Survei Baru</h3>
      <button type="button" onclick="document.getElementById('newSurveyModal').style.display='none'" style="background: none; border: none; font-size: 18px; cursor: pointer; color: #64748b;">✕</button>
    </div>
    <form action="<?= site_url('admin/surveys/create-form') ?>" method="post" style="padding: 20px; display: flex; flex-direction: column; gap: 12px;">
      <?= csrf_field() ?>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Judul Survei Baru *</label>
        <input type="text" name="title" class="filter-input" style="width: 100%;" placeholder="Contoh: Survei Evaluasi ISP Biznet Januari 2027" required>
      </div>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
        <div>
          <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">ISP Terkunci (Opsional)</label>
          <input type="text" name="isp_name" class="filter-input" style="width: 100%;" placeholder="Contoh: Biznet / Pricom">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Label Periode *</label>
          <input type="text" name="period_label" class="filter-input" style="width: 100%;" value="Desember 2026" required>
        </div>
      </div>
      <div>
        <label style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 4px;">Salin Pertanyaan Dari Survei</label>
        <select name="clone_from_id" class="filter-input" style="width: 100%;">
          <option value="0">-- Mulai dari Template Standar (Default) --</option>
          <?php foreach ($forms as $f): ?>
            <option value="<?= $f['id'] ?>">Salin dari: <?= esc($f['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 8px;">
        <button type="button" onclick="document.getElementById('newSurveyModal').style.display='none'" class="btn-admin btn-admin-outline">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Buat &amp; Atur Pertanyaan →</button>
      </div>
    </form>
  </div>
</div>

<script>
function copyLink(url) {
  navigator.clipboard.writeText(url).then(() => alert('Link disalin: ' + url));
}
</script>

<?= $this->endSection() ?>
