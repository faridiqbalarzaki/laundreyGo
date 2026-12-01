<?php
// Calculate method percentages and format data
$methodMap = [
    'Tunai'         => ['total' => 0, 'pct' => 0],
    'E-Wallet'      => ['total' => 0, 'pct' => 0],
    'Transfer bank' => ['total' => 0, 'pct' => 0]
];

foreach ($breakdownMetode as $bm) {
    $mName = $bm['nama_metode'];
    if (stripos($mName, 'Tunai') !== false) {
        $methodMap['Tunai']['total'] += (float)$bm['total'];
    } elseif (stripos($mName, 'Wallet') !== false || stripos($mName, 'QRIS') !== false) {
        $methodMap['E-Wallet']['total'] += (float)$bm['total'];
    } elseif (stripos($mName, 'Transfer') !== false || stripos($mName, 'BCA') !== false || stripos($mName, 'Bank') !== false) {
        $methodMap['Transfer bank']['total'] += (float)$bm['total'];
    }
}

// Compute percentages
foreach ($methodMap as $k => $v) {
    $pct = $totalOmzet > 0 ? round(($v['total'] / $totalOmzet) * 100) : 0;
    $methodMap[$k]['pct'] = $pct;
}

$isHariActive = ($period === 'hari');
$isMingguActive = ($period === 'minggu');
$isCustomActive = ($period === 'custom');
$isBulanActive = ($period === 'bulan');

$periodLabel = 'Bulan ini';
if ($isHariActive) {
    $periodLabel = 'Hari ini';
} elseif ($isMingguActive) {
    $periodLabel = '7 Hari Terakhir';
} elseif ($isCustomActive) {
    $periodLabel = date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate));
}
?>

