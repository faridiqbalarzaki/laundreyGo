<?php
/**
 * Halaman khusus Admin — Monitoring Pesanan Aktif.
 * Data ditarik dari source yang sama dengan lantai produksi petugas
 * (Pesanan::getAntreanProduksi) dan dipecah per item sesuai status_item,
 * sehingga jumlah tiap tahap sama dengan kartu produksi petugas.
 */
$stageGroups = [
    ['key' => 'Antrean',   'label' => 'Menunggu Dicuci', 'rows' => $listAntrean,   'color' => '#64748B'],
    ['key' => 'Dicuci',    'label' => 'Sedang Dicuci',   'rows' => $listDicuci,    'color' => '#0284C7'],
    ['key' => 'Disetrika', 'label' => 'Disetrika / Packing', 'rows' => $listDisetrika, 'color' => '#D97706'],
    ['key' => 'Siap Diambil', 'label' => 'Siap Diambil', 'rows' => $listSiapDiambil, 'color' => '#10B981'],
];
?>
<div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 16px;">

    <!-- Kartu ringkasan per tahap -->
    <div class="dash-grid-row1 aktif-stage-grid">
        <?php foreach ($stageGroups as $g): ?>
            <div class="bento-card" style="padding: 12px;">
                <div class="bento-card-head">
                    <span class="bento-card-title"><?= htmlspecialchars($g['label']) ?></span>
                    <span class="num-tabular" style="display:inline-flex;align-items:center;gap:6px;font-size:0.78rem;color:#475569;">
                        <span style="width:8px;height:8px;border-radius:9999px;background:<?= $g['color'] ?>;"></span>
                        <?= count($g['rows']) ?>
                    </span>
                </div>
                <div class="dash-huge-amount num-tabular"><?= count($g['rows']) ?></div>
                <div class="bento-card-sub"><?= $g['key'] === 'Antrean' ? 'Belum mulai proses' : ($g['key'] === 'Dicuci' ? 'Sedang di mesin cuci' : ($g['key'] === 'Disetrika' ? 'Setrika uap & packing' : 'Selesai & menunggu diambil')) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Daftar per tahap -->
    <?php foreach ($stageGroups as $g): ?>
        <div class="bento-card" style="padding: 12px; gap: 10px;">
            <div class="bento-card-head">
                <div>
                    <span class="bento-card-title" style="display:inline-flex;align-items:center;gap:7px;">
                        <span style="width:8px;height:8px;border-radius:9999px;background:<?= $g['color'] ?>;"></span>
                        <?= htmlspecialchars($g['label']) ?>
                    </span>
                    <div class="bento-card-sub">Pesanan pada tahap <?= htmlspecialchars($g['key']) ?></div>
                </div>
                <span class="badge-wcag-info num-tabular"><?= count($g['rows']) ?> nota</span>
            </div>

            <?php if (empty($g['rows'])): ?>
                <div style="text-align:center;padding:22px;color:#475569;font-size:0.8rem;border:1px dashed #CBD5E1;border-radius:12px;">
                    Tidak ada pesanan pada tahap ini.
                </div>
            <?php else: ?>
                <div class="orders-table-scroll">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>SLA</th>
                                <th>Rak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($g['rows'] as $row): ?>
                                <?php
                                    $sla = $row['sla'] ?? [];
                                    $badge = $sla['badge_class'] ?? 'badge-neutral';
                                    $slaText = $sla['text'] ?? '-';
                                    $isKilat = \App\Core\Helper::isTrue($row['is_kilat'] ?? false);
                                ?>
                                <tr>
                                    <td class="num-tabular">
                                        <div style="font-weight:600;"><?= htmlspecialchars($row['id_pesanan']) ?></div>
                                        <?php if ($isKilat): ?> <span class="badge-wcag-warn" style="font-size:0.66rem;">Kilat</span><?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                                        <div style="font-size:0.7rem;color:#475569;"><?= htmlspecialchars($row['no_telepon']) ?></div>
                                    </td>
                                    <td>
                                        <div style="font-size:0.8rem;"><?= htmlspecialchars($row['nama_layanan'] ?? $row['daftar_layanan'] ?? '-') ?></div>
                                        <div style="font-size:0.7rem;color:#475569;" class="num-tabular">
                                            <?= htmlspecialchars(rtrim(rtrim(number_format((float)($row['total_berat'] ?? 0), 2, '.', ''), '0'), '.')) ?> <?= htmlspecialchars($row['satuan'] ?? '') ?>
                                        </div>
                                    </td>
                                    <td><span class="<?= htmlspecialchars($badge) ?> num-tabular"><?= htmlspecialchars($slaText) ?></span></td>
                                    <td class="num-tabular" style="font-weight:500;"><?= htmlspecialchars($row['lokasi_rak'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
