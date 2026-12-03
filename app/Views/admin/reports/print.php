<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Rekap Aduan Internet - SILANI POLMAN</title>
  <style>
    body {
      font-family: 'Times New Roman', Times, serif;
      color: #000;
      background: #fff;
      margin: 0;
      padding: 20px 40px;
      font-size: 11pt;
    }
    .kop-surat {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      margin-bottom: 6px;
      position: relative;
    }
    .kop-logo {
      width: 75px;
      height: 75px;
    }
    .kop-text {
      text-align: center;
      line-height: 1.25;
    }
    .kop-text h2 {
      font-size: 14pt;
      font-weight: bold;
      margin: 0;
      letter-spacing: 0.5px;
    }
    .kop-text h1 {
      font-size: 16pt;
      font-weight: 800;
      margin: 2px 0;
      letter-spacing: 0.5px;
    }
    .kop-text p {
      font-size: 9pt;
      margin: 2px 0 0;
      font-family: Arial, sans-serif;
    }
    .kop-divider {
      border-top: 3px solid #000;
      border-bottom: 1px solid #000;
      height: 2px;
      margin-top: 8px;
      margin-bottom: 20px;
    }
    .report-title {
      text-align: center;
      margin-bottom: 20px;
    }
    .report-title h3 {
      font-size: 13pt;
      font-weight: bold;
      text-decoration: underline;
      margin: 0 0 4px;
      text-transform: uppercase;
    }
    .report-title p {
      font-size: 10pt;
      margin: 0;
    }
    table.data-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 25px;
      font-size: 9.5pt;
    }
    table.data-table th, table.data-table td {
      border: 1px solid #000;
      padding: 5px 6px;
      vertical-align: top;
    }
    table.data-table th {
      background-color: #f2f2f2;
      font-weight: bold;
      text-align: center;
    }
    .signature-section {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
      page-break-inside: avoid;
    }
    .sig-box {
      width: 250px;
      text-align: center;
      font-size: 10.5pt;
    }
    @media print {
      body {
        padding: 0;
      }
      .no-print {
        display: none !important;
      }
    }
  </style>
