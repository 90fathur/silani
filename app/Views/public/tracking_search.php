<?= $this->extend('public/layout') ?>

<?= $this->section('content') ?>

<main class="container-narrow" style="padding-top: 50px; padding-bottom: 80px;">
  
  <div class="silani-card" style="box-shadow: var(--shadow-lg); border-color: #cbd5e1;">
    <div class="silani-card-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #fff; padding: 22px 28px;">
      <div>
        <h2 style="font-size: 1.35rem; font-weight: 800; color: #fff; margin-bottom: 4px;">Lacak Status Tiket Aduan Internet</h2>
        <p style="font-size: 0.85rem; color: #bfdbfe;">Masukkan Nomor Tiket dan Nomor WhatsApp yang digunakan saat mengirim aduan.</p>
      </div>
    </div>

    <div class="silani-card-body" style="padding: 32px 28px;">
      <form action="<?= site_url('tracking/search') ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-group" style="margin-bottom: 20px;">
          <label class="form-label" for="ticket_number">Nomor Tiket Aduan <span class="req">*</span></label>
          <div style="position: relative;">
            <input type="text" name="ticket_number" id="ticket_number" class="form-control" placeholder="Contoh: NET-2026-000001" value="<?= old('ticket_number') ?>" required style="padding-left: 40px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; font-size: 1rem;">
            <span style="position: absolute; left: 14px; top: 12px; font-size: 16px; color: var(--muted);">🎫</span>
          </div>
          <span class="form-hint">Nomor tiket tertera pada pesan WhatsApp konfirmasi yang Anda terima.</span>
        </div>

        <div class="form-group" style="margin-bottom: 28px;">
          <label class="form-label" for="phone">Nomor WhatsApp Pelapor <span class="req">*</span></label>
          <div style="position: relative;">
            <input type="tel" name="phone" id="phone" class="form-control" placeholder="Contoh: 081234567890" value="<?= old('phone') ?>" required style="padding-left: 40px; font-size: 1rem;">
            <span style="position: absolute; left: 14px; top: 12px; font-size: 16px; color: var(--muted);">📱</span>
          </div>
          <span class="form-hint">Nomor HP/WA yang diisikan saat mengisi formulir aduan.</span>
        </div>

        <button type="submit" class="btn-primary-lg">
          <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          Lacak Perkembangan Aduan
        </button>
      </form>

      <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed var(--border); text-align: center;">
        <p style="font-size: 0.85rem; color: var(--muted); margin-bottom: 6px;">Atau cek otomatis lewat WhatsApp dengan mengirim pesan:</p>
        <code style="background: #eff6ff; color: #1d4ed8; padding: 6px 14px; border-radius: 6px; font-weight: 700; font-size: 0.9rem; border: 1px solid #bfdbfe;">STATUS &lt;NO_TIKET&gt;</code>
      </div>
    </div>
  </div>

</main>

<?= $this->endSection() ?>
