<?php
$activePeriod = $period ?? 'hari';
$periodLabel  = $periodLabel ?? 'Hari ini';
$compareLabel = $compareLabel ?? 'vs kemarin';
$omzet        = (float)($omzetPeriod ?? ($metrics['omzet_today'] ?? 0));
$paidTrx      = (int)($paidTrxCount ?? 0);
$expVal       = (float)($expToday ?? 0);
$netProfit    = (float)($netProfit ?? ($omzet - $expVal));
$activeTotal  = (int)($metrics['total_aktif'] ?? 0);
$readyTotal   = (int)($metrics['total_siap'] ?? 0);
$unnotifiedWa = (int)($unnotifiedWaCount ?? $readyTotal);
$cDiterima    = (int)($stageCounts['Antrean'] ?? 0);
$cDicuci      = (int)($stageCounts['Dicuci'] ?? 0);
$cDisetrika   = (int)($stageCounts['Disetrika'] ?? 0);
$readyRackList = !empty($readyRacks) ? implode(', ', $readyRacks) : 'Belum ada di rak';

// Proporsi segmen bar antrean produksi
$stageSum = max(1, $cDiterima + $cDicuci + $cDisetrika);
$pctDiterima  = ($cDiterima > 0) ? round(($cDiterima / $stageSum) * 100, 1) : 0;
$pctDicuci    = ($cDicuci > 0) ? round(($cDicuci / $stageSum) * 100, 1) : 0;
$pctDisetrika = ($cDisetrika > 0) ? round(($cDisetrika / $stageSum) * 100, 1) : 0;