</head>
<body>

  <!-- Print Button for preview -->
  <div class="no-print" style="margin-bottom: 20px; padding: 10px; background: #e0f2fe; border: 1px solid #7dd3fc; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
    <span style="font-family: Arial, sans-serif; font-size: 12px; font-weight: 600; color: #0369a1;">
      Dokumen Siap Dicetak / Disimpan sebagai PDF.
    </span>
    <button onclick="window.print()" style="background: #2563eb; color: #fff; border: none; padding: 8px 18px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 13px;">
      🖨️ Cetak Dokumen Ini
    </button>
  </div>

  <!-- Kop Surat Resmi -->
  <div class="kop-surat">
    <img src="<?= base_url('assets/img/logo-polman.svg') ?>" alt="Logo Polman" class="kop-logo">
    <div class="kop-text">
      <h2>PEMERINTAH KABUPATEN POLEWALI MANDAR</h2>
      <h1>DINAS KOMUNIKASI, INFORMATIKA, STATISTIK DAN PERSANDIAN</h1>
      <p>Jalan Manunggal No. 11, Pekkabata, Kec. Polewali, Kabupaten Polewali Mandar, Sulawesi Barat 91311</p>
      <p>Website: diskominfo.polmankab.go.id | Email: diskominfo@polmankab.go.id | Helpdesk WA: 0812-4233-4400</p>
    </div>
  </div>
  <div class="kop-divider"></div>

  <!-- Report Title -->
  <div class="report-title">
    <h3>LAPORAN REKAPITULASI PENANGANAN GANGGUAN INTERNET & JARINGAN OPD</h3>
    <p>Periode: <?= date('d F Y', strtotime($startDate)) ?> s/d <?= date('d F Y', strtotime($endDate)) ?><?= !empty($providerFilter) ? ' | ISP: ' . esc($providerFilter) : '' ?></p>
    <?php if ($selectedOpd): ?>
      <p style="font-weight: bold;">OPD: <?= esc($selectedOpd['name']) ?></p>
    <?php endif; ?>
  </div>

  <!-- Data Table -->
  <table class="data-table">
    <thead>
      <tr>
        <th style="width: 25px;">No</th>
        <th style="width: 110px;">Nomor Tiket</th>
        <th style="width: 75px;">Tanggal</th>
        <th>Instansi OPD & Lokasi</th>
        <th>Pelapor</th>
        <th>Kendala Jaringan</th>
        <th>Teknisi Bertugas</th>
        <th>Tindakan Penanganan</th>
        <th style="width: 65px;">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($complaints)): ?>
        <?php foreach ($complaints as $idx => $c): ?>
          <tr>
            <td style="text-align: center;"><?= $idx + 1 ?></td>
            <td style="font-weight: bold;"><?= esc($c['ticket_number']) ?></td>
            <td style="text-align: center;"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
            <td>
              <strong><?= esc($c['opd_name']) ?></strong><br>
              <span style="font-size: 8.5pt; color: #444;">Ruang: <?= esc($c['location']) ?></span>
              <?php if (!empty($c['internet_type'])): ?>
                <br>
                <?php
                  $prov = trim($c['internet_provider'] ?? '');
                  $ispLabel = $prov ? "{$prov} - {$c['internet_type']}" : $c['internet_type'];
                  $idLabel = !empty($c['internet_sid']) ? 'SID: ' . $c['internet_sid'] : 'No: ' . ($c['nomor_internet'] ?: '-');
                  $color = $c['internet_type'] === 'WMS' ? '#1e40af' : ($c['internet_type'] === 'HSI' ? '#065f46' : '#6d28d9');
                ?>
                <span style="font-size: 8pt; font-weight: bold; color: <?= $color ?>;">
                  [<?= esc($ispLabel) ?>] <?= esc($idLabel) ?>
                </span>
              <?php endif; ?>
            </td>
            <td>
              <?= esc($c['reporter_name']) ?><br>
              <span style="font-size: 8.5pt; color: #444;"><?= esc($c['reporter_phone']) ?></span>
            </td>
            <td><?= esc($c['category_name']) ?></td>
            <td><?= esc($c['technician_name'] ?: '-') ?></td>
            <td style="font-size: 8.5pt;">
              <?= !empty($c['action_taken']) ? esc($c['action_taken']) : (!empty($c['admin_notes']) ? esc($c['admin_notes']) : '-') ?>
            </td>
            <td style="text-align: center; font-weight: bold;">
              <?= esc($c['status']) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="9" style="text-align: center; padding: 20px;">Tidak ada catatan penanganan aduan pada periode ini.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Summary Recap Box -->
  <div style="font-size: 10pt; margin-bottom: 25px;">
    <strong>Ringkasan Rekapitulasi:</strong><br>
    - Total Aduan: <?= count($complaints) ?> laporan<br>
    - Selesai Ditangani: <?= count(array_filter($complaints, fn($item) => $item['status'] === 'SELESAI')) ?> laporan<br>
    - Dalam Penanganan: <?= count(array_filter($complaints, fn($item) => in_array($item['status'], ['BARU', 'DIVERIFIKASI', 'DITUGASKAN', 'DIPROSES', 'MENUNGGU']))) ?> laporan<br>
  </div>

  <!-- Signatures -->
  <div class="signature-section">
    <div class="sig-box">
      <p style="margin-bottom: 60px;">
        Koordinator Helpdesk Jaringan,<br>
        Diskominfo SP Kab. Polewali Mandar
      </p>
      <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">
        AHMAD FAUZI, S.Kom
      </p>
      <p style="margin: 0; font-size: 9pt;">NIP. 19880512 201101 1 004</p>
    </div>

    <div class="sig-box">
      <p style="margin-bottom: 2px;">
        Polewali, <?= date('d F Y') ?>
      </p>
      <p style="margin-bottom: 60px;">
        Mengetahui,<br>
        Kepala Bidang Layanan Komunikasi & TIK
      </p>
      <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">
        Ir. H. MUHAMMAD ILHAM, M.Si
      </p>
      <p style="margin: 0; font-size: 9pt;">NIP. 19750914 200212 1 003</p>
    </div>
  </div>

</body>
</html>