<div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 18px; max-width: 1400px; margin: 0 auto; width: 100%;">
    
    <!-- ========================================================================
         TOOLBAR FILTER PERIODE & AKSI (FOTO 3)
         ======================================================================== -->
    <div class="laporan-toolbar-shell" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 12px 18px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; width: 100%; box-sizing: border-box; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
        
        <!-- Sisi Kiri: Segmented Pill Container (Hari ini, Minggu ini, Bulan ini, Filter Tanggal) -->
        <div style="display: inline-flex; flex-wrap: wrap; align-items: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 9999px; padding: 3px 4px; gap: 2px; max-width: 100%;">
            <!-- Pil Hari ini -->
            <a href="<?= \App\Core\Helper::url('laporan', ['period' => 'hari']) ?>"
               style="text-decoration: none; padding: 5px 14px; border-radius: 9999px; font-size: 0.78rem; font-weight: <?= $isHariActive ? '700' : '500' ?>; color: <?= $isHariActive ? '#ffffff' : '#475569' ?>; background: <?= $isHariActive ? '#0ea5e9' : 'transparent' ?>; transition: all 0.15s ease;">
                Hari ini
            </a>

            <!-- Pil Minggu ini -->
            <a href="<?= \App\Core\Helper::url('laporan', ['period' => 'minggu']) ?>"
               style="text-decoration: none; padding: 5px 14px; border-radius: 9999px; font-size: 0.78rem; font-weight: <?= $isMingguActive ? '700' : '500' ?>; color: <?= $isMingguActive ? '#ffffff' : '#475569' ?>; background: <?= $isMingguActive ? '#0ea5e9' : 'transparent' ?>; transition: all 0.15s ease;">
                Minggu ini
            </a>

            <!-- Pil Bulan ini (Default Aktif Foto 3) -->
            <a href="<?= \App\Core\Helper::url('laporan', ['period' => 'bulan']) ?>"
               style="text-decoration: none; padding: 5px 16px; border-radius: 9999px; font-size: 0.78rem; font-weight: <?= $isBulanActive ? '700' : '500' ?>; color: <?= $isBulanActive ? '#ffffff' : '#475569' ?>; background: <?= $isBulanActive ? '#0ea5e9' : 'transparent' ?>; transition: all 0.15s ease;">
                Bulan ini
            </a>

            <!-- Tombol Filter Tanggal (Pengganti Custom Filter Sesuai Request Pengguna) -->
            <div style="position: relative; display: inline-flex;">
                <button type="button" onclick="toggleDateFilterPopover()"
                    style="display: inline-flex; align-items: center; gap: 5px; padding: 5px 14px; border-radius: 9999px; font-size: 0.78rem; font-weight: <?= $isCustomActive ? '700' : '500' ?>; color: <?= $isCustomActive ? '#ffffff' : '#475569' ?>; background: <?= $isCustomActive ? '#0ea5e9' : 'transparent' ?>; border: none; cursor: pointer; transition: all 0.15s ease;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span><?= $isCustomActive ? date('d/m', strtotime($startDate)) . ' - ' . date('d/m', strtotime($endDate)) : 'Filter Tanggal' ?></span>
                </button>

                <!-- Popover Filter Tanggal Dropdown -->
                <div id="dateFilterPopover" style="display: none; position: absolute; left: 0; top: calc(100% + 8px); background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); z-index: 100; width: 280px;">
                    <form action="index.php" method="GET" style="display: flex; flex-direction: column; gap: 10px;">
                        <input type="hidden" name="page" value="laporan">
                        <input type="hidden" name="custom_date" value="1">
                        <div>
                            <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; margin-bottom: 3px;">Dari Tanggal</label>
                            <input type="date" name="start" value="<?= htmlspecialchars($startDate) ?>" style="width: 100%; height: 32px; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0 8px; font-size: 0.76rem;" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; margin-bottom: 3px;">Sampai Tanggal</label>
                            <input type="date" name="end" value="<?= htmlspecialchars($endDate) ?>" style="width: 100%; height: 32px; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0 8px; font-size: 0.76rem;" required>
                        </div>
                        <div style="display: flex; gap: 8px; margin-top: 4px;">
                            <button type="button" onclick="toggleDateFilterPopover()" style="flex: 1; height: 30px; border-radius: 6px; border: 1px solid #e2e8f0; background: #ffffff; font-size: 0.74rem; cursor: pointer;">Batal</button>
                            <button type="submit" style="flex: 1; height: 30px; border-radius: 6px; border: none; background: #0284c7; color: #ffffff; font-size: 0.74rem; font-weight: 700; cursor: pointer;">Terapkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Ekspor PDF / Excel & Laporan Akhir Bulan -->
        <div class="laporan-toolbar-actions" style="display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0;">
            <!-- Tombol 1: Ekspor PDF / Excel (Dropdown) -->
            <div style="position: relative; display: inline-flex;">
                <button type="button" id="btnEksporLaporan" onclick="toggleEksporPopover()"
                    style="display: inline-flex; align-items: center; gap: 7px; height: 38px; padding: 0 16px; border-radius: 9999px; background: #ffffff; border: 1px solid #cbd5e1; color: #0284c7; font-size: 0.80rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    <span>Ekspor PDF / Excel</span>
                </button>
                <div id="eksporPopover" style="display: none; position: absolute; right: 0; top: calc(100% + 8px); background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 6px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.12); z-index: 120; min-width: 195px;">
                    <button type="button" onclick="toggleEksporPopover(); printLaporanRekap();"
                        style="width: 100%; display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: none; background: transparent; border-radius: 8px; font-size: 0.78rem; font-weight: 600; color: #0f172a; cursor: pointer; text-align: left;"
                        onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                        <span>Cetak / Simpan PDF</span>
                    </button>
                    <button type="button" onclick="toggleEksporPopover(); exportLaporanCSV();"
                        style="width: 100%; display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: none; background: transparent; border-radius: 8px; font-size: 0.78rem; font-weight: 600; color: #059669; cursor: pointer; text-align: left;"
                        onmouseover="this.style.background='#ecfdf5'" onmouseout="this.style.background='transparent'">
                        <span>Download Excel (.csv)</span>
                    </button>
                </div>
            </div>

            <!-- Tombol 2: Laporan akhir bulan -->
            <button type="button" onclick="openLaporanAkhirBulan()"
                style="display: inline-flex; align-items: center; justify-content: center; height: 38px; padding: 0 18px; border-radius: 9999px; background: #0ea5e9; border: none; color: #ffffff; font-size: 0.82rem; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(14, 165, 233, 0.28); transition: all 0.15s ease;">
                <span>Laporan akhir bulan</span>
            </button>
        </div>
    </div>

    <!-- ========================================================================
         3 KARTU FINANSIAL UTAMA (FOTO 3)
         ======================================================================== -->
    <div class="laporan-stat-grid">
        
        <!-- Kartu 1: Total pemasukan lunas (Bulan ini) -->
        <div class="bento-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="font-size: 0.86rem; font-weight: 700; color: #0f172a;">Total pemasukan lunas (<?= htmlspecialchars($periodLabel) ?>)</div>
                <div class="num-tabular" style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-top: 10px; letter-spacing: -0.02em;">
                    <?= \App\Core\Helper::rupiah($totalOmzet) ?>
                </div>
            </div>
            <div style="font-size: 0.77rem; color: #64748b; margin-top: 10px;">
                Dihitung langsung dari transaksi pembayaran nyata.
            </div>
        </div>

        <!-- Kartu 2: Total pengeluaran -->
        <div class="bento-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="font-size: 0.86rem; font-weight: 700; color: #0f172a;">Total pengeluaran</div>
                <div class="num-tabular" style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-top: 10px; letter-spacing: -0.02em;">
                    <?= \App\Core\Helper::rupiah($totalPengeluaran) ?>
                </div>
            </div>
            <div style="font-size: 0.77rem; color: #64748b; margin-top: 10px;">
                <?= (int)$totalCatatanExp ?> pos pengeluaran tercatat
            </div>
        </div>

        <!-- Kartu 3: Laba bersih (Margin 79%) -->
        <div class="bento-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.86rem; font-weight: 700; color: #0f172a;">Laba bersih</span>
                    <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; border-radius: 9999px; padding: 2px 10px; font-size: 0.72rem; font-weight: 700;">
                        Margin <?= $margin ?>%
                    </span>
                </div>
                <div class="num-tabular" style="font-size: 1.85rem; font-weight: 800; color: #0284c7; margin-top: 10px; letter-spacing: -0.02em;">
                    <?= \App\Core\Helper::rupiah($labaBersih) ?>
                </div>
            </div>
            <div style="font-size: 0.77rem; color: #64748b; margin-top: 10px;">
                Pemasukan lunas dikurangi pengeluaran operasional
            </div>
        </div>
    </div>

    <!-- ========================================================================
         2 KARTU BAWAH: METODE PEMBAYARAN & PIUTANG (FOTO 3)
         ======================================================================== -->
    <div class="laporan-pair-grid">
        
        <!-- Kartu Kiri: Pemasukan per metode pembayaran (Real-time) -->
        <div class="bento-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between; min-height: 200px;">
            <div style="font-size: 0.92rem; font-weight: 700; color: #0f172a; margin-bottom: 16px;">
                Pemasukan per metode pembayaran (Real-time)
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <!-- 1. Tunai -->
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 0.80rem;">
                        <span style="font-weight: 700; color: #0f172a;">
                            Tunai <span style="font-weight: 500; color: #64748b; font-size: 0.76rem;"><?= $methodMap['Tunai']['pct'] ?>%</span>
                        </span>
                        <span class="num-tabular" style="font-weight: 800; color: #0f172a; font-size: 0.85rem;">
                            <?= \App\Core\Helper::rupiah($methodMap['Tunai']['total']) ?>
                        </span>
                    </div>
                    <div style="width: 100%; height: 7px; background: #e2e8f0; border-radius: 9999px; overflow: hidden;">
                        <div style="width: <?= $methodMap['Tunai']['pct'] ?>%; height: 100%; background: #0ea5e9; border-radius: 9999px;"></div>
                    </div>
                </div>

                <!-- 2. E-Wallet -->
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 0.80rem;">
                        <span style="font-weight: 700; color: #0f172a;">
                            E-Wallet <span style="font-weight: 500; color: #64748b; font-size: 0.76rem;"><?= $methodMap['E-Wallet']['pct'] ?>%</span>
                        </span>
                        <span class="num-tabular" style="font-weight: 800; color: #0f172a; font-size: 0.85rem;">
                            <?= \App\Core\Helper::rupiah($methodMap['E-Wallet']['total']) ?>
                        </span>
                    </div>
                    <div style="width: 100%; height: 7px; background: #e2e8f0; border-radius: 9999px; overflow: hidden;">
                        <div style="width: <?= $methodMap['E-Wallet']['pct'] ?>%; height: 100%; background: #0ea5e9; border-radius: 9999px;"></div>
                    </div>
                </div>

                <!-- 3. Transfer bank -->
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 0.80rem;">
                        <span style="font-weight: 700; color: #0f172a;">
                            Transfer bank <span style="font-weight: 500; color: #64748b; font-size: 0.76rem;"><?= $methodMap['Transfer bank']['pct'] ?>%</span>
                        </span>
                        <span class="num-tabular" style="font-weight: 800; color: #0f172a; font-size: 0.85rem;">
                            <?= \App\Core\Helper::rupiah($methodMap['Transfer bank']['total']) ?>
                        </span>
                    </div>
                    <div style="width: 100%; height: 7px; background: #e2e8f0; border-radius: 9999px; overflow: hidden;">
                        <div style="width: <?= $methodMap['Transfer bank']['pct'] ?>%; height: 100%; background: #0ea5e9; border-radius: 9999px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Kanan: Piutang disetujui Admin -->
        <div class="bento-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between; min-height: 200px;">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.92rem; font-weight: 700; color: #0f172a;">Piutang disetujui Admin</span>
                    <span style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a; border-radius: 9999px; padding: 2px 10px; font-size: 0.72rem; font-weight: 700;">
                        <?= $jumlahPiutang ?> pesanan
                    </span>
                </div>
                <div class="num-tabular" style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-top: 14px; letter-spacing: -0.02em;">
                    <?= \App\Core\Helper::rupiah($totalPiutang) ?>
                </div>
            </div>
            <div style="font-size: 0.78rem; color: #64748b; margin-top: 14px;">
                <?= $totalPiutang > 0 ? 'Total piutang yang belum dilunasi pelanggan.' : 'Tidak ada piutang aktif saat ini.' ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rekap Laporan Akhir Bulan -->
