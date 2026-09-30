<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - SILANI POLMAN</title>
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/logo-polman.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/silani-admin.css') ?>">
  <style>
    body {
      background: radial-gradient(circle at top left, #1e293b, #0f172a 80%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-card {
      background: #ffffff;
      border-radius: 12px;
      width: 100%;
      max-width: 400px;
      padding: 32px 28px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    @media (max-width: 600px) {
      body {
        padding: 16px 12px;
      }
      .login-card {
        padding: 24px 18px;
        border-radius: 10px;
      }
      .filter-input {
        font-size: 16px !important;
        min-height: 44px;
      }
      .btn-admin {
        min-height: 44px;
        font-size: 14px !important;
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div style="text-align: center; margin-bottom: 24px;">
      <img src="<?= base_url('assets/img/logo-polman.svg') ?>" alt="Logo Polman" style="width: 58px; height: 58px; margin-bottom: 8px;">
      <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.3px;">SILANI POLMAN</h2>
      <p style="font-size: 11.5px; color: #64748b; font-weight: 500;">
        Admin Panel - Diskominfo SP Kab. Polewali Mandar
      </p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert-admin danger" style="margin-bottom: 16px;">
        <span>⚠️</span>
        <div><?= session()->getFlashdata('error') ?></div>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert-admin success" style="margin-bottom: 16px;">
        <span>✓</span>
        <div><?= session()->getFlashdata('success') ?></div>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/login') ?>" method="post">
      <?= csrf_field() ?>

      <div style="margin-bottom: 14px;">
        <label style="display:block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 5px;">Username atau Email</label>
        <input type="text" name="login" value="<?= old('login') ?>" class="filter-input" style="width: 100%; padding: 9px 12px; font-size: 12.5px; border-radius: 6px;" placeholder="Masukkan username atau email" required autofocus>
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display:block; font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 5px;">Kata Sandi</label>
        <input type="password" name="password" class="filter-input" style="width: 100%; padding: 9px 12px; font-size: 12.5px; border-radius: 6px;" placeholder="Masukkan kata sandi" required>
      </div>

      <button type="submit" class="btn-admin btn-admin-primary" style="width: 100%; justify-content: center; padding: 10px; font-size: 12.5px; border-radius: 6px;">
        Masuk ke Admin Panel
      </button>
    </form>

    <div style="text-align: center; margin-top: 20px; padding-top: 14px; border-top: 1px solid #f1f5f9;">
      <a href="<?= site_url() ?>" style="font-size: 11px; color: #64748b; text-decoration: none;">← Kembali ke Portal Pengaduan Publik</a>
    </div>
  </div>

</body>
</html>