// Nilai maksimum grafik 14 hari
$maxBarVal = 1;
foreach ($chartData as $cd) {
    if ($cd['omset'] > $maxBarVal) $maxBarVal = $cd['omset'];
    if ($cd['pengeluaran'] > $maxBarVal) $maxBarVal = $cd['pengeluaran'];
}
?>
<div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 16px;">
    <!-- Bar Kontrol Periode Fungsional -->
    <div class="dash-control-bar">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <nav class="period-pills-group" aria-label="Filter periode dashboard">
                <a href="<?= \App\Core\Helper::url('dashboard', ['period' => 'hari']) ?>"
                   class="period-pill-btn <?= $activePeriod === 'hari' ? 'active' : '' ?>"
                   <?= $activePeriod === 'hari' ? 'aria-current="page"' : '' ?>>Hari ini</div>
                <a href="<?= \App\Core\Helper::url('dashboard', ['period' => 'minggu']) ?>"
                   class="period-pill-btn <?= $activePeriod === 'minggu' ? 'active' : '' ?>"
                   <?= $activePeriod === 'minggu' ? 'aria-current="page"' : '' ?>>7 hari</div>
                <a href="<?= \App\Core\Helper::url('dashboard', ['period' => 'bulan']) ?>"
                   class="period-pill-btn <?= $activePeriod === 'bulan' ? 'active' : '' ?>"
                   <?= $activePeriod === 'bulan' ? 'aria-current="page"' : '' ?>>Bulan ini</a>
            </nav>
            <span style="font-size: 0.75rem; color: #475569;">Menampilkan ringkasan <?= htmlspecialchars(strtolower($periodLabel)) ?></span>
        </div>
    </div>

    <!-- Baris 1: 3 Kartu Metrik Inti Tanpa Dekorasi Pengisi -->
    <div class="dash-grid-row1">
        <!-- Kartu 1: Pemasukan Lunas -->
        <div class="bento-card is-hero-aqua">
            <div class="bento-card-head">
                <span class="bento-card-title">Pemasukan lunas (<?= htmlspecialchars($periodLabel) ?>)</span>
                <?php if ($growthPercent !== null):
                    $isUp = $growthPercent >= 0;
                    $badgeCls = $isUp ? 'badge-wcag-success' : 'badge-wcag-warn';
                    $sign = $isUp ? '+' : '-';
                ?>
                    <span class="<?= $badgeCls ?> num-tabular" title="Perubahan <?= htmlspecialchars($compareLabel) ?>">
                        <?= $sign . number_format(abs($growthPercent), 1, ',', '.') ?>% <?= htmlspecialchars($compareLabel) ?>
                    </span>
                <?php else: ?>
                    <span class="badge-wcag-info num-tabular"><?= $paidTrx ?> transaksi</span>
                <?php endif; ?>
            </div>

            <div class="dash-huge-amount num-tabular" style="margin-top: 6px;"><?= \App\Core\Helper::rupiah($omzet) ?></div>
            <div class="bento-card-sub num-tabular">
                <?= $paidTrx ?> transaksi lunas &bull; Efisiensi kas <?= (int)($cashEfficiency ?? 100) ?>%
            </div>

            <div class="dash-kpi-meta-grid">
                <div class="dash-kpi-meta-item">
                    <span class="dash-kpi-meta-label">Laba bersih</span>
                    <span class="dash-kpi-meta-value" style="color: <?= $netProfit >= 0 ? '#0369A1' : '#B91C1C' ?>;"><?= \App\Core\Helper::rupiah($netProfit) ?></span>
                </div>
                <div class="dash-kpi-meta-item">
                    <span class="dash-kpi-meta-label">Biaya operasional</span>
                    <span class="dash-kpi-meta-value"><?= \App\Core\Helper::rupiah($expVal) ?></span>
                </div>
            </div>
        </div>

        <!-- Kartu 2: Antrean Produksi (Progres Segmen Nyata) -->
        <div class="bento-card">
            <div class="bento-card-head">
                <div>
                    <div class="bento-card-title">Antrean produksi aktif</div>
                    <div class="bento-card-sub">Distribusi cucian di lantai kerja saat ini</div>
                </div>
                <a href="<?= \App\Core\Helper::url('pesananaktif') ?>" class="bento-arrow-btn" title="Lihat Pesanan Aktif" aria-label="Lihat Pesanan">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 4px;">
                <span class="dash-huge-amount num-tabular"><?= $activeTotal ?></span>
                <span style="font-size: 0.8rem; color: #475569; font-weight: 500;">cucian sedang diproses</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px; margin-top: auto; padding-top: 8px;">
                <div class="dash-stage-track" role="img" aria-label="Proporsi antrean: <?= $cDiterima ?> diterima, <?= $cDicuci ?> dicuci, <?= $cDisetrika ?> disetrika">
                    <?php if ($activeTotal > 0): ?>
                        <?php if ($pctDiterima > 0): ?><span class="dash-stage-seg is-antrean" style="width: <?= $pctDiterima ?>%;"></span><?php endif; ?>
                        <?php if ($pctDicuci > 0): ?><span class="dash-stage-seg is-dicuci" style="width: <?= $pctDicuci ?>%;"></span><?php endif; ?>
                        <?php if ($pctDisetrika > 0): ?><span class="dash-stage-seg is-disetrika" style="width: <?= $pctDisetrika ?>%;"></span><?php endif; ?>
                    <?php endif; ?>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px; font-size: 0.75rem; color: #334155;">
                    <span class="num-tabular" style="display: inline-flex; align-items: center; gap: 5px;">
                        <span style="width: 7px; height: 7px; border-radius: 9999px; background: #64748B;"></span>
                        <?= $cDiterima ?> Antrean
                    </span>
                    <span class="num-tabular" style="display: inline-flex; align-items: center; gap: 5px;">
                        <span style="width: 7px; height: 7px; border-radius: 9999px; background: #0284C7;"></span>
                        <?= $cDicuci ?> Dicuci
                    </span>
                    <span class="num-tabular" style="display: inline-flex; align-items: center; gap: 5px;">
                        <span style="width: 7px; height: 7px; border-radius: 9999px; background: #D97706;"></span>
                        <?= $cDisetrika ?> Disetrika
                    </span>
                </div>
            </div>
        </div>

        <!-- Kartu 3: Rak Siap Ambil & Tindak Lanjut Kasir (Datar, Tanpa Nested Gradient Card) -->
        <div class="bento-card">
            <div class="bento-card-head">
                <div>
                    <div class="bento-card-title">Adi Laundry &bull; Karangploso</div>
                    <div class="bento-card-sub num-tabular"><?= $totalOrdersCount ?> total nota &bull; <?= $readyTotal ?> siap diambil</div>
                </div>
                <span class="badge-wcag-info num-tabular">
                    <?= !empty($hasPeriodPayment) ? ((int)$cashPercent . '% Tunai') : 'Kasir aktif' ?>
                </span>
            </div>

            <div style="font-size: 0.76rem; color: #334155; padding: 6px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px;">
                <span style="color: #475569;">Rak siap ambil:</span>
                <strong style="font-weight: 600; color: #0F172A;"><?= htmlspecialchars($readyRackList) ?></strong>
            </div>

<<<<<<< HEAD
            <div style="margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <div class="dash-action-stat" style="cursor: default;" title="Informasi jumlah cucian siap diambil">
                    <span style="font-size: 0.72rem; color: #475569; font-weight: 500;">Belum kabari WA</span>
                    <span class="num-tabular" style="font-size: 0.92rem; font-weight: 600; color: #0369A1;"><?= $unnotifiedWa ?> nota</span>
                </a>
                <div class="dash-action-stat is-danger" style="cursor: default;" title="Informasi jumlah pesanan belum lunas">
