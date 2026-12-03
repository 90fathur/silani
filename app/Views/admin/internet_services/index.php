<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="admin-page-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
  <div>
    <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0 0 6px 0; display: flex; align-items: center; gap: 10px;">
      <span style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background: #e0f2fe; color: #0284c7; border-radius: 10px;">
        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
      </span>
      Data Jaringan Internet Instansi
    </h1>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
      Database Layanan Internet Multi-ISP (Telkom WMS/HSI &amp; ISP Baru) untuk pencocokan gangguan teknisi di Pemkab Polewali Mandar.
    </p>
  </div>
  <div style="display: flex; gap: 10px;">
    <button type="button" onclick="openAddModal()" style="display: inline-flex; align-items: center; gap: 8px; background: #2563eb; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; font-size: 0.88rem; cursor: pointer; box-shadow: 0 2px 6px rgba(37,99,235,0.25); transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
      <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
      Tambah Titik Layanan
    </button>
  </div>
</div>

<!-- Flash Notifications -->
<?php if (session()->getFlashdata('success')): ?>
  <div style="background: #f0fdf4; border-left: 4px solid #10b981; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 8px;">
    <span>✓</span> <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-weight: 600; font-size: 0.9rem;">
    ⚠ <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<!-- Stats Overview Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
  <!-- Total -->
  <div style="background: #fff; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px;">
    <div style="width: 48px; height: 48px; border-radius: 12px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #334155;">
      🏢
    </div>
    <div>
      <span style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Titik Layanan</span>
      <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a;"><?= $stats['total_all'] ?> <span style="font-size: 0.85rem; font-weight: 500; color: #94a3b8;">Titik</span></div>
    </div>
  </div>

  <!-- WMS Card -->
  <a href="<?= base_url('admin/internet-services?tab=wms') ?>" style="text-decoration: none; background: <?= $currentTab === 'wms' ? '#eff6ff' : '#fff' ?>; padding: 18px 20px; border-radius: 12px; border: 2px solid <?= $currentTab === 'wms' ? '#3b82f6' : '#e2e8f0' ?>; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px; transition: transform 0.15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
    <div style="width: 48px; height: 48px; border-radius: 12px; background: #dbeafe; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #2563eb;">
      📶
    </div>
    <div>
      <span style="font-size: 0.8rem; font-weight: 700; color: #2563eb; text-transform: uppercase;">WMS (Wifi Station)</span>
      <div style="font-size: 1.5rem; font-weight: 800; color: #1e3a8a;"><?= $stats['total_wms'] ?> <span style="font-size: 0.85rem; font-weight: 500; color: #3b82f6;">Titik</span></div>
    </div>
  </a>

  <!-- HSI Card -->
  <a href="<?= base_url('admin/internet-services?tab=hsi') ?>" style="text-decoration: none; background: <?= $currentTab === 'hsi' ? '#f0fdf4' : '#fff' ?>; padding: 18px 20px; border-radius: 12px; border: 2px solid <?= $currentTab === 'hsi' ? '#10b981' : '#e2e8f0' ?>; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px; transition: transform 0.15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
    <div style="width: 48px; height: 48px; border-radius: 12px; background: #dcfce7; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #16a34a;">
      🌐
    </div>
    <div>
      <span style="font-size: 0.8rem; font-weight: 700; color: #16a34a; text-transform: uppercase;">HSI (IndiHome 2P)</span>
      <div style="font-size: 1.5rem; font-weight: 800; color: #064e3b;"><?= $stats['total_hsi'] ?> <span style="font-size: 0.85rem; font-weight: 500; color: #10b981;">Titik</span></div>
    </div>
  </a>
</div>

