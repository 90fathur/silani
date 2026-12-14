<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<div style="max-width: 560px; margin: 24px auto 60px; padding: 0 14px;">
  <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 28px 22px; text-align: center; box-shadow: 0 12px 30px rgba(15,23,42,0.06);">
    <div style="width: 68px; height: 68px; border-radius: 99px; background: #dcfce7; color: #16a34a; display: inline-flex; align-items: center; justify-content: center; font-size: 34px; margin-bottom: 14px;">
      ✓
    </div>
    <h1 style="font-size: 1.35rem; font-weight: 800; color: #0f172a; margin: 0 0 8px;">
      Terima Kasih! Survei Berhasil Dikirim
    </h1>
    <p style="font-size: 0.9rem; color: #475569; margin: 0 0 20px; line-height: 1.5;">
      Penilaian Anda sangat membantu Diskominfo SP Kab. Polewali Mandar dalam evaluasi penyedia layanan internet Tahun Anggaran 2027.
    </p>

    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; text-align: left; font-size: 0.86rem; margin-bottom: 20px;">
      <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
        <span style="color: #64748b;">No. Referensi:</span>
        <strong style="color: #0f172a;">#SRV-<?= str_pad((string) ($result['id'] ?? 0), 4, '0', STR_PAD_LEFT) ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
        <span style="color: #64748b;">OPD:</span>
        <strong style="color: #0f172a; text-align: right;"><?= esc($result['opd_name'] ?? '-') ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
        <span style="color: #64748b;">ISP Diuji:</span>
        <strong style="color: #2563eb;"><?= esc($result['isp_name'] ?? '-') ?></strong>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
        <span style="color: #64748b;">Rata-rata Skor:</span>
        <strong style="color: #0f172a;"><?= esc($result['avg_score'] ?? '-') ?> / 5.0</strong>
      </div>
      <div style="display: flex; justify-content: space-between; gap: 10px;">
        <span style="color: #64748b;">Rekomendasi:</span>
        <strong style="color: #0f172a; text-align: right;"><?= esc($result['recommendation'] ?? '-') ?></strong>
      </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 10px;">
      <a href="<?= esc($result['return_url'] ?? site_url('survei')) ?>" style="display: block; padding: 12px; border-radius: 10px; background: #2563eb; color: #fff; text-decoration: none; font-weight: 700; font-size: 0.9rem;">
        Isi Survei Lagi
      </a>
      <a href="<?= site_url() ?>" style="display: block; padding: 12px; border-radius: 10px; background: #f1f5f9; color: #334155; text-decoration: none; font-weight: 700; font-size: 0.9rem;">
        Kembali ke Beranda SILANI
      </a>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
