<?php
use App\Core\ServiceIcon;

$iconCatalog = ServiceIcon::clientCatalog();
?>
<?php if (\App\Core\Auth::isKasir()): ?>
    <!-- TAMPILAN KATALOG RESMI TARIF LAYANAN KHUSUS KASIR -->
    <div class="page-sheet-container is-orders-page" style="display: flex; flex-direction: column; gap: 14px;">
        <div class="selesai-header-bar">
            <div class="selesai-title-group">
                <h2 class="selesai-page-title">Tarif Layanan</h2>
                <span class="selesai-sub-pill">Katalog Resmi</span>
            </div>
            <?php include __DIR__ . '/../layouts/kasir_header_actions.php'; ?>
        </div>
        <div class="modern-table-card orders-table-card">
            <div class="orders-table-scroll">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Estimasi</th>
                            <th>Rentang Tarif</th>
                            <th>Alur Pengerjaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($layanan as $srv):
                            $kat = $srv['nama_kategori'] ?? 'Kiloan';
                            $catBadgeClass = 'is-info';
                            if (stripos($kat, 'Express') !== false || stripos($kat, 'Kilat') !== false || stripos($srv['nama_layanan'], 'Kilat') !== false) {
                                $catBadgeClass = 'is-warn';
                            } elseif (stripos($kat, 'Satuan') !== false || in_array(strtolower($srv['satuan'] ?? 'kg'), ['pcs', 'pasang', 'm2'], true)) {
                                $catBadgeClass = 'is-success';
                            }

                            $satuanRaw = $srv['satuan'] ?? 'kg';
                            $satuanLabel = ServiceIcon::formatUnit($satuanRaw);
                            $estHours = (int)($srv['estimasi_waktu'] ?? 24);
                            $estText = $estHours < 24 ? "{$estHours} jam" : (ceil($estHours / 24) . " hari");
                            $iconMeta = ServiceIcon::meta($srv['nama_layanan'], $srv['ikon'] ?? null, $satuanRaw, $kat);
                            $wf = ServiceIcon::workflow($srv['nama_layanan'], $kat, $satuanRaw, $srv['alur_pengerjaan'] ?? null);
                        ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span style="width: 34px; height: 34px; border-radius: 10px; background: <?= $iconMeta['bg'] ?>; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                                            <img src="<?= htmlspecialchars($iconMeta['url']) ?>" alt="<?= htmlspecialchars($srv['nama_layanan']) ?>" width="19" height="19" style="display: block;">
                                        </span>
                                        <strong style="color: var(--ink); font-size: 0.86rem;"><?= htmlspecialchars($srv['nama_layanan']) ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="semantic-pill <?= $catBadgeClass ?>" style="font-weight: 700; font-size: 0.72rem;">
                                        <?= htmlspecialchars($kat) ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 0.77rem; font-weight: 600; color: var(--ink-secondary); background: var(--surface-subtle); padding: 2px 8px; border-radius: var(--radius-pill); white-space: nowrap;">
                                        per <?= htmlspecialchars($satuanLabel) ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.76rem; font-weight: 600; color: #0369A1; white-space: nowrap;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <span><?= htmlspecialchars($estText) ?></span>
                                    </span>
                                </td>
                                <td>
                                    <span class="num-tabular" style="font-weight: 800; font-size: 0.84rem; color: var(--ink); white-space: nowrap;">
                                        <?= \App\Core\Helper::rupiah($srv['harga']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.73rem; font-weight: 600; color: var(--ink-muted); background: var(--surface-subtle); padding: 3px 8px; border-radius: 6px; white-space: nowrap;">
                                        <?= htmlspecialchars($wf['label']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- TAMPILAN ADMIN/OWNER (Grid Kartu + Edit Harga + Toggle + Hapus Aman) -->
    <div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 14px;">
        <!-- Toolbar Header Admin -->
        <div class="orders-inline-toolbar" style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span class="dash-card-title" style="font-size: 0.98rem; font-weight: 600; color: #0F172A;">Katalog Layanan &amp; Tarif Gerai</span>
                <span class="badge-wcag-info num-tabular">
                    <?= count($layanan) ?> layanan terdaftar
                </span>
            </div>
            <div class="toolbar-end">
                <button type="button" class="btn-solid-primary" onclick="openAddLayananModal()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Tambah Layanan Baru</span>
                </button>
            </div>
        </div>

        <div class="service-admin-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px;">
            <?php foreach ($layanan as $srv):
                $isActive = ($srv['status_aktif'] == 1);
                $satuanRaw = $srv['satuan'] ?? 'kg';
                $satuanLabel = ServiceIcon::formatUnit($satuanRaw);
                $kat = $srv['nama_kategori'] ?? 'Kiloan';
                $usedCount = (int)($srv['used_count'] ?? 0);
                $iconMeta = ServiceIcon::meta($srv['nama_layanan'], $srv['ikon'] ?? null, $satuanRaw, $kat);
                $wf = ServiceIcon::workflow($srv['nama_layanan'], $kat, $satuanRaw, $srv['alur_pengerjaan'] ?? null);

                $srvPayload = $srv;
                $srvPayload['harga'] = (int)round((float)$srv['harga']);
                $srvPayload['ikon'] = $iconMeta['key'];
                $srvPayload['alur_pengerjaan'] = $wf['mode'];
            ?>
                <div class="service-admin-card" style="background: var(--surface); border: 1px solid var(--line); border-radius: 16px; padding: 18px 20px; box-shadow: var(--shadow-border); display: flex; flex-direction: column; gap: 8px; <?= $isActive ? '' : 'opacity: 0.65;' ?>">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">Per <?= htmlspecialchars($satuanLabel) ?> &bull; <?= htmlspecialchars($wf['label']) ?></span>
                        <span class="semantic-pill <?= $isActive ? 'is-success' : 'is-danger' ?>" style="font-size: 0.7rem; padding: 2px 8px; border-radius: 9999px;">
                            &bull; <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; margin: 4px 0 2px;">
                        <span style="width: 36px; height: 36px; border-radius: 10px; background: <?= $iconMeta['bg'] ?>; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <img src="<?= htmlspecialchars($iconMeta['url']) ?>" alt="<?= htmlspecialchars($srv['nama_layanan']) ?>" width="20" height="20" style="display: block;">
                        </span>
                        <div style="font-size: 0.96rem; font-weight: 600; color: #0F172A; line-height: 1.25;">
                            <?= htmlspecialchars($srv['nama_layanan']) ?>
                        </div>
                    </div>

                    <div class="service-admin-price num-tabular" style="font-size: 1.48rem; font-weight: 700; color: #0F172A; letter-spacing: -0.02em;">
                        <?= \App\Core\Helper::rupiah($srv['harga']) ?><span style="font-size: 0.82rem; font-weight: 500; color: #475569;">/<?= htmlspecialchars($satuanLabel) ?></span>
                    </div>

                    <div style="font-size: 0.78rem; color: #475569; display: flex; justify-content: space-between; align-items: center;">
                        <span>Estimasi selesai: <?= (int)$srv['estimasi_waktu'] ?> Jam</span>
                        <span style="font-size: 0.73rem; color: #475569;"><?= $usedCount ?> transaksi</span>
                    </div>

                    <div style="display: flex; gap: 6px; margin-top: auto; padding-top: 10px; align-items: center;">
                        <button type="button" class="btn btn-secondary orders-action-btn" style="flex: 1; height: 32px; min-height: 32px; font-size: 0.75rem;"
                                onclick="editLayanan(<?= htmlspecialchars(json_encode($srvPayload, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>)">
                            Ubah Harga
                        </button>
                        <form action="<?= \App\Core\Helper::url('layanan', ['action' => 'toggle']) ?>" method="POST" style="flex: 1;">
                            <input type="hidden" name="id_layanan" value="<?= htmlspecialchars($srv['id_layanan']) ?>">
                            <button type="submit" class="btn btn-secondary orders-action-btn" style="width: 100%; height: 32px; min-height: 32px; font-size: 0.75rem;">
                                <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </button>
                        </form>
                        <?php if ($usedCount === 0): ?>
                            <form action="<?= \App\Core\Helper::url('layanan', ['action' => 'delete']) ?>" method="POST" style="flex-shrink: 0;"
                                data-confirm="true"
                                data-confirm-title="Hapus Layanan Permanen?"
                                data-confirm-message="Layanan ini belum pernah digunakan dalam transaksi sehingga aman dihapus permanen dari katalog."
                                data-confirm-badge="<?= htmlspecialchars($srv['nama_layanan']) ?> &bull; <?= \App\Core\Helper::rupiah($srv['harga']) ?>/<?= htmlspecialchars($satuanLabel) ?>"
                                data-confirm-btn="Ya, Hapus Layanan"
                                data-confirm-type="danger">
                                <input type="hidden" name="id_layanan" value="<?= htmlspecialchars($srv['id_layanan']) ?>">
                                <button type="submit" class="btn btn-secondary orders-action-btn" title="Hapus layanan permanen" aria-label="Hapus layanan <?= htmlspecialchars($srv['nama_layanan']) ?>"
                                    style="width: 32px; height: 32px; min-height: 32px; padding: 0; color: #DC2626; border-color: #FECACA; background: #FEF2F2;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        <?php else: ?>
                            <button type="button" class="btn btn-secondary orders-action-btn" disabled
                                title="Sudah tercatat di <?= $usedCount ?> riwayat transaksi. Gunakan Nonaktifkan agar arsip nota tetap utuh."
                                aria-label="Tidak dapat dihapus karena memiliki riwayat transaksi"
                                style="width: 32px; height: 32px; min-height: 32px; padding: 0; color: #94A3B8; border-color: #E2E8F0; background: #F8FAFC; opacity: 0.65; cursor: not-allowed;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Kartu Metode Pembayaran -->
            <div class="service-admin-card" style="background: var(--surface); border: 1px solid var(--line); border-radius: 16px; padding: 18px 20px; box-shadow: var(--shadow-border); display: flex; flex-direction: column; gap: 8px;">
                <div style="font-size: 1rem; font-weight: 800; color: var(--ink); margin-bottom: 4px;">Metode Pembayaran</div>
                <div style="display: flex; flex-direction: column;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--line);">
                        <span style="font-size: 0.82rem; color: var(--ink); font-weight: 600;">Tunai (Cash)</span>
                        <span class="semantic-pill is-success" style="font-size: 0.68rem; padding: 2px 7px; border-radius: 9999px;">Aktif</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--line);">
                        <span style="font-size: 0.82rem; color: var(--ink); font-weight: 600;">QRIS / E-Wallet</span>
                        <span class="semantic-pill is-success" style="font-size: 0.68rem; padding: 2px 7px; border-radius: 9999px;">Aktif</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--line);">
                        <span style="font-size: 0.82rem; color: var(--ink); font-weight: 600;">Transfer Bank (BCA/BRI/Mandiri)</span>
                        <span class="semantic-pill is-success" style="font-size: 0.68rem; padding: 2px 7px; border-radius: 9999px;">Aktif</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                        <span style="font-size: 0.82rem; color: var(--ink); font-weight: 600;">Bayar Nanti (Saat Pengambilan)</span>
                        <span class="semantic-pill is-success" style="font-size: 0.68rem; padding: 2px 7px; border-radius: 9999px;">Aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH & EDIT LAYANAN -->
    <div id="layananModal" onclick="if (event.target === this) closeLayananModal();" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #ffffff; width: 100%; max-width: 500px; max-height: 92vh; overflow-y: auto; border-radius: 18px; box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.2); border: 1px solid #e2e8f0; animation: modalPop 0.18s cubic-bezier(0.16, 1, 0.3, 1);">
            <div style="padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span id="modalLayananIconWrap" style="width: 32px; height: 32px; border-radius: 9px; background: rgba(2, 132, 199, 0.10); display: flex; align-items: center; justify-content: center;">
                        <img id="modalLayananIconImg" src="<?= htmlspecialchars(ServiceIcon::assetUrl('cuci-setrika')) ?>" alt="Ikon Layanan" width="18" height="18" style="display: block;">
                    </span>
                    <strong id="modalLayananTitle" style="font-size: 0.98rem; font-weight: 700; color: #0f172a;">Tambah Layanan Baru</strong>
                </div>
                <button type="button" onclick="closeLayananModal()" style="border: none; background: #f1f5f9; color: #64748b; width: 28px; height: 28px; border-radius: 8px; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center;">&times;</button>
            </div>
            <form id="layananModalForm" action="<?= \App\Core\Helper::url('layanan', ['action' => 'store']) ?>" method="POST" style="padding: 18px 22px; display: flex; flex-direction: column; gap: 13px;">
                <input type="hidden" name="id_layanan" id="inputLayananId" value="">
                <input type="hidden" name="ikon" id="inputIkonLayanan" value="auto">

                <div>
                    <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 5px;">Nama Layanan <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="nama_layanan" id="inputNamaLayanan" required minlength="2" maxlength="100" placeholder="Contoh: Cuci Karpet, Cuci Sepatu, Bed Cover" class="form-control" oninput="handleLayananNameOrUnitChange()" style="width: 100%; height: 38px; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 12px; font-size: 0.85rem;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 5px;">Kategori <span style="color: #ef4444;">*</span></label>
                        <select name="id_kategori" id="selectKategoriLayanan" required class="form-control" onchange="handleLayananNameOrUnitChange()" style="width: 100%; height: 38px; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 10px; font-size: 0.85rem;">
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= htmlspecialchars($k['id_kategori']) ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 5px;">Satuan Hitung <span style="color: #ef4444;">*</span></label>
                        <select name="satuan" id="selectSatuanLayanan" required class="form-control" onchange="handleLayananNameOrUnitChange()" style="width: 100%; height: 38px; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 10px; font-size: 0.85rem;">
                            <option value="kg">kg (Kilogram)</option>
                            <option value="pcs">pcs (Satuan/Item)</option>
                            <option value="pasang">pasang (Sepatu/Sandal)</option>
                            <option value="m2">m² (Karpet/Gorden)</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div>
                        <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 5px;">Tarif / Harga (Rp) <span style="color: #ef4444;">*</span></label>
                        <input type="number" name="harga" id="inputHargaLayanan" required min="100" max="10000000" step="100" inputmode="numeric" placeholder="7000" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'')" style="width: 100%; height: 38px; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 12px; font-size: 0.85rem;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 5px;">Estimasi Selesai (Jam) <span style="color: #ef4444;">*</span></label>
                        <input type="number" name="estimasi_waktu" id="inputEstimasiLayanan" required min="1" max="720" inputmode="numeric" placeholder="24" class="form-control" style="width: 100%; height: 38px; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 12px; font-size: 0.85rem;">
                    </div>
                </div>

                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px;">
                        <label for="selectAlurLayanan" style="font-size: 0.78rem; font-weight: 700; color: #334155;">Alur Pengerjaan Petugas <span style="color: #ef4444;">*</span></label>
                        <span id="alurAutoHint" style="font-size: 0.71rem; color: #0369A1; font-weight: 500;">(Otomatis, bebas diubah)</span>
                    </div>
                    <select name="alur_pengerjaan" id="selectAlurLayanan" required class="form-control" onchange="handleManualAlurChange()" style="width: 100%; height: 38px; min-height: 38px; border: 1px solid #cbd5e1; border-radius: 9px; padding: 0 10px; font-size: 0.84rem;">
                        <option value="wash_iron">Cuci → Setrika (Antrean → Dicuci → Disetrika → Rak)</option>
                        <option value="wash_only">Cuci Saja (Antrean → Dicuci → Langsung Rak)</option>
                        <option value="iron_only">Setrika Saja (Antrean → Disetrika → Langsung Rak)</option>
                    </select>
                </div>

                <!-- Pilihan Logo Aset Layanan (Otomatis sesuai nama + bisa pilih manual) -->
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <label style="font-size: 0.78rem; font-weight: 700; color: #334155;">Logo Layanan <span id="iconAutoHint" style="font-weight: 500; color: #0284C7;">(Otomatis sesuai nama)</span></label>
                        <button type="button" id="btnResetIconAuto" onclick="resetIconToAuto()" style="border: none; background: transparent; color: #0284C7; font-size: 0.72rem; font-weight: 700; cursor: pointer; display: none;">Gunakan Otomatis</button>
                    </div>
                    <div id="serviceIconPickerGrid" style="display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px;">
                        <?php foreach ($iconCatalog as $key => $meta): ?>
                            <button type="button" class="srv-icon-opt" data-icon-key="<?= htmlspecialchars($key) ?>" title="<?= htmlspecialchars($meta['label']) ?>"
                                onclick="selectManualServiceIcon('<?= htmlspecialchars($key) ?>')"
                                style="height: 38px; border-radius: 10px; border: 1.5px solid #E2E8F0; background: #FFFFFF; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: background-color 140ms ease, border-color 140ms ease;">
                                <img src="<?= htmlspecialchars($meta['url']) ?>" alt="<?= htmlspecialchars($meta['label']) ?>" width="18" height="18" style="display: block;">
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="statusAktifWrap" style="display: flex; align-items: center; gap: 8px; padding-top: 2px;">
                    <input type="checkbox" name="status_aktif" id="checkStatusAktif" value="1" checked style="width: 16px; height: 16px; accent-color: #0369A1;">
                    <label for="checkStatusAktif" style="font-size: 0.8rem; font-weight: 600; color: #334155; cursor: pointer;">Layanan Aktif (Bisa dipilih di Kasir POS)</label>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 6px;">
                    <button type="button" onclick="closeLayananModal()" class="btn-outline-neutral" style="flex: 1; height: 38px;">Batal</button>
                    <button type="submit" id="btnSubmitLayanan" class="btn-solid-primary" style="flex: 1; height: 38px;">Simpan Tarif</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    const SERVICE_ICON_CATALOG = <?= json_encode($iconCatalog, JSON_UNESCAPED_UNICODE) ?>;
    let isManualIconSelected = false;
    let isManualAlurSelected = false;

    function detectServiceWorkflowMode(name, satuan, kategoriText) {
        const n = String(name || '').toLowerCase().trim();
        const u = String(satuan || 'kg').toLowerCase().trim();
        const k = String(kategoriText || '').toLowerCase().trim();
        const hasSetrika = n.includes('setrika');
        const hasCuci = n.includes('cuci');
        const isKilat = n.includes('kilat') || n.includes('express') || n.includes('ekspres') || k.includes('express');

        if (hasSetrika && !hasCuci) return 'iron_only';
        if ((hasCuci && hasSetrika) || (isKilat && !hasSetrika && u !== 'pasang' && u !== 'm2')) return 'wash_iron';
        if (u === 'pasang' || u === 'm2') return 'wash_only';

        const noIronKws = ['kering saja', 'cuci saja', 'sepatu', 'sandal', 'karpet', 'permadani', 'sajadah', 'bed cover', 'bedcover', 'selimut', 'handuk', 'tas', 'ransel', 'koper', 'boneka', 'bantal', 'guling', 'helm', 'stroller', 'sofa', 'kasur'];
        if (noIronKws.some(kw => n.includes(kw))) return 'wash_only';
        return 'wash_iron';
    }

    function handleManualAlurChange() {
        isManualAlurSelected = true;
        const hint = document.getElementById('alurAutoHint');
        if (hint) hint.textContent = '(Dipilih manual)';
    }

    function detectServiceIconKey(name, satuan, kategoriText) {
        const n = String(name || '').toLowerCase().trim();
        const u = String(satuan || 'kg').toLowerCase().trim();
        const k = String(kategoriText || '').toLowerCase().trim();

        const specificOrder = ['karpet', 'gorden', 'sepatu', 'bed-cover', 'selimut', 'jas', 'jaket', 'tas', 'boneka'];
        for (const key of specificOrder) {
            const kws = (SERVICE_ICON_CATALOG[key] && SERVICE_ICON_CATALOG[key].keywords) || [];
            if (kws.some(kw => n.includes(kw))) return key;
        }
        if (n.includes('kilat') || n.includes('express') || n.includes('ekspres') || k.includes('express')) {
            if (n.includes('setrika') && !n.includes('cuci')) return 'setrika';
            return 'kilat';
        }
        const hasSetrika = n.includes('setrika');
        const hasCuci = n.includes('cuci') || n.includes('wash') || n.includes('laundry');
        if (hasSetrika && !hasCuci) return 'setrika';
        if (n.includes('kering saja') || (hasCuci && !hasSetrika && (u === 'kg' || u === ''))) return 'cuci-kering';
        if (hasCuci && hasSetrika) return 'cuci-setrika';
        if (u === 'pasang') return 'sepatu';
        if (u === 'm2') return 'karpet';
        if (u === 'pcs' || k.includes('satuan')) return 'satuan';
        return 'cuci-setrika';
    }

    function applyIconSelectionUI(iconKey, isManual) {
        const entry = SERVICE_ICON_CATALOG[iconKey] || SERVICE_ICON_CATALOG['cuci-setrika'];
        const img = document.getElementById('modalLayananIconImg');
        const wrap = document.getElementById('modalLayananIconWrap');
        const hiddenInput = document.getElementById('inputIkonLayanan');
        const hint = document.getElementById('iconAutoHint');
        const resetBtn = document.getElementById('btnResetIconAuto');

        if (img && entry) img.src = entry.url;
        if (wrap && entry) wrap.style.background = entry.bg;
        if (hiddenInput) hiddenInput.value = iconKey;
        if (hint) hint.textContent = isManual ? `(Dipilih: ${entry.label})` : `(Otomatis: ${entry.label})`;
        if (resetBtn) resetBtn.style.display = isManual ? 'inline-block' : 'none';

        document.querySelectorAll('#serviceIconPickerGrid .srv-icon-opt').forEach(btn => {
            const active = btn.getAttribute('data-icon-key') === iconKey;
            btn.style.borderColor = active ? '#0284C7' : '#E2E8F0';
            btn.style.background = active ? '#F0F9FF' : '#FFFFFF';
            btn.style.boxShadow = active ? '0 0 0 2px rgba(2, 132, 199, 0.18)' : 'none';
        });
    }

    function handleLayananNameOrUnitChange() {
        const name = document.getElementById('inputNamaLayanan')?.value || '';
        const satuan = document.getElementById('selectSatuanLayanan')?.value || 'kg';
        const katSel = document.getElementById('selectKategoriLayanan');
        const katText = katSel && katSel.selectedOptions[0] ? katSel.selectedOptions[0].textContent : '';

        if (!isManualIconSelected) {
            const key = detectServiceIconKey(name, satuan, katText);
            applyIconSelectionUI(key, false);
        }
        if (!isManualAlurSelected) {
            const alurSel = document.getElementById('selectAlurLayanan');
            const alurHint = document.getElementById('alurAutoHint');
            if (alurSel) alurSel.value = detectServiceWorkflowMode(name, satuan, katText);
            if (alurHint) alurHint.textContent = '(Otomatis, bebas diubah)';
        }
    }

    function selectManualServiceIcon(key) {
        isManualIconSelected = true;
        applyIconSelectionUI(key, true);
    }

    function resetIconToAuto() {
        isManualIconSelected = false;
        handleLayananNameOrUnitChange();
    }

    function openAddLayananModal() {
        const modal = document.getElementById('layananModal');
        const form = document.getElementById('layananModalForm');
        const title = document.getElementById('modalLayananTitle');
        const btn = document.getElementById('btnSubmitLayanan');
        if (!modal || !form) return;

        title.textContent = 'Tambah Layanan Baru';
        btn.textContent = 'Simpan Layanan';
        btn.disabled = false;
        form.dataset.submitting = '0';
        form.action = 'index.php?page=layanan&action=store';

        document.getElementById('inputLayananId').value = '';
        document.getElementById('inputNamaLayanan').value = '';
        document.getElementById('inputHargaLayanan').value = '';
        document.getElementById('inputEstimasiLayanan').value = '24';
        document.getElementById('selectSatuanLayanan').value = 'kg';
        document.getElementById('checkStatusAktif').checked = true;

        isManualIconSelected = false;
        isManualAlurSelected = false;
        handleLayananNameOrUnitChange();

        modal.style.display = 'flex';
        setTimeout(() => document.getElementById('inputNamaLayanan')?.focus(), 50);
    }

    function editLayanan(data) {
        if (!data) return;
        const modal = document.getElementById('layananModal');
        const form = document.getElementById('layananModalForm');
        const title = document.getElementById('modalLayananTitle');
        const btn = document.getElementById('btnSubmitLayanan');
        if (!modal || !form) return;

        title.textContent = 'Ubah Tarif & Spesifikasi';
        btn.textContent = 'Perbarui Tarif';
        btn.disabled = false;
        form.dataset.submitting = '0';
        form.action = 'index.php?page=layanan&action=update';

        document.getElementById('inputLayananId').value = data.id_layanan || '';
        document.getElementById('inputNamaLayanan').value = data.nama_layanan || '';
        // Pastikan format bilangan bulat tanpa .00
        const intHarga = Math.round(parseFloat(data.harga || 0));
        document.getElementById('inputHargaLayanan').value = intHarga > 0 ? String(intHarga) : '';
        document.getElementById('inputEstimasiLayanan').value = data.estimasi_waktu || '24';
        document.getElementById('selectSatuanLayanan').value = data.satuan || 'kg';
        if (data.id_kategori) {
            document.getElementById('selectKategoriLayanan').value = data.id_kategori;
        }
        document.getElementById('checkStatusAktif').checked = (data.status_aktif == 1 || data.status_aktif === true);

        const resolved = (data.ikon && SERVICE_ICON_CATALOG[data.ikon])
            ? data.ikon
            : detectServiceIconKey(data.nama_layanan, data.satuan, data.nama_kategori);
        isManualIconSelected = Boolean(data.ikon && SERVICE_ICON_CATALOG[data.ikon]);
        applyIconSelectionUI(resolved, isManualIconSelected);

        const alurSel = document.getElementById('selectAlurLayanan');
        const alurHint = document.getElementById('alurAutoHint');
        const savedAlur = data.alur_pengerjaan || detectServiceWorkflowMode(data.nama_layanan, data.satuan, data.nama_kategori);
        if (alurSel) alurSel.value = savedAlur;
        isManualAlurSelected = true;
        if (alurHint) alurHint.textContent = '(Tersimpan di layanan)';

        modal.style.display = 'flex';
    }

    function closeLayananModal() {
        const modal = document.getElementById('layananModal');
        if (modal) modal.style.display = 'none';
    }

    // Anti double-submit pada form tambah/ubah layanan
    document.getElementById('layananModalForm')?.addEventListener('submit', function(e) {
        if (this.dataset.submitting === '1') {
            e.preventDefault();
            return;
        }
        this.dataset.submitting = '1';
        const btn = document.getElementById('btnSubmitLayanan');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLayananModal();
    });
    </script>
<?php endif; ?>