<div id="laporanAkhirBulanModal" class="dialog-backdrop" style="display: none; z-index: 300;" onclick="closeLaporanAkhirBulan()">
    <div class="dialog-panel" style="max-width: 680px; width: 95%;" onclick="event.stopPropagation()">
        <div class="dialog-head">
            <span class="dialog-title">Rekap Laporan Keuangan — <?= htmlspecialchars($periodLabel) ?></span>
            <button type="button" class="btn btn-ghost" style="padding: 2px 8px;" onclick="closeLaporanAkhirBulan()">Esc</button>
        </div>
        <div class="dialog-body" id="laporan-rekap-printable" style="background: #f8fafc; max-height: 70vh; overflow-y: auto; display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; border-bottom: 1px dashed #cbd5e1; padding-bottom: 10px; margin-bottom: 10px;">
                    <div>
                        <div style="font-weight: 800; font-size: 0.96rem; color: #0f172a;">Adi Laundry — Karangploso</div>
                        <div style="font-size: 0.74rem; color: #64748b;">Periode: <?= date('d M Y', strtotime($startDate)) ?> s/d <?= date('d M Y', strtotime($endDate)) ?></div>
                    </div>
                    <div style="text-align: right; font-size: 0.74rem; color: #64748b;">
                        Dicetak: <?= date('d M Y, H:i') ?> WIB
                    </div>
                </div>
                <div class="laporan-modal-stats" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                    <div style="background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; padding: 10px;">
                        <div style="font-size: 0.70rem; color: #0369a1; font-weight: 700;">Pemasukan Lunas (<?= (int)$totalTransaksi ?> trx)</div>
                        <div class="num-tabular" style="font-size: 1.05rem; font-weight: 800; color: #0f172a; margin-top: 2px;"><?= \App\Core\Helper::rupiah($totalOmzet) ?></div>
                    </div>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 10px;">
                        <div style="font-size: 0.70rem; color: #b91c1c; font-weight: 700;">Pengeluaran (<?= (int)$totalCatatanExp ?> pos)</div>
                        <div class="num-tabular" style="font-size: 1.05rem; font-weight: 800; color: #0f172a; margin-top: 2px;"><?= \App\Core\Helper::rupiah($totalPengeluaran) ?></div>
                    </div>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 10px;">
                        <div style="font-size: 0.70rem; color: #047857; font-weight: 700;">Laba Bersih (Margin <?= $margin ?>%)</div>
                        <div class="num-tabular" style="font-size: 1.05rem; font-weight: 800; color: #0284c7; margin-top: 2px;"><?= \App\Core\Helper::rupiah($labaBersih) ?></div>
                    </div>
                </div>
            </div>

            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px;">
                <div style="font-weight: 700; font-size: 0.82rem; color: #0f172a; margin-bottom: 8px;">Rincian Pemasukan per Metode Pembayaran</div>
                <table style="width: 100%; border-collapse: collapse; font-size: 0.78rem;">
                    <thead>
                        <tr style="border-bottom: 1px solid #e2e8f0; color: #64748b; text-align: left;">
                            <th style="padding: 6px 4px;">Metode</th>
                            <th style="padding: 6px 4px; text-align: right;">Persentase</th>
                            <th style="padding: 6px 4px; text-align: right;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($methodMap as $mName => $mData): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 6px 4px; font-weight: 600; color: #0f172a;"><?= htmlspecialchars($mName) ?></td>
                                <td style="padding: 6px 4px; text-align: right; color: #64748b;"><?= $mData['pct'] ?>%</td>
                                <td class="num-tabular" style="padding: 6px 4px; text-align: right; font-weight: 700; color: #0f172a;"><?= \App\Core\Helper::rupiah($mData['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-weight: 700; font-size: 0.82rem; color: #0f172a;">Rincian Pengeluaran Operasional</span>
                    <span style="font-size: 0.72rem; color: #b45309; font-weight: 700;">Piutang Aktif: <?= \App\Core\Helper::rupiah($totalPiutang) ?> (<?= (int)$jumlahPiutang ?> pesanan)</span>
                </div>
                <?php if (empty($daftarPengeluaran)): ?>
                    <div style="font-size: 0.76rem; color: #64748b; padding: 8px 0;">Tidak ada catatan pengeluaran pada periode ini.</div>
                <?php else: ?>
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.76rem;">
                        <thead>
                            <tr style="border-bottom: 1px solid #e2e8f0; color: #64748b; text-align: left;">
                                <th style="padding: 6px 4px;">Tanggal</th>
                                <th style="padding: 6px 4px;">Kategori</th>
                                <th style="padding: 6px 4px;">Keterangan</th>
                                <th style="padding: 6px 4px; text-align: right;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftarPengeluaran as $exp): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="num-tabular" style="padding: 6px 4px; color: #475569;"><?= date('d/m/Y', strtotime($exp['tanggal_pengeluaran'])) ?></td>
                                    <td style="padding: 6px 4px; color: #0f172a; font-weight: 600;"><?= htmlspecialchars($exp['nama_kategori'] ?? '-') ?></td>
                                    <td style="padding: 6px 4px; color: #475569;"><?= htmlspecialchars($exp['keterangan'] ?? '-') ?></td>
                                    <td class="num-tabular" style="padding: 6px 4px; text-align: right; font-weight: 700; color: #dc2626;"><?= \App\Core\Helper::rupiah($exp['jumlah']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        <div class="dialog-foot" style="display: flex; justify-content: space-between; align-items: center;">
            <button type="button" class="btn btn-secondary" onclick="closeLaporanAkhirBulan()">Tutup</button>
            <div style="display: inline-flex; gap: 8px;">
                <button type="button" class="btn btn-secondary" onclick="exportLaporanCSV()">Download Excel (.csv)</button>
                <button type="button" class="btn btn-primary" onclick="printLaporanRekap()">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>
</div>

<script>
function toggleDateFilterPopover() {
    const pop = document.getElementById('dateFilterPopover');
    if (!pop) return;
    pop.style.display = (pop.style.display === 'block') ? 'none' : 'block';
}

function toggleEksporPopover() {
    const pop = document.getElementById('eksporPopover');
    if (!pop) return;
    pop.style.display = (pop.style.display === 'block') ? 'none' : 'block';
}

function openLaporanAkhirBulan() {
    const modal = document.getElementById('laporanAkhirBulanModal');
    if (modal) modal.style.display = 'flex';
}

function closeLaporanAkhirBulan() {
    const modal = document.getElementById('laporanAkhirBulanModal');
    if (modal) modal.style.display = 'none';
}

function printLaporanRekap() {
    const bodyEl = document.getElementById('laporan-rekap-printable');
    if (!bodyEl) {
        window.print();
        return;
    }
    const w = window.open('', '_blank', 'width=820,height=650');
    if (!w) {
        window.print();
        return;
    }
    w.document.write('<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Laporan Keuangan - Adi Laundry</title>');
    w.document.write('<style>body{font-family:Segoe UI,Arial,sans-serif;padding:24px;color:#0f172a;} table{width:100%;border-collapse:collapse;} th,td{border-bottom:1px solid #e2e8f0;padding:6px 4px;} @media print{body{padding:0;}}</style>');
    w.document.write('</head><body>' + bodyEl.innerHTML + '</body></html>');
    w.document.close();
    w.focus();
    setTimeout(function () { w.print(); w.close(); }, 250);
}

function exportLaporanCSV() {
    const rows = [
        ['Laporan Keuangan - Adi Laundry Karangploso'],
        ['Periode', <?= json_encode($startDate . ' s/d ' . $endDate) ?>],
        [],
        ['Ringkasan', 'Nilai'],
        ['Total Pemasukan Lunas', <?= json_encode((float)$totalOmzet) ?>],
        ['Jumlah Transaksi Lunas', <?= json_encode((int)$totalTransaksi) ?>],
        ['Total Pengeluaran', <?= json_encode((float)$totalPengeluaran) ?>],
        ['Jumlah Pos Pengeluaran', <?= json_encode((int)$totalCatatanExp) ?>],
        ['Laba Bersih', <?= json_encode((float)$labaBersih) ?>],
        ['Margin (%)', <?= json_encode((float)$margin) ?>],
        ['Piutang Belum Lunas', <?= json_encode((float)$totalPiutang) ?>],
        ['Jumlah Pesanan Piutang', <?= json_encode((int)$jumlahPiutang) ?>],
        [],
        ['Metode Pembayaran', 'Persentase (%)', 'Nominal'],
        <?php foreach ($methodMap as $mName => $mData): ?>
        [<?= json_encode($mName) ?>, <?= json_encode($mData['pct']) ?>, <?= json_encode((float)$mData['total']) ?>],
        <?php endforeach; ?>
        [],
        ['Rincian Pengeluaran'],
        ['Tanggal', 'Kategori', 'Keterangan', 'Jumlah'],
        <?php foreach ($daftarPengeluaran as $exp): ?>
        [<?= json_encode(date('Y-m-d', strtotime($exp['tanggal_pengeluaran']))) ?>, <?= json_encode($exp['nama_kategori'] ?? '-') ?>, <?= json_encode($exp['keterangan'] ?? '-') ?>, <?= json_encode((float)$exp['jumlah']) ?>],
        <?php endforeach; ?>
    ];

    const csv = '\uFEFF' + rows.map(r => r.map(v => '"' + String(v ?? '').replace(/"/g, '""') + '"').join(',')).join('\r\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan-keuangan-<?= htmlspecialchars($startDate) ?>_sd_<?= htmlspecialchars($endDate) ?>.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

document.addEventListener('click', function(e) {
    const pop = document.getElementById('dateFilterPopover');
    if (pop && !pop.contains(e.target) && !e.target.closest('button[onclick="toggleDateFilterPopover()"]')) {
        pop.style.display = 'none';
    }
    const eksporPop = document.getElementById('eksporPopover');
    if (eksporPop && !eksporPop.contains(e.target) && !e.target.closest('#btnEksporLaporan')) {
        eksporPop.style.display = 'none';
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLaporanAkhirBulan();
    }
});
</script>
