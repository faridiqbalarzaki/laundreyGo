<?php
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

foreach ($methodMap as $k => $v) {
    $methodMap[$k]['pct'] = $totalOmzet > 0 ? round(($v['total'] / $totalOmzet) * 100) : 0;
}

$isHariActive   = ($period === 'hari');
$isMingguActive = ($period === 'minggu');
$isCustomActive = ($period === 'custom');
$isBulanActive  = ($period === 'bulan');

$periodLabel = 'Bulan ini';
if ($isHariActive) {
    $periodLabel = 'Hari ini';
} elseif ($isMingguActive) {
    $periodLabel = '7 Hari Terakhir';
} elseif ($isCustomActive) {
    $periodLabel = date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate));
}
?>

<div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 16px; max-width: 1400px; margin: 0 auto; width: 100%;">
    <!-- Toolbar Filter Periode & Aksi -->
    <div class="laporan-toolbar-shell">
        <nav class="period-pills-group" aria-label="Filter periode laporan">
            <a href="<?= \App\Core\Helper::url('laporan', ['period' => 'hari']) ?>"
               class="period-pill-btn <?= $isHariActive ? 'active' : '' ?>"
               <?= $isHariActive ? 'aria-current="page"' : '' ?>>Hari ini</a>

            <a href="<?= \App\Core\Helper::url('laporan', ['period' => 'minggu']) ?>"
               class="period-pill-btn <?= $isMingguActive ? 'active' : '' ?>"
               <?= $isMingguActive ? 'aria-current="page"' : '' ?>>Minggu ini</a>

            <a href="<?= \App\Core\Helper::url('laporan', ['period' => 'bulan']) ?>"
               class="period-pill-btn <?= $isBulanActive ? 'active' : '' ?>"
               <?= $isBulanActive ? 'aria-current="page"' : '' ?>>Bulan ini</a>

            <div style="position: relative; display: inline-flex;">
                <button type="button" onclick="toggleDateFilterPopover()"
                    class="period-pill-btn <?= $isCustomActive ? 'active' : '' ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span><?= $isCustomActive ? date('d/m', strtotime($startDate)) . ' - ' . date('d/m', strtotime($endDate)) : 'Filter Tanggal' ?></span>
                </button>

                <div id="dateFilterPopover" style="display: none; position: absolute; left: 0; top: calc(100% + 8px); background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.14); z-index: 100; width: 272px;">
                    <form action="index.php" method="GET" style="display: flex; flex-direction: column; gap: 10px;">
                        <input type="hidden" name="page" value="laporan">
                        <input type="hidden" name="custom_date" value="1">
                        <div>
                            <label for="lap-start" style="display: block; font-size: 0.74rem; font-weight: 600; color: #334155; margin-bottom: 4px;">Dari Tanggal</label>
                            <input type="date" id="lap-start" name="start" value="<?= htmlspecialchars($startDate) ?>" class="form-control" style="height: 34px; min-height: 34px; font-size: 0.78rem; padding: 0 10px;" required>
                        </div>
                        <div>
                            <label for="lap-end" style="display: block; font-size: 0.74rem; font-weight: 600; color: #334155; margin-bottom: 4px;">Sampai Tanggal</label>
                            <input type="date" id="lap-end" name="end" value="<?= htmlspecialchars($endDate) ?>" class="form-control" style="height: 34px; min-height: 34px; font-size: 0.78rem; padding: 0 10px;" required>
                        </div>
                        <div style="display: flex; gap: 8px; margin-top: 4px;">
                            <button type="button" onclick="toggleDateFilterPopover()" class="btn-outline-neutral" style="flex: 1; height: 32px; font-size: 0.76rem;">Batal</button>
                            <button type="submit" class="btn-solid-primary" style="flex: 1; height: 32px; font-size: 0.76rem;">Terapkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </nav>

        <div class="laporan-toolbar-actions">
            <div style="position: relative; display: inline-flex;">
                <button type="button" id="btnEksporLaporan" onclick="toggleEksporPopover()" class="btn-outline-neutral" style="color: #0369A1;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    <span>Ekspor PDF / Excel</span>
                </button>
                <div id="eksporPopover" style="display: none; position: absolute; right: 0; top: calc(100% + 8px); background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 6px; box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.14); z-index: 120; min-width: 196px;">
                    <button type="button" onclick="toggleEksporPopover(); printLaporanRekap();"
                        style="width: 100%; display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: none; background: transparent; border-radius: 8px; font-size: 0.78rem; font-weight: 600; color: #0F172A; cursor: pointer; text-align: left;"
                        onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='transparent'">
                        <span>Cetak / Simpan PDF</span>
                    </button>
                    <button type="button" onclick="toggleEksporPopover(); exportLaporanExcel();"
                        style="width: 100%; display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: none; background: transparent; border-radius: 8px; font-size: 0.78rem; font-weight: 600; color: #047857; cursor: pointer; text-align: left;"
                        onmouseover="this.style.background='#ECFDF5'" onmouseout="this.style.background='transparent'">
                        <span>Download Excel (.xlsx)</span>
                    </button>
                </div>
            </div>

            <button type="button" onclick="openLaporanAkhirBulan()" class="btn-solid-primary">
                <span>Laporan akhir bulan</span>
            </button>
        </div>
    </div>

    <!-- 3 Kartu Finansial Utama -->
    <div class="laporan-stat-grid">
        <div class="laporan-card">
            <div>
                <div class="laporan-card-title">Total pemasukan lunas (<?= htmlspecialchars($periodLabel) ?>)</div>
                <div class="laporan-card-amount" style="margin-top: 8px;">
                    <?= \App\Core\Helper::rupiah($totalOmzet) ?>
                </div>
            </div>
            <div class="laporan-card-sub">
                <?= (int)$totalTransaksi ?> transaksi pembayaran nyata tercatat.
            </div>
        </div>

        <div class="laporan-card">
            <div>
                <div class="laporan-card-title">Total pengeluaran</div>
                <div class="laporan-card-amount" style="margin-top: 8px;">
                    <?= \App\Core\Helper::rupiah($totalPengeluaran) ?>
                </div>
            </div>
            <div class="laporan-card-sub">
                <?= (int)$totalCatatanExp ?> pos pengeluaran operasional tercatat.
            </div>
        </div>

        <div class="laporan-card">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <span class="laporan-card-title">Laba bersih</span>
                    <span class="badge-wcag-success num-tabular">Margin <?= $margin ?>%</span>
                </div>
                <div class="laporan-card-amount is-accent" style="margin-top: 8px;">
                    <?= \App\Core\Helper::rupiah($labaBersih) ?>
                </div>
            </div>
            <div class="laporan-card-sub">
                Pemasukan lunas dikurangi pengeluaran operasional.
            </div>
        </div>
    </div>

    <!-- 2 Kartu Bawah: Metode Pembayaran & Piutang -->
    <div class="laporan-pair-grid">
        <div class="laporan-card">
            <div class="laporan-card-title" style="color: #0F172A; font-size: 0.92rem;">
                Pemasukan per metode pembayaran
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <?php foreach ($methodMap as $mLabel => $mInfo): ?>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 0.82rem;">
                            <span style="font-weight: 600; color: #0F172A;">
                                <?= htmlspecialchars($mLabel) ?>
                                <span class="num-tabular" style="font-weight: 500; color: #475569; font-size: 0.76rem; margin-left: 4px;"><?= $mInfo['pct'] ?>%</span>
                            </span>
                            <span class="num-tabular" style="font-weight: 600; color: #0F172A;">
                                <?= \App\Core\Helper::rupiah($mInfo['total']) ?>
                            </span>
                        </div>
                        <div class="laporan-progress-track">
                            <div class="laporan-progress-fill" style="width: <?= $mInfo['pct'] ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="laporan-card">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <span class="laporan-card-title" style="color: #0F172A; font-size: 0.92rem;">Piutang belum lunas</span>
                    <span class="badge-wcag-warn num-tabular"><?= (int)$jumlahPiutang ?> pesanan</span>
                </div>
                <div class="laporan-card-amount" style="margin-top: 12px;">
                    <?= \App\Core\Helper::rupiah($totalPiutang) ?>
                </div>
                <div class="laporan-card-sub" style="margin-top: 6px;">
                    <?= $totalPiutang > 0 ? 'Akumulasi pesanan aktif yang belum dilunasi pelanggan.' : 'Tidak ada piutang aktif saat ini.' ?>
                </div>
            </div>
            <div style="padding-top: 12px; border-top: 1px solid #F1F5F9; display: flex; justify-content: flex-end;">
                <a href="<?= \App\Core\Helper::url('pesanan') ?>" class="btn-outline-neutral" style="height: 32px; font-size: 0.76rem; padding: 0 12px;">
                    Lihat Daftar Pesanan
                </a>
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
        <div class="dialog-body" id="laporan-rekap-printable" style="background: #F8FAFC; max-height: 70vh; overflow-y: auto; display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; border-bottom: 1px dashed #CBD5E1; padding-bottom: 10px; margin-bottom: 10px;">
                    <div>
                        <div style="font-weight: 700; font-size: 0.96rem; color: #0F172A;">Adi Laundry — Karangploso</div>
                        <div style="font-size: 0.74rem; color: #475569;">Periode: <?= date('d M Y', strtotime($startDate)) ?> s/d <?= date('d M Y', strtotime($endDate)) ?></div>
                    </div>
                    <div style="text-align: right; font-size: 0.74rem; color: #475569;">
                        Dicetak: <?= date('d M Y, H:i') ?> WIB
                    </div>
                </div>
                <div class="laporan-modal-stats" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                    <div style="background: #F0F9FF; border: 1px solid #BAE6FD; border-radius: 10px; padding: 10px;">
                        <div style="font-size: 0.72rem; color: #0369A1; font-weight: 600;">Pemasukan Lunas (<?= (int)$totalTransaksi ?> trx)</div>
                        <div class="num-tabular" style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-top: 2px;"><?= \App\Core\Helper::rupiah($totalOmzet) ?></div>
                    </div>
                    <div style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 10px; padding: 10px;">
                        <div style="font-size: 0.72rem; color: #B91C1C; font-weight: 600;">Pengeluaran (<?= (int)$totalCatatanExp ?> pos)</div>
                        <div class="num-tabular" style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-top: 2px;"><?= \App\Core\Helper::rupiah($totalPengeluaran) ?></div>
                    </div>
                    <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 10px; padding: 10px;">
                        <div style="font-size: 0.72rem; color: #047857; font-weight: 600;">Laba Bersih (Margin <?= $margin ?>%)</div>
                        <div class="num-tabular" style="font-size: 1.05rem; font-weight: 700; color: #0369A1; margin-top: 2px;"><?= \App\Core\Helper::rupiah($labaBersih) ?></div>
                    </div>
                </div>
            </div>

            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                <div style="font-weight: 600; font-size: 0.84rem; color: #0F172A; margin-bottom: 8px;">Rincian Pemasukan per Metode Pembayaran</div>
                <table style="width: 100%; border-collapse: collapse; font-size: 0.78rem;">
                    <thead>
                        <tr style="border-bottom: 1px solid #E2E8F0; color: #475569; text-align: left;">
                            <th style="padding: 6px 4px;">Metode</th>
                            <th style="padding: 6px 4px; text-align: right;">Persentase</th>
                            <th style="padding: 6px 4px; text-align: right;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($methodMap as $mName => $mData): ?>
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="padding: 6px 4px; font-weight: 600; color: #0F172A;"><?= htmlspecialchars($mName) ?></td>
                                <td class="num-tabular" style="padding: 6px 4px; text-align: right; color: #475569;"><?= $mData['pct'] ?>%</td>
                                <td class="num-tabular" style="padding: 6px 4px; text-align: right; font-weight: 600; color: #0F172A;"><?= \App\Core\Helper::rupiah($mData['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-weight: 600; font-size: 0.84rem; color: #0F172A;">Rincian Pengeluaran Operasional</span>
                    <span class="num-tabular" style="font-size: 0.74rem; color: #92400E; font-weight: 600;">Piutang Aktif: <?= \App\Core\Helper::rupiah($totalPiutang) ?> (<?= (int)$jumlahPiutang ?> pesanan)</span>
                </div>
                <?php if (empty($daftarPengeluaran)): ?>
                    <div style="font-size: 0.76rem; color: #475569; padding: 8px 0;">Tidak ada catatan pengeluaran pada periode ini.</div>
                <?php else: ?>
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.76rem;">
                        <thead>
                            <tr style="border-bottom: 1px solid #E2E8F0; color: #475569; text-align: left;">
                                <th style="padding: 6px 4px;">Tanggal</th>
                                <th style="padding: 6px 4px;">Kategori</th>
                                <th style="padding: 6px 4px;">Keterangan</th>
                                <th style="padding: 6px 4px; text-align: right;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftarPengeluaran as $exp): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9;">
                                    <td class="num-tabular" style="padding: 6px 4px; color: #475569;"><?= date('d/m/Y', strtotime($exp['tanggal_pengeluaran'])) ?></td>
                                    <td style="padding: 6px 4px; color: #0F172A; font-weight: 600;"><?= htmlspecialchars($exp['nama_kategori'] ?? '-') ?></td>
                                    <td style="padding: 6px 4px; color: #475569;"><?= htmlspecialchars($exp['keterangan'] ?? '-') ?></td>
                                    <td class="num-tabular" style="padding: 6px 4px; text-align: right; font-weight: 600; color: #B91C1C;"><?= \App\Core\Helper::rupiah($exp['jumlah']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        <div class="dialog-foot" style="display: flex; justify-content: space-between; align-items: center;">
            <button type="button" class="btn-outline-neutral" onclick="closeLaporanAkhirBulan()">Tutup</button>
            <div style="display: inline-flex; gap: 8px;">
                <button type="button" class="btn-outline-neutral" onclick="exportLaporanExcel()">Download Excel (.xlsx)</button>
                <button type="button" class="btn-solid-primary" onclick="printLaporanRekap()">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>
</div>

<script src="<?= \App\Core\Helper::asset('js/excel-export.js') ?>?v=<?= @filemtime(__DIR__ . '/../../../assets/js/excel-export.js') ?: '1' ?>"></script>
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

function exportLaporanExcel() {
    const startDate = <?= json_encode($startDate) ?>;
    const endDate = <?= json_encode($endDate) ?>;
    const periodText = <?= json_encode(date('d M Y', strtotime($startDate)) . ' s/d ' . date('d M Y', strtotime($endDate))) ?>;
    const totalOmzet = <?= json_encode((float)$totalOmzet) ?>;
    const totalTrx = <?= json_encode((int)$totalTransaksi) ?>;
    const totalExp = <?= json_encode((float)$totalPengeluaran) ?>;
    const totalExpCount = <?= json_encode((int)$totalCatatanExp) ?>;
    const labaBersih = <?= json_encode((float)$labaBersih) ?>;
    const marginPct = <?= json_encode((float)$margin) ?>;
    const totalPiutang = <?= json_encode((float)$totalPiutang) ?>;
    const jumlahPiutang = <?= json_encode((int)$jumlahPiutang) ?>;

    const methodRows = [
        <?php foreach ($methodMap as $mName => $mData): ?>
        [
            { value: <?= json_encode($mName) ?>, type: 'string' },
            { value: <?= json_encode((int)$mData['pct']) ?>, type: 'percent' },
            { value: <?= json_encode(round((float)$mData['total'])) ?>, type: 'currency' }
        ],
        <?php endforeach; ?>
    ];

    const expenseRows = [
        <?php foreach ($daftarPengeluaran as $idx => $exp): ?>
        [
            { value: <?= (int)($idx + 1) ?>, type: 'int', align: 'center' },
            { value: <?= json_encode(date('d/m/Y H:i', strtotime($exp['tanggal_pengeluaran']))) ?>, type: 'string', align: 'center' },
            { value: <?= json_encode($exp['nama_kategori'] ?? '-') ?>, type: 'string' },
            { value: <?= json_encode($exp['keterangan'] ?? '-') ?>, type: 'string' },
            { value: <?= json_encode(round((float)$exp['jumlah'])) ?>, type: 'currency' }
        ],
        <?php endforeach; ?>
    ];

    const now = new Date();
    const pad2 = n => String(n).padStart(2, '0');
    const printedAt = `${pad2(now.getDate())}/${pad2(now.getMonth() + 1)}/${now.getFullYear()} ${pad2(now.getHours())}:${pad2(now.getMinutes())} WIB`;
    const filename = `Laporan_Keuangan_${startDate}_sd_${endDate}.xlsx`;

    if (window.LaundryExcel && typeof window.LaundryExcel.downloadWorkbook === 'function') {
        const sheets = [
            {
                name: 'Ringkasan Keuangan',
                title: 'LAPORAN KEUANGAN — ADI LAUNDRY KARANGPLOSO',
                subtitle: `Periode: ${periodText}  •  Diekspor: ${printedAt}`,
                freezeHeader: false,
                autoFilter: false,
                blocks: [
                    {
                        sectionTitle: '1. Ringkasan Laba Rugi & Piutang',
                        columns: [
                            { header: 'Pos Keuangan', minWidth: 30, type: 'string' },
                            { header: 'Keterangan', minWidth: 24, type: 'string' },
                            { header: 'Nominal / Nilai', minWidth: 20, type: 'currency' }
                        ],
                        rows: [
                            ['Total Pemasukan Lunas', `${totalTrx} transaksi pembayaran`, { value: Math.round(totalOmzet), type: 'currency' }],
                            ['Total Pengeluaran Operasional', `${totalExpCount} pos belanja tercatat`, { value: Math.round(totalExp), type: 'currency' }],
                            ['Laba Bersih', `Margin bersih ${marginPct}%`, { value: Math.round(labaBersih), type: 'currency', tone: labaBersih >= 0 ? 'good' : 'warn' }],
                            ['Piutang Belum Lunas (Aktif)', `${jumlahPiutang} pesanan belum lunas`, { value: Math.round(totalPiutang), type: 'currency' }]
                        ]
                    },
                    {
                        sectionTitle: '2. Rincian Pemasukan per Metode Pembayaran',
                        columns: [
                            { header: 'Metode Pembayaran', minWidth: 26, type: 'string' },
                            { header: 'Persentase', minWidth: 14, type: 'percent' },
                            { header: 'Total Nominal', minWidth: 20, type: 'currency' }
                        ],
                        rows: methodRows,
                        totalRow: [
                            'TOTAL PEMASUKAN LUNAS',
                            { value: totalOmzet > 0 ? 100 : 0, type: 'percent', isTotal: true },
                            { sumCol: true, type: 'currency', displayValue: Math.round(totalOmzet) }
                        ]
                    }
                ]
            },
            {
                name: 'Rincian Pengeluaran',
                title: 'RINCIAN PENGELUARAN OPERASIONAL — ADI LAUNDRY',
                subtitle: `Periode: ${periodText}  •  Total ${expenseRows.length} pos pengeluaran`,
                freezeHeader: true,
                autoFilter: expenseRows.length > 0,
                blocks: [
                    {
                        columns: [
                            { header: 'No', width: 6, minWidth: 6, align: 'center', type: 'int' },
                            { header: 'Tanggal', minWidth: 18, align: 'center', type: 'string' },
                            { header: 'Kategori', minWidth: 22, type: 'string' },
                            { header: 'Keterangan Belanja', minWidth: 30, maxWidth: 44, type: 'string' },
                            { header: 'Jumlah', minWidth: 18, type: 'currency' }
                        ],
                        rows: expenseRows.length > 0
                            ? expenseRows
                            : [[{ value: '-', align: 'center' }, '-', '-', 'Tidak ada catatan pengeluaran pada periode ini', { value: 0, type: 'currency' }]],
                        totalRow: [
                            '', '', '', `TOTAL PENGELUARAN (${expenseRows.length} Pos)`,
                            { sumCol: true, type: 'currency', displayValue: Math.round(totalExp) }
                        ]
                    }
                ]
            }
        ];

        window.LaundryExcel.downloadWorkbook(filename, sheets);
        if (typeof showToast === 'function') {
            showToast(`Laporan keuangan berhasil diunduh (${filename}).`, 'success', 'Ekspor Excel Selesai');
        }
        return;
    }

    // Fallback CSV berpemisah titik koma untuk Excel ID
    const fallbackRows = [
        ['Laporan Keuangan - Adi Laundry Karangploso', periodText],
        ['Total Pemasukan Lunas', totalOmzet],
        ['Total Pengeluaran', totalExp],
        ['Laba Bersih', labaBersih],
        ['Piutang Belum Lunas', totalPiutang]
    ];
    const csv = '\uFEFF' + fallbackRows.map(r => r.map(v => '"' + String(v ?? '').replace(/"/g, '""') + '"').join(';')).join('\r\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename.replace(/\.xlsx$/, '.csv');
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
}
const exportLaporanCSV = exportLaporanExcel;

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
