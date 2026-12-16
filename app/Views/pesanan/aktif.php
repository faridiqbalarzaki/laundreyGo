<?php
/**
 * Halaman khusus Admin — Monitoring Pesanan Aktif.
 * Data ditarik langsung dari source yang sama dengan lantai produksi petugas
 * (Pesanan::getAntreanProduksi), bersifat read-only.
 */
$stageGroups = [
    ['key' => 'Antrean',   'label' => 'Menunggu Dicuci', 'rows' => $listAntrean,   'color' => '#64748B'],
    ['key' => 'Dicuci',    'label' => 'Sedang Dicuci',   'rows' => $listDicuci,    'color' => '#0284C7'],
    ['key' => 'Disetrika', 'label' => 'Disetrika / Packing', 'rows' => $listDisetrika, 'color' => '#D97706'],
];
?>
<div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 16px;">

    <!-- Header -->
    <div class="dash-control-bar">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div>
                <div class="bento-card-title" style="font-size: 1rem;">Pesanan Aktif</div>
                <div class="bento-card-sub">Cucian yang sedang berjalan di lantai produksi — data langsung dari petugas</div>
            </div>
            <span class="badge-wcag-info num-tabular"><?= (int)$totalAktif ?> pesanan aktif</span>
        </div>
    </div>

    <!-- Kartu ringkasan per tahap -->
    <div class="dash-grid-row1" style="grid-template-columns: repeat(3, 1fr);">
        <?php foreach ($stageGroups as $g): ?>
            <div class="bento-card">
                <div class="bento-card-head">
                    <span class="bento-card-title"><?= htmlspecialchars($g['label']) ?></span>
                    <span class="num-tabular" style="display:inline-flex;align-items:center;gap:6px;font-size:0.78rem;color:#475569;">
                        <span style="width:8px;height:8px;border-radius:9999px;background:<?= $g['color'] ?>;"></span>
                        <?= count($g['rows']) ?>
                    </span>
                </div>
                <div class="dash-huge-amount num-tabular"><?= count($g['rows']) ?></div>
                <div class="bento-card-sub"><?= $g['key'] === 'Antrean' ? 'Belum mulai proses' : ($g['key'] === 'Dicuci' ? 'Sedang di mesin cuci' : 'Setrika uap & packing') ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Daftar per tahap -->
    <?php foreach ($stageGroups as $g): ?>
        <div class="bento-card" style="gap: 10px;">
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
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:0.78rem;min-width:760px;">
                        <thead>
                            <tr style="text-align:left;color:#475569;border-bottom:1px solid #E2E8F0;">
                                <th style="padding:8px 6px;">No. Nota</th>
                                <th style="padding:8px 6px;">Pelanggan</th>
                                <th style="padding:8px 6px;">Layanan</th>
                                <th style="padding:8px 6px;">Status</th>
                                <th style="padding:8px 6px;">SLA</th>
                                <th style="padding:8px 6px;">Rak</th>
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
                                <tr style="border-bottom:1px solid #F1F5F9;color:#0F172A;">
                                    <td class="num-tabular" style="padding:9px 6px;font-weight:600;">
                                        <?= htmlspecialchars($row['id_pesanan']) ?>
                                        <?php if ($isKilat): ?> <span class="badge-wcag-warn" style="font-size:0.66rem;">Kilat</span><?php endif; ?>
                                    </td>
                                    <td style="padding:9px 6px;">
                                        <?= htmlspecialchars($row['nama_pelanggan']) ?>
                                        <div style="font-size:0.7rem;color:#475569;"><?= htmlspecialchars($row['no_telepon']) ?></div>
                                    </td>
                                    <td style="padding:9px 6px;">
                                        <?= htmlspecialchars($row['daftar_layanan'] ?? $row['nama_layanan'] ?? '-') ?>
                                        <div style="font-size:0.7rem;color:#475569;" class="num-tabular">
                                            <?= htmlspecialchars((string)($row['total_berat'] ?? '')) ?> <?= htmlspecialchars($row['satuan'] ?? '') ?>
                                        </div>
                                    </td>
                                    <td style="padding:9px 6px;"><span class="badge-wcag-info"><?= htmlspecialchars($row['status_cucian']) ?></span></td>
                                    <td style="padding:9px 6px;"><span class="<?= htmlspecialchars($badge) ?> num-tabular"><?= htmlspecialchars($slaText) ?></span></td>
                                    <td class="num-tabular" style="padding:9px 6px;"><?= htmlspecialchars($row['lokasi_rak'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