=======
                        <div style="margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <div class="dash-action-stat" style="cursor: default;" title="Informasi cucian siap diambil">
                    <span style="font-size: 0.72rem; color: #475569; font-weight: 500;">Belum kabari WA</span>
                    <span class="num-tabular" style="font-size: 0.92rem; font-weight: 600; color: #0369A1;"><?= (int)$unnotifiedWa ?> nota</span>
                </div>
                <div class="dash-action-stat is-danger" style="cursor: default;" title="Informasi pesanan belum lunas">
>>>>>>> 3a9153d
                    <span style="font-size: 0.72rem; color: #475569; font-weight: 500;">Belum lunas (<?= (int)$unpaidCount ?>)</span>
                    <span class="num-tabular" style="font-size: 0.92rem; font-weight: 600; color: #B91C1C;"><?= \App\Core\Helper::rupiah($unpaidTotal) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2: Grafik 14 Hari & Pesanan Terbaru -->
    <div class="dash-grid-row2">
        <!-- Kartu 4: Tren Pemasukan & Pengeluaran 14 Hari -->
        <div class="bento-card">
            <div class="bento-card-head" style="flex-wrap: wrap; align-items: flex-start; gap: 10px;">
                <div style="min-width: 220px; flex: 1 1 220px;">
                    <div class="bento-card-title">Tren pemasukan &amp; pengeluaran (14 hari)</div>
                    <div class="bento-card-sub">Perbandingan harian omset lunas dan belanja operasional</div>
                </div>
                <div class="period-pills-group" role="tablist" aria-label="Filter grafik 14 hari" id="dashChartFilterGroup" style="gap: 4px; padding: 3px; flex-wrap: wrap; margin-left: auto;">
                    <button type="button" class="period-pill-btn active" onclick="filterDashChart('semua', this)" style="height: 30px; padding: 0 12px; font-size: 0.74rem; border-radius: 8px;">Semua</button>
                    <button type="button" class="period-pill-btn" onclick="filterDashChart('masuk', this)" style="height: 30px; padding: 0 12px; font-size: 0.74rem; border-radius: 8px;">Masuk</button>
                    <button type="button" class="period-pill-btn" onclick="filterDashChart('keluar', this)" style="height: 30px; padding: 0 12px; font-size: 0.74rem; border-radius: 8px;">Keluar</button>
                </div>
            </div>

            <div style="display: flex; align-items: flex-end; justify-content: space-between; gap: 6px; height: 164px; padding-top: 16px; border-bottom: 1px solid #E2E8F0; overflow-x: auto; overflow-y: hidden;">
                <?php foreach ($chartData as $cd):
                    $omsetDay = (float)$cd['omset'];
                    $expDay   = (float)$cd['pengeluaran'];
                    $hOmset = ($omsetDay > 0 && $maxBarVal > 0) ? max(8, round(($omsetDay / $maxBarVal) * 124)) : 2;
                    $hExp   = ($expDay > 0 && $maxBarVal > 0) ? max(8, round(($expDay / $maxBarVal) * 124)) : 2;
                    $bgOmset = $omsetDay > 0 ? '#0369A1' : '#E2E8F0';
                    $bgExp   = $expDay > 0 ? '#94A3B8' : '#E2E8F0';
                ?>
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 6px; flex: 1; height: 100%; justify-content: flex-end;"
                         title="<?= htmlspecialchars($cd['label']) ?> — Pemasukan: <?= \App\Core\Helper::rupiah($omsetDay) ?>, Pengeluaran: <?= \App\Core\Helper::rupiah($expDay) ?>">
                        <div style="display: flex; gap: 3px; align-items: flex-end; height: 124px;">
                            <div style="width: 7px; height: <?= $hOmset ?>px; background: <?= $bgOmset ?>; border-radius: <?= $omsetDay > 0 ? '3px 3px 0 0' : '1px' ?>;" class="chart-bar-omset"></div>
                            <div style="width: 7px; height: <?= $hExp ?>px; background: <?= $bgExp ?>; border-radius: <?= $expDay > 0 ? '3px 3px 0 0' : '1px' ?>;" class="chart-bar-exp"></div>
                        </div>
                        <span class="num-tabular" style="font-size: 0.68rem; color: #475569; font-weight: 500; white-space: nowrap;"><?= htmlspecialchars(substr($cd['label'], 0, 2)) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 16px; margin-top: 8px; font-size: 0.74rem; color: #475569;">
                <span id="legend-omset" style="display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 8px; height: 8px; background: #0369A1; border-radius: 2px;"></span> Pemasukan
                </span>
                <span id="legend-exp" style="display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 8px; height: 8px; background: #94A3B8; border-radius: 2px;"></span> Pengeluaran
                </span>
            </div>
        </div>

        <!-- Kartu 5: Pesanan Terbaru -->
        <div class="bento-card">
            <div class="bento-card-head">
                <div>
                    <div class="bento-card-title">Pesanan terbaru</div>
                    <div class="bento-card-sub">4 transaksi terakhir yang dicatat kasir</div>
                </div>
                <a href="<?= \App\Core\Helper::url('pesanan') ?>" class="bento-arrow-btn" title="Lihat Seluruh Pesanan" aria-label="Lihat Pesanan">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0; margin-top: 4px;">
                <?php if (empty($recentOrders)): ?>
                    <div style="text-align: center; padding: 28px 16px; color: #475569; font-size: 0.82rem;">
                        Belum ada pesanan yang tercatat.
                    </div>
                <?php else: ?>
                    <?php foreach ($recentOrders as $idx => $order):
                        $stRaw = $order['status_cucian'] ?? 'Antrean';
                        $stSlug = strtolower($stRaw);
                        $stStyle = 'background:#F1F5F9;color:#334155;border:1px solid #CBD5E1;';
                        if ($stSlug === 'antrean') $stStyle = 'background:#F0F9FF;color:#0369A1;border:1px solid #BAE6FD;';
                        elseif ($stSlug === 'dicuci') $stStyle = 'background:#E0F2FE;color:#075985;border:1px solid #7DD3FC;';
                        elseif ($stSlug === 'disetrika') $stStyle = 'background:#FFFBEB;color:#92400E;border:1px solid #FDE68A;';
                        elseif ($stSlug === 'siap diambil') $stStyle = 'background:#ECFDF5;color:#047857;border:1px solid #A7F3D0;';
                        elseif ($stSlug === 'selesai' || $stSlug === 'sudah diambil') $stStyle = 'background:#F0FDF4;color:#166534;border:1px solid #BBF7D0;';
                    ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 4px; <?= $idx < count($recentOrders) - 1 ? 'border-bottom: 1px solid #F1F5F9;' : '' ?>">
                            <div style="min-width: 0; flex: 1;">
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span class="num-tabular" style="font-size: 0.74rem; font-weight: 600; color: #0369A1;"><?= htmlspecialchars($order['id_pesanan'] ?? $order['no_nota'] ?? '') ?></span>
                                    <span style="font-size: 0.84rem; font-weight: 600; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= htmlspecialchars($order['nama_pelanggan'] ?? 'Pelanggan') ?>
                                    </span>
                                </div>
                                <div style="font-size: 0.74rem; color: #475569; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars($order['daftar_layanan'] ?? $order['nama_layanan'] ?? 'Cuci Komplit') ?>
                                </div>
                            </div>
                            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px; flex-shrink: 0;">
                                <span style="font-size: 0.7rem; font-weight: 600; padding: 2px 8px; border-radius: 9999px; <?= $stStyle ?>">
                                    <?= htmlspecialchars($stRaw) ?>
                                </span>
                                <span class="num-tabular" style="font-size: 0.82rem; font-weight: 600; color: #0F172A;">
                                    <?= \App\Core\Helper::rupiah($order['total_harga']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function filterDashChart(mode, btn) {
    const group = document.getElementById('dashChartFilterGroup');
    if (group) {
        group.querySelectorAll('.period-pill-btn').forEach(b => b.classList.remove('active'));
    }
    if (btn) btn.classList.add('active');

    const showOmset = (mode === 'semua' || mode === 'masuk');
    const showExp = (mode === 'semua' || mode === 'keluar');

    document.querySelectorAll('.chart-bar-omset').forEach(el => {
        el.style.display = showOmset ? 'block' : 'none';
        el.style.width = (mode === 'masuk') ? '12px' : '7px';
    });
    document.querySelectorAll('.chart-bar-exp').forEach(el => {
        el.style.display = showExp ? 'block' : 'none';
        el.style.width = (mode === 'keluar') ? '12px' : '7px';
    });

    const legOmset = document.getElementById('legend-omset');
    const legExp = document.getElementById('legend-exp');
    if (legOmset) legOmset.style.opacity = showOmset ? '1' : '0.35';
    if (legExp) legExp.style.opacity = showExp ? '1' : '0.35';
}
</script>