<!-- Main Table Container -->
<div style="background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">

  <!-- Tab Navigation & Filters Toolbar -->
  <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; background: #fafafa;">
    
    <!-- Tab Pills -->
    <div style="display: flex; gap: 6px; background: #f1f5f9; padding: 4px; border-radius: 10px; flex-wrap: wrap;">
      <?php $filterQuery = ($keyword ? '&q=' . urlencode($keyword) : '') . ($selectedOpd ? '&opd_id=' . $selectedOpd : '') . (!empty($selectedProvider) ? '&provider=' . urlencode($selectedProvider) : ''); ?>
      <a href="<?= base_url('admin/internet-services?tab=wms' . $filterQuery) ?>" 
         style="text-decoration: none; padding: 8px 18px; border-radius: 8px; font-size: 0.88rem; font-weight: 700; display: flex; align-items: center; gap: 8px; transition: all 0.2s; <?= $currentTab === 'wms' ? 'background: #2563eb; color: #fff; box-shadow: 0 2px 4px rgba(37,99,235,0.25);' : 'color: #64748b;' ?>">
        📶 WMS (Sheet 2)
        <span style="font-size: 11px; padding: 1px 7px; border-radius: 99px; <?= $currentTab === 'wms' ? 'background: rgba(255,255,255,0.25); color: #fff;' : 'background: #e2e8f0; color: #475569;' ?>">
          <?= $stats['total_wms'] ?>
        </span>
      </a>

      <a href="<?= base_url('admin/internet-services?tab=hsi' . $filterQuery) ?>" 
         style="text-decoration: none; padding: 8px 18px; border-radius: 8px; font-size: 0.88rem; font-weight: 700; display: flex; align-items: center; gap: 8px; transition: all 0.2s; <?= $currentTab === 'hsi' ? 'background: #10b981; color: #fff; box-shadow: 0 2px 4px rgba(16,185,129,0.25);' : 'color: #64748b;' ?>">
        🌐 HSI / IndiHome (Sheet 1)
        <span style="font-size: 11px; padding: 1px 7px; border-radius: 99px; <?= $currentTab === 'hsi' ? 'background: rgba(255,255,255,0.25); color: #fff;' : 'background: #e2e8f0; color: #475569;' ?>">
          <?= $stats['total_hsi'] ?>
        </span>
      </a>

      <a href="<?= base_url('admin/internet-services?tab=other' . $filterQuery) ?>" 
         style="text-decoration: none; padding: 8px 18px; border-radius: 8px; font-size: 0.88rem; font-weight: 700; display: flex; align-items: center; gap: 8px; transition: all 0.2s; <?= $currentTab === 'other' ? 'background: #7c3aed; color: #fff; box-shadow: 0 2px 4px rgba(124,58,237,0.25);' : 'color: #64748b;' ?>">
        🛰️ ISP / Layanan Lain
        <span style="font-size: 11px; padding: 1px 7px; border-radius: 99px; <?= $currentTab === 'other' ? 'background: rgba(255,255,255,0.25); color: #fff;' : 'background: #e2e8f0; color: #475569;' ?>">
          <?= $stats['total_other'] ?? 0 ?>
        </span>
      </a>

      <a href="<?= base_url('admin/internet-services?tab=all' . $filterQuery) ?>" 
         style="text-decoration: none; padding: 8px 18px; border-radius: 8px; font-size: 0.88rem; font-weight: 700; display: flex; align-items: center; gap: 8px; transition: all 0.2s; <?= $currentTab === 'all' ? 'background: #0f172a; color: #fff; box-shadow: 0 2px 4px rgba(15,23,42,0.25);' : 'color: #64748b;' ?>">
        Semua Data
        <span style="font-size: 11px; padding: 1px 7px; border-radius: 99px; <?= $currentTab === 'all' ? 'background: rgba(255,255,255,0.25); color: #fff;' : 'background: #e2e8f0; color: #475569;' ?>">
          <?= $stats['total_all'] ?>
        </span>
      </a>
    </div>

    <!-- Filter & Search Form -->
    <form method="get" action="<?= base_url('admin/internet-services') ?>" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
      <input type="hidden" name="tab" value="<?= esc($currentTab) ?>">

      <!-- Filter ISP / Provider -->
      <select name="provider" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; background: #fff; color: #334155; min-width: 140px;">
        <option value="">-- Semua ISP --</option>
        <?php foreach ($providers ?? [] as $prov): ?>
          <option value="<?= esc($prov) ?>" <?= ($selectedProvider ?? '') === $prov ? 'selected' : '' ?>>
            <?= esc($prov) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- Filter OPD -->
      <select name="opd_id" onchange="this.form.submit()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; background: #fff; color: #334155; min-width: 180px; max-width: 240px;">
        <option value="">-- Semua OPD Pemkab --</option>
        <?php foreach ($opds as $opd): ?>
          <option value="<?= $opd['id'] ?>" <?= $selectedOpd == $opd['id'] ? 'selected' : '' ?>>
            <?= esc($opd['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- Search Input -->
      <div style="position: relative;">
        <input type="text" name="q" value="<?= esc($keyword) ?>" placeholder="Cari SID / No. Internet / Nama..." 
               style="padding: 8px 12px 8px 34px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; width: 220px; background: #fff;">
        <svg width="16" height="16" fill="none" stroke="#94a3b8" viewBox="0 0 24 24" style="position: absolute; left: 10px; top: 10px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </div>

      <button type="submit" style="background: #0f172a; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
        Cari
      </button>

      <?php if ($keyword || $selectedOpd || !empty($selectedProvider)): ?>
        <a href="<?= base_url('admin/internet-services?tab=' . $currentTab) ?>" style="font-size: 0.85rem; color: #ef4444; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
          ✕ Reset
        </a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Table Body -->
  <div style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.88rem; text-align: left;">
      <thead>
        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em;">
          <th style="padding: 12px 16px; width: 50px;">No</th>
          <?php if ($currentTab === 'all' || $currentTab === 'other'): ?>
            <th style="padding: 12px 16px; width: 110px;">ISP &amp; Tipe</th>
          <?php endif; ?>
          <th style="padding: 12px 16px;">Instansi / Lokasi Instalasi</th>
          <th style="padding: 12px 16px;">OPD Pemkab Terpetakan</th>
          <?php if ($currentTab === 'wms' || $currentTab === 'other' || $currentTab === 'all'): ?>
            <th style="padding: 12px 16px;">SID & Sales Order</th>
          <?php endif; ?>
          <?php if ($currentTab === 'hsi' || $currentTab === 'other' || $currentTab === 'all'): ?>
            <th style="padding: 12px 16px;">Nomor Internet & Telpon</th>
            <th style="padding: 12px 16px;">SC (Service Code)</th>
          <?php endif; ?>
          <th style="padding: 12px 16px; width: 100px;">Bandwidth</th>
          <th style="padding: 12px 16px; width: 100px;">Status</th>
          <?php if ($currentTab === 'hsi' || $currentTab === 'other' || $currentTab === 'all'): ?>
            <th style="padding: 12px 16px;">Keterangan / ODP</th>
          <?php endif; ?>
          <th style="padding: 12px 16px; width: 90px; text-align: center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($services)): ?>
          <tr>
            <td colspan="10" style="padding: 40px; text-align: center; color: #94a3b8;">
              <div style="font-size: 32px; margin-bottom: 8px;">🔍</div>
              <p style="font-weight: 600; color: #64748b; margin: 0;">Tidak ada data layanan internet yang cocok dengan filter pencarian.</p>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($services as $idx => $s): ?>
            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.1s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
              <td style="padding: 12px 16px; color: #94a3b8; font-weight: 600;"><?= $idx + 1 ?></td>

              <?php if ($currentTab === 'all' || $currentTab === 'other'): ?>
                <td style="padding: 12px 16px;">
                  <?php
                    $provName = $s['provider'] ?? 'Telkom';
                    $typeBadgeBg = $s['type'] === 'WMS' ? '#dbeafe; color: #1e40af;' : ($s['type'] === 'HSI' ? '#dcfce7; color: #15803d;' : '#ede9fe; color: #6d28d9;');
                  ?>
                  <div style="font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 3px;"><?= esc($provName) ?></div>
                  <span style="background: <?= $typeBadgeBg ?> font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 6px;"><?= esc($s['type']) ?></span>
                </td>
              <?php endif; ?>

              <!-- Instansi / Lokasi -->
              <td style="padding: 12px 16px;">
                <div style="font-weight: 700; color: #0f172a; margin-bottom: 2px;">
                  <?= esc($s['instansi_lokasi']) ?>
                </div>
                <div style="font-size: 0.78rem; color: #64748b;">
                  <?= esc($s['provider'] ?? 'Telkom') ?> • <?= esc($s['service_type']) ?>
                </div>
              </td>

              <!-- OPD Pemkab -->
              <td style="padding: 12px 16px;">
                <?php if (!empty($s['opd_name'])): ?>
                  <span style="color: #334155; font-weight: 600; font-size: 0.84rem; display: block;">
                    <?= esc($s['opd_name']) ?>
                  </span>
                  <?php if (!empty($s['opd_code'])): ?>
                    <span style="font-size: 11px; color: #64748b; background: #f1f5f9; padding: 1px 6px; border-radius: 4px;">
                      <?= esc($s['opd_code']) ?>
                    </span>
                  <?php endif; ?>
                <?php else: ?>
                  <span style="color: #94a3b8; font-style: italic;">Umum / Belum terhubung</span>
                <?php endif; ?>
              </td>

              <!-- WMS SID & Sales Order -->
              <?php if ($currentTab === 'wms' || $currentTab === 'other' || $currentTab === 'all'): ?>
                <td style="padding: 12px 16px;">
                  <?php if (!empty($s['sid'])): ?>
                    <div style="display: flex; align-items: center; gap: 6px; font-family: monospace; font-weight: 700; color: #1e40af;">
                      <span><?= esc($s['sid']) ?></span>
                      <button type="button" onclick="copyText('<?= esc($s['sid']) ?>')" style="background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 12px;" title="Salin SID">📋</button>
                    </div>
                  <?php else: ?>
                    <span style="color: #cbd5e1;">-</span>
                  <?php endif; ?>

                  <?php if (!empty($s['sales_order'])): ?>
                    <div style="font-size: 0.76rem; color: #64748b; font-family: monospace;">
                      SO: <?= esc($s['sales_order']) ?>
                    </div>
                  <?php endif; ?>
                </td>
              <?php endif; ?>

              <!-- HSI Internet & Phone -->
              <?php if ($currentTab === 'hsi' || $currentTab === 'other' || $currentTab === 'all'): ?>
                <td style="padding: 12px 16px;">
                  <?php if (!empty($s['nomor_internet'])): ?>
                    <div style="display: flex; align-items: center; gap: 6px; font-family: monospace; font-weight: 700; color: #0f172a;">
                      <span><?= esc($s['nomor_internet']) ?></span>
                      <button type="button" onclick="copyText('<?= esc($s['nomor_internet']) ?>')" style="background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 12px;" title="Salin No. Internet">📋</button>
                    </div>
                  <?php else: ?>
                    <span style="color: #cbd5e1;">-</span>
                  <?php endif; ?>

                  <?php if (!empty($s['nomor_telpon'])): ?>
                    <div style="font-size: 0.78rem; color: #64748b; font-family: monospace;">
                      Telp: <?= esc($s['nomor_telpon']) ?>
                    </div>
                  <?php endif; ?>
                </td>

                <!-- SC -->
                <td style="padding: 12px 16px;">
                  <?php if (!empty($s['sc_number'])): ?>
                    <span style="font-family: monospace; font-size: 0.84rem; background: #f8fafc; border: 1px solid #e2e8f0; padding: 2px 6px; border-radius: 4px; color: #334155;">
                      <?= esc($s['sc_number']) ?>
                    </span>
                  <?php else: ?>
                    <span style="color: #cbd5e1;">-</span>
                  <?php endif; ?>
                </td>
              <?php endif; ?>

              <!-- Bandwidth -->
              <td style="padding: 12px 16px;">
                <span style="display: inline-block; background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 0.82rem; padding: 2px 8px; border-radius: 6px;">
                  ⚡ <?= esc($s['bandwidth'] ?? '20 Mbps') ?>
                </span>
              </td>

              <!-- Status -->
              <td style="padding: 12px 16px;">
                <?php 
                  $st = strtoupper($s['status'] ?? 'ACTIVE');
                  $isSuccess = in_array($st, ['COMPLETED', 'BILL COMP', 'ACTIVE']);
                ?>
                <span style="display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 99px; <?= $isSuccess ? 'background: #dcfce7; color: #15803d;' : 'background: #fef3c7; color: #92400e;' ?>">
                  <?= esc($st) ?>
                </span>
              </td>

              <!-- Notes / ODP -->
              <?php if ($currentTab === 'hsi' || $currentTab === 'other' || $currentTab === 'all'): ?>
                <td style="padding: 12px 16px; font-size: 0.8rem; color: #475569; max-width: 200px;">
                  <?php if (!empty($s['notes'])): ?>
                    <span style="background: #fffbeb; border: 1px solid #fef3c7; padding: 2px 6px; border-radius: 4px; display: inline-block;">
                      📌 <?= esc($s['notes']) ?>
                    </span>
                  <?php else: ?>
                    <span style="color: #cbd5e1;">-</span>
                  <?php endif; ?>
                </td>
              <?php endif; ?>

              <!-- Aksi -->
              <td style="padding: 12px 16px; text-align: center;">
                <div style="display: flex; justify-content: center; gap: 6px;">
                  <button type="button" onclick='openEditModal(<?= json_encode($s) ?>)' 
                          style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; cursor: pointer; color: #334155; font-size: 12px;" title="Ubah Data">
                    ✏️
                  </button>
                  <a href="<?= base_url('admin/internet-services/delete/' . $s['id']) ?>" 
                     onclick="return confirm('Apakah Anda yakin ingin menghapus data titik layanan ini?')" 
                     style="background: #fee2e2; border: 1px solid #fca5a5; border-radius: 6px; padding: 4px 8px; color: #dc2626; font-size: 12px; text-decoration: none;" title="Hapus Data">
                    🗑️
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Table Footer -->
  <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 0.85rem; color: #64748b; display: flex; justify-content: space-between; align-items: center;">
    <div>Menampilkan <?= count($services) ?> data titik layanan</div>
    <div style="font-size: 0.8rem; color: #94a3b8;">Data bersumber dari file <code>datainternet.xlsx</code> (Telkom Polewali Mandar)</div>
  </div>
</div>

<!-- Modal Tambah / Edit Titik Layanan -->
<div id="serviceModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
  <div style="background: #fff; width: 100%; max-width: 600px; border-radius: 14px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden; max-height: 90vh; display: flex; flex-direction: column;">
    
    <!-- Modal Header -->
    <div style="padding: 18px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
      <h3 id="modalTitle" style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;">
        Tambah Titik Layanan Internet
      </h3>
      <button type="button" onclick="closeServiceModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer; line-height: 1;">✕</button>
    </div>

    <!-- Modal Form -->
    <form action="<?= base_url('admin/internet-services/save') ?>" method="post" style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 14px;">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="form_id">

      <!-- Provider / ISP & Tipe Layanan -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Provider / ISP *</label>
          <input type="text" name="provider" id="form_provider" list="provider_list" required placeholder="Contoh: Telkom, Iconnet, Biznet, Starlink" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
          <datalist id="provider_list">
            <?php
              $defaultProviders = ['Telkom', 'Iconnet', 'Biznet', 'MyRepublic', 'Starlink', 'Lintasarta', 'Indosat', 'XL'];
              $allProviderOptions = array_unique(array_merge($defaultProviders, $providers ?? []));
              foreach ($allProviderOptions as $pOpt):
            ?>
              <option value="<?= esc($pOpt) ?>">
            <?php endforeach; ?>
          </datalist>
        </div>
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Tipe Layanan *</label>
          <select name="type" id="form_type" onchange="toggleFormFields(this.value)" required style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; background: #fff;">
            <option value="WMS">WMS (Wifi Managed Service)</option>
            <option value="HSI">HSI (IndiHome 2P / Internet Kabel)</option>
            <option value="FIBER">FIBER (Fiber Optik ISP Baru)</option>
            <option value="DEDICATED">DEDICATED (Dedicated / Corporate)</option>
            <option value="BROADBAND">BROADBAND (Broadband / Bisnis)</option>
            <option value="WIRELESS">WIRELESS (Wireless / Satelit)</option>
            <option value="LAINNYA">LAINNYA</option>
          </select>
        </div>
      </div>

      <!-- OPD Pemkab Terkait -->
      <div>
        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">OPD Pemkab Terkait</label>
        <select name="opd_id" id="form_opd_id" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; background: #fff;">
          <option value="">-- Pilih OPD --</option>
          <?php foreach ($opds as $opd): ?>
            <option value="<?= $opd['id'] ?>"><?= esc($opd['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Instansi / Lokasi Instalasi -->
      <div>
        <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Instansi / Lokasi Instalasi *</label>
        <input type="text" name="instansi_lokasi" id="form_instansi_lokasi" required placeholder="Contoh: 1 SEKRETARIAT DPRD atau DINAS KOMINFO SP" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
      </div>

      <!-- Service Type & Bandwidth -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Sub Type / Paket</label>
          <input type="text" name="service_type" id="form_service_type" placeholder="Renewal Agreement / INDIHOME 2P" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Bandwidth</label>
          <input type="text" name="bandwidth" id="form_bandwidth" value="20 Mbps" placeholder="20 Mbps / 50 Mbps" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
        </div>
      </div>

      <!-- WMS Specific Fields -->
      <div id="wms_fields" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #eff6ff; padding: 12px; border-radius: 8px; border: 1px dashed #93c5fd;">
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #1e40af; margin-bottom: 4px;">SID (Service ID) *</label>
          <input type="text" name="sid" id="form_sid" placeholder="Contoh: WI32039452 / 1206212523" style="width: 100%; padding: 8px 12px; border: 1px solid #93c5fd; border-radius: 8px; font-size: 0.88rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #1e40af; margin-bottom: 4px;">Sales Order</label>
          <input type="text" name="sales_order" id="form_sales_order" placeholder="Contoh: 1-40456504510" style="width: 100%; padding: 8px 12px; border: 1px solid #93c5fd; border-radius: 8px; font-size: 0.88rem;">
        </div>
      </div>

      <!-- HSI Specific Fields -->
      <div id="hsi_fields" style="display: none; grid-template-columns: 1fr 1fr 1fr; gap: 12px; background: #f0fdf4; padding: 12px; border-radius: 8px; border: 1px dashed #86efac;">
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #166534; margin-bottom: 4px;">Nomor Internet *</label>
          <input type="text" name="nomor_internet" id="form_nomor_internet" placeholder="172812805461" style="width: 100%; padding: 8px 12px; border: 1px solid #86efac; border-radius: 8px; font-size: 0.88rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #166534; margin-bottom: 4px;">Nomor Telpon</label>
          <input type="text" name="nomor_telpon" id="form_nomor_telpon" placeholder="4282421100" style="width: 100%; padding: 8px 12px; border: 1px solid #86efac; border-radius: 8px; font-size: 0.88rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #166534; margin-bottom: 4px;">SC (Service Code)</label>
          <input type="text" name="sc_number" id="form_sc_number" placeholder="1000863905" style="width: 100%; padding: 8px 12px; border: 1px solid #86efac; border-radius: 8px; font-size: 0.88rem;">
        </div>
      </div>

      <!-- Status & Notes -->
      <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px;">
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Status Layanan</label>
          <input type="text" name="status" id="form_status" value="COMPLETED" placeholder="BILL COMP / COMPLETED" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
        </div>
        <div>
          <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 4px;">Catatan / ODP Telkom</label>
          <input type="text" name="notes" id="form_notes" placeholder="Titik ODP, jarak, atau catatan khusus" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
        </div>
      </div>

      <!-- Actions -->
      <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px; padding-top: 14px; border-top: 1px solid #e2e8f0;">
        <button type="button" onclick="closeServiceModal()" style="background: #f1f5f9; color: #475569; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 600; cursor: pointer;">
          Batal
        </button>
        <button type="submit" style="background: #2563eb; color: #fff; border: none; padding: 10px 22px; border-radius: 8px; font-weight: 700; cursor: pointer;">
          Simpan Data
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleFormFields(type) {
  const wmsFields = document.getElementById('wms_fields');
  const hsiFields = document.getElementById('hsi_fields');
  if (type === 'HSI') {
    wmsFields.style.display = 'none';
    hsiFields.style.display = 'grid';
  } else if (type === 'WMS') {
    wmsFields.style.display = 'grid';
    hsiFields.style.display = 'none';
  } else {
    // ISP baru / tipe lain: tampilkan keduanya agar fleksibel (SID maupun ID Pelanggan)
    wmsFields.style.display = 'grid';
    hsiFields.style.display = 'grid';
  }
}

function openAddModal() {
  document.getElementById('modalTitle').innerText = 'Tambah Titik Layanan Internet';
  document.getElementById('form_id').value = '';
  document.getElementById('form_provider').value = '<?= $currentTab === "other" ? ($selectedProvider ?: "") : "Telkom" ?>';
  document.getElementById('form_type').value = '<?= $currentTab === "hsi" ? "HSI" : ($currentTab === "other" ? "FIBER" : "WMS") ?>';
  document.getElementById('form_instansi_lokasi').value = '';
  document.getElementById('form_opd_id').value = '<?= $selectedOpd ?: "" ?>';
  document.getElementById('form_service_type').value = '<?= $currentTab === "hsi" ? "INDIHOME 2P" : ($currentTab === "other" ? "" : "Renewal Agreement") ?>';
  document.getElementById('form_bandwidth').value = '20 Mbps';
  document.getElementById('form_sid').value = '';
  document.getElementById('form_sales_order').value = '';
  document.getElementById('form_nomor_internet').value = '';
  document.getElementById('form_nomor_telpon').value = '';
  document.getElementById('form_sc_number').value = '';
  document.getElementById('form_status').value = '<?= $currentTab === "hsi" ? "COMPLETED" : ($currentTab === "other" ? "ACTIVE" : "BILL COMP") ?>';
  document.getElementById('form_notes').value = '';
  
  toggleFormFields(document.getElementById('form_type').value);
  document.getElementById('serviceModal').style.display = 'flex';
}

function openEditModal(data) {
  document.getElementById('modalTitle').innerText = 'Ubah Titik Layanan: ' + data.instansi_lokasi;
  document.getElementById('form_id').value = data.id;
  document.getElementById('form_provider').value = data.provider || 'Telkom';
  const typeSelect = document.getElementById('form_type');
  if (data.type && !Array.from(typeSelect.options).some(o => o.value === data.type)) {
    const opt = new Option(data.type, data.type);
    typeSelect.add(opt);
  }
  typeSelect.value = data.type || 'FIBER';
  document.getElementById('form_instansi_lokasi').value = data.instansi_lokasi || '';
  document.getElementById('form_opd_id').value = data.opd_id || '';
  document.getElementById('form_service_type').value = data.service_type || '';
  document.getElementById('form_bandwidth').value = data.bandwidth || '20 Mbps';
  document.getElementById('form_sid').value = data.sid || '';
  document.getElementById('form_sales_order').value = data.sales_order || '';
  document.getElementById('form_nomor_internet').value = data.nomor_internet || '';
  document.getElementById('form_nomor_telpon').value = data.nomor_telpon || '';
  document.getElementById('form_sc_number').value = data.sc_number || '';
  document.getElementById('form_status').value = data.status || '';
  document.getElementById('form_notes').value = data.notes || '';

  toggleFormFields(data.type);
  document.getElementById('serviceModal').style.display = 'flex';
}

function closeServiceModal() {
  document.getElementById('serviceModal').style.display = 'none';
}

function copyText(txt) {
  navigator.clipboard.writeText(txt).then(() => {
    alert('Tersalin ke clipboard: ' + txt);
  });
}
</script>

<?= $this->endSection() ?>
