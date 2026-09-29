<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
  <div>
    <h3 style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">Kelola Pengguna Sistem Helpdesk</h3>
    <span style="font-size: 11px; color: var(--admin-text-muted);">Akses akun Administrator, Operator Helpdesk, dan Teknisi</span>
  </div>

  <button type="button" onclick="openAddUserModal()" class="btn-admin btn-admin-primary">
    + Tambah Pengguna Baru
  </button>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">
      <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      Daftar Pengguna Terdaftar (<?= count($users) ?>)
    </div>
  </div>

  <div class="admin-card-body" style="padding: 0;">
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th style="width: 110px; text-align: center;">Peran (Role)</th>
            <th style="width: 80px; text-align: center;">Status</th>
            <th style="width: 100px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $idx => $u): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td style="font-weight: 600; color: #0f172a;">
                <?= esc($u['name']) ?>
                <?php if ($u['id'] == session()->get('user_id')): ?>
                  <span style="font-size: 10px; color: #2563eb; font-weight: 700;">(Anda)</span>
                <?php endif; ?>
              </td>
              <td class="mono" style="font-weight: 700; color: #1e3a8a;">
                <?= esc($u['username']) ?>
              </td>
              <td style="color: var(--admin-text-muted); font-size: 11px;">
                <?= esc($u['email']) ?>
              </td>
              <td class="mono">
                <?= esc($u['phone'] ?? '-') ?>
              </td>
              <td style="text-align: center;">
                <span class="badge-admin <?= $u['role'] === 'superadmin' ? 'DITOLAK' : ($u['role'] === 'admin' ? 'BARU' : 'SELESAI') ?>">
                  <?= ucfirst(esc($u['role'])) ?>
                </span>
              </td>
              <td style="text-align: center;">
                <?= $u['status'] === 'active' ? '✓ Aktif' : '✗ Nonaktif' ?>
              </td>
              <td style="text-align: center;">
                <div style="display: inline-flex; gap: 4px;">
                  <button type="button" class="btn-admin btn-admin-outline btn-admin-xs" onclick='editUser(<?= json_encode($u) ?>)'>
                    Edit
                  </button>
                  <?php if ($u['id'] != session()->get('user_id')): ?>
                    <form action="<?= site_url('admin/users/delete/' . $u['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete('Hapus akun pengguna ini?');">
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

<!-- Modal Add / Edit User -->
<div class="admin-modal-backdrop" id="modal_user">
  <div class="admin-modal">
    <div class="admin-modal-header">
      <div class="admin-modal-title" id="modal_user_title">Tambah Pengguna Baru</div>
      <button class="admin-modal-close" onclick="closeModal('modal_user')">&times;</button>
    </div>
    <form action="<?= site_url('admin/users/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="user_form_id">

      <div class="admin-modal-body">
        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nama Lengkap <span style="color:#ef4444;">*</span></label>
          <input type="text" name="name" id="user_form_name" class="filter-input" style="width: 100%;" placeholder="Contoh: Budi Santoso" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
          <div>
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Username <span style="color:#ef4444;">*</span></label>
            <input type="text" name="username" id="user_form_username" class="filter-input" style="width: 100%;" placeholder="budi" required>
          </div>
          <div>
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Nomor HP / WA:</label>
            <input type="text" name="phone" id="user_form_phone" class="filter-input" style="width: 100%;" placeholder="08xxxxxxxxxx">
          </div>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Alamat Email <span style="color:#ef4444;">*</span></label>
          <input type="email" name="email" id="user_form_email" class="filter-input" style="width: 100%;" placeholder="email@polmankab.go.id" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
          <div>
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Peran (Role) <span style="color:#ef4444;">*</span></label>
            <select name="role" id="user_form_role" class="filter-input" style="width: 100%;" required>
              <option value="admin">Admin</option>
              <option value="operator">Operator Helpdesk</option>
              <option value="technician">Teknisi</option>
              <option value="superadmin">Superadmin</option>
            </select>
          </div>
          <div>
            <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">Status Akun:</label>
            <select name="status" id="user_form_status" class="filter-input" style="width: 100%;">
              <option value="active">Active (Aktif)</option>
              <option value="inactive">Inactive (Nonaktif)</option>
            </select>
          </div>
        </div>

        <div style="margin-bottom: 10px;">
          <label style="display:block; font-weight:600; margin-bottom:3px; font-size:11.5px;">
            Kata Sandi: <span id="pass_req" style="color:#ef4444;">*</span>
          </label>
          <input type="password" name="password" id="user_form_pass" class="filter-input" style="width: 100%;" placeholder="Minimal 6 karakter">
          <span style="font-size: 10px; color: var(--admin-text-muted);" id="pass_hint">Kosongkan jika tidak ingin mengubah kata sandi saat edit.</span>
        </div>
      </div>

      <div class="admin-modal-footer">
        <button type="button" class="btn-admin btn-admin-outline" onclick="closeModal('modal_user')">Batal</button>
        <button type="submit" class="btn-admin btn-admin-primary">Simpan Akun Pengguna</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddUserModal() {
  document.getElementById('modal_user_title').innerText = 'Tambah Pengguna Baru';
  document.getElementById('user_form_id').value = '';
  document.getElementById('user_form_name').value = '';
  document.getElementById('user_form_username').value = '';
  document.getElementById('user_form_phone').value = '';
  document.getElementById('user_form_email').value = '';
  document.getElementById('user_form_role').value = 'operator';
  document.getElementById('user_form_status').value = 'active';
  document.getElementById('user_form_pass').value = '';
  document.getElementById('user_form_pass').required = true;
  document.getElementById('pass_req').style.display = 'inline';
  document.getElementById('pass_hint').style.display = 'none';
  openModal('modal_user');
}

function editUser(user) {
  document.getElementById('modal_user_title').innerText = 'Edit Pengguna';
  document.getElementById('user_form_id').value = user.id;
  document.getElementById('user_form_name').value = user.name;
  document.getElementById('user_form_username').value = user.username;
  document.getElementById('user_form_phone').value = user.phone || '';
  document.getElementById('user_form_email').value = user.email;
  document.getElementById('user_form_role').value = user.role;
  document.getElementById('user_form_status').value = user.status;
  document.getElementById('user_form_pass').value = '';
  document.getElementById('user_form_pass').required = false;
  document.getElementById('pass_req').style.display = 'none';
  document.getElementById('pass_hint').style.display = 'inline';
  openModal('modal_user');
}
</script>

<?= $this->endSection() ?>
