<?php
$catIcon = function (int $size, ?string $name): string {
    $name = $name ?? '';
    if (stripos($name, 'listrik') !== false) {
        $paths = '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>';
    } elseif (stripos($name, 'bahan') !== false || stripos($name, 'sabun') !== false || stripos($name, 'deterjen') !== false) {
        $paths = '<path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>';
    } elseif (stripos($name, 'gaji') !== false || stripos($name, 'upah') !== false) {
        $paths = '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>';
    } elseif (stripos($name, 'pelihara') !== false || stripos($name, 'pemelihara') !== false || stripos($name, 'perawatan') !== false || stripos($name, 'servis') !== false || stripos($name, 'service') !== false || stripos($name, 'perbaikan') !== false) {
        $paths = '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>';
    } else {
        $paths = '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>';
    }
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $paths . '</svg>';
};

$catTotals = [];
foreach ($kategoriList as $k) {
    $catTotals[$k['id_kategori_pengeluaran']] = ['total' => 0.0, 'count' => 0];
}

$overallTotal = 0;
$overallCount = 0;

$statsSource = $allPengeluaran ?? $pengeluaran;
foreach ($statsSource as $exp) {
    $cid = $exp['id_kategori_pengeluaran'];
    if (!isset($catTotals[$cid])) {
        $catTotals[$cid] = ['total' => 0.0, 'count' => 0];
    }
    $catTotals[$cid]['total'] += (float)$exp['jumlah'];
    $catTotals[$cid]['count']++;
    $overallTotal += (float)$exp['jumlah'];
    $overallCount++;
}

$activeKatName = 'Semua';
if ($activeKategori !== 'Semua') {
    foreach ($kategoriList as $k) {
        if ($k['id_kategori_pengeluaran'] === $activeKategori) {
            $activeKatName = $k['nama_kategori'];
            break;
        }
    }
}
?>

<div class="page-sheet-container" style="display: flex; flex-direction: column; gap: 16px; max-width: 1400px; margin: 0 auto; width: 100%;">
    <div class="expense-main-split">
        <!-- KOLOM KIRI: FILTER KATEGORI & RIWAYAT PENGELUARAN -->
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <!-- 1. Filter Kategori (Grid adaptif tanpa kartu yatim) -->
            <div class="bento-card">
                <div>
                    <div class="bento-card-title" style="font-size: 0.94rem;">Filter berdasarkan kategori</div>
                    <div class="bento-card-sub" style="margin-top: 2px;">Pilih kategori untuk menyaring riwayat pengeluaran operasional</div>
                </div>

                <div class="expense-bento-grid">
                    <?php $isAllActive = ($activeKategori === 'Semua'); ?>
                    <a href="<?= \App\Core\Helper::url('pengeluaran', ['kategori' => 'Semua', 'bulan' => $activeBulan]) ?>"
                       class="expense-cat-card <?= $isAllActive ? 'is-active' : '' ?>">
                        <span class="expense-cat-card-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/></svg>
                        </span>
                        <span class="expense-cat-card-name">Semua Kategori</span>
                        <span class="expense-cat-card-meta"><?= $overallCount ?> item &bull; <?= \App\Core\Helper::rupiah($overallTotal) ?></span>
                    </a>

                    <?php foreach ($kategoriList as $k):
                        $kid = $k['id_kategori_pengeluaran'];
                        $isKatActive = ($activeKategori === $kid);
                        $katTotal = $catTotals[$kid]['total'] ?? 0;
                        $katCount = $catTotals[$kid]['count'] ?? 0;
                    ?>
                    <a href="<?= \App\Core\Helper::url('pengeluaran', ['kategori' => $kid, 'bulan' => $activeBulan]) ?>"
                       class="expense-cat-card <?= $isKatActive ? 'is-active' : '' ?>">
                        <span class="expense-cat-card-icon"><?= $catIcon(16, $k['nama_kategori']) ?></span>
                        <span class="expense-cat-card-name"><?= htmlspecialchars($k['nama_kategori']) ?></span>
                        <span class="expense-cat-card-meta"><?= $katCount ?> item &bull; <?= \App\Core\Helper::rupiah($katTotal) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. Riwayat Pengeluaran -->
            <div class="bento-card">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                    <div>
                        <div class="bento-card-title" style="font-size: 0.94rem;">Riwayat pengeluaran</div>
                        <div class="bento-card-sub" style="margin-top: 2px;">Catatan nominal, waktu transaksi, dan keterangan belanja outlet</div>
                    </div>
                    <span id="expenseBadgeCount" class="badge-wcag-info num-tabular"><?= count($pengeluaran) ?> item</span>
                </div>

                <!-- Pencarian & Filter Bulan -->
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                    <div style="position: relative; flex: 1 1 220px; max-width: 340px;">
                        <span style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #64748B; display: flex; align-items: center; pointer-events: none;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </span>
                        <input type="text" id="expenseSearchInput" class="form-control"
                            placeholder="Cari keterangan atau kategori..."
                            style="height: 36px; min-height: 36px; padding-left: 34px; border-radius: 10px; font-size: 0.8rem;"
                            oninput="handleExpenseFilter(this.value)">
                    </div>

                    <div style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <div class="period-pills-group" role="group" aria-label="Filter bulan pengeluaran" style="display:flex; gap:4px;">
                            <a href="<?= \App\Core\Helper::url('pengeluaran', ['kategori' => $activeKategori, 'bulan' => 'semua']) ?>"
                               class="period-pill-btn <?= ($activeBulan === 'semua') ? 'active' : '' ?>" style="min-width: 90px;">Semua Bulan</a>
                            <a href="<?= \App\Core\Helper::url('pengeluaran', ['kategori' => $activeKategori, 'bulan' => date('Y-m')]) ?>"
                               class="period-pill-btn <?= ($activeBulan === date('Y-m')) ? 'active' : '' ?>" style="min-width: 80px;">Bulan Ini</a>
                        </div>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.74rem; color: #475569; font-weight: 500;">
                            <span>Bulan:</span>
                            <input type="month" value="<?= ($activeBulan !== 'semua') ? htmlspecialchars($activeBulan) : '' ?>"
                                onchange="if(this.value){ window.location.href = '<?= \App\Core\Helper::url('pengeluaran', ['kategori' => $activeKategori]) ?>&bulan=' + encodeURIComponent(this.value); }"
                                style="height: 34px; border-radius: 10px; border: 1px solid #CBD5E1; padding: 0 10px; font-size: 0.76rem; color: #0F172A; background: #FFFFFF;"
                                title="Pilih bulan tertentu">
                        </label>
                    </div>
                </div>

                <!-- Daftar Baris Pengeluaran -->
                <div id="expenseListWrap" style="display: flex; flex-direction: column; gap: 8px; margin-top: 4px;">
                    <?php if (empty($pengeluaran)): ?>
                        <div style="text-align: center; padding: 32px 16px; color: #475569; font-size: 0.82rem; border: 1px dashed #CBD5E1; border-radius: 12px;">
                            Belum ada riwayat pengeluaran yang tercatat pada kriteria ini.
                        </div>
                    <?php else: ?>
                        <?php foreach ($pengeluaran as $item):
                            $kName = $item['nama_kategori'] ?? 'Lain-lain';
                            $ts = strtotime($item['tanggal_pengeluaran']);
                            $dateFmt = date('d M Y • H:i', $ts);
                            $rawDate = date('Y-m-d\TH:i', $ts);
                            $nominalInt = (int)round((float)$item['jumlah']);
                        ?>
                            <div class="expense-row-card" data-cat="<?= htmlspecialchars($kName) ?>">
                                <div class="expense-row-left">
                                    <div class="expense-icon-box"><?= $catIcon(17, $kName) ?></div>
                                    <div style="min-width: 0; flex: 1;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="exp-title-text" style="font-weight: 600; font-size: 0.86rem; color: #0F172A;">
                                                <?= htmlspecialchars($item['keterangan']) ?>
                                            </span>
                                            <span style="font-size: 0.72rem; font-weight: 500; padding: 2px 8px; border-radius: 6px; background: #F1F5F9; color: #334155;">
                                                <?= htmlspecialchars($kName) ?>
                                            </span>
                                        </div>
                                        <div class="num-tabular" style="font-size: 0.74rem; color: #475569; margin-top: 2px;">
                                            <?= $dateFmt ?> WIB
                                        </div>
                                    </div>
                                </div>

                                <div class="expense-row-right">
                                    <span class="num-tabular" style="font-size: 0.92rem; font-weight: 700; color: #0F172A; min-width: 90px; text-align: right;">
                                        <?= \App\Core\Helper::rupiah($item['jumlah']) ?>
                                    </span>
                                    <div style="display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
                                        <button type="button" class="expense-btn-sm"
                                            onclick="openEditExpenseModal(<?= htmlspecialchars(json_encode([
                                                'id' => $item['id_pengeluaran'],
                                                'keterangan' => $item['keterangan'],
                                                'jumlah' => $nominalInt,
                                                'kategori' => $item['id_kategori_pengeluaran'],
                                                'tanggal' => $rawDate
                                            ]), ENT_QUOTES, 'UTF-8') ?>)">
                                            Edit
                                        </button>
                                        <form action="<?= \App\Core\Helper::url('pengeluaran', ['action' => 'delete']) ?>" method="POST" style="margin: 0; display: inline;"
                                            data-confirm="true"
                                            data-confirm-title="Hapus Catatan Pengeluaran?"
                                            data-confirm-message="Catatan belanja pengeluaran ini akan dihapus dari buku operasional gerai."
                                            data-confirm-badge="<?= htmlspecialchars($item['keterangan']) ?> &bull; <?= \App\Core\Helper::rupiah($item['jumlah']) ?>"
                                            data-confirm-btn="Ya, Hapus Catatan"
                                            data-confirm-type="danger">
                                            <input type="hidden" name="id_pengeluaran" value="<?= $item['id_pengeluaran'] ?>">
                                            <button type="submit" class="expense-btn-sm is-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: RINGKASAN PENGELUARAN -->
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="bento-card" style="gap: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <span class="bento-card-title" style="font-size: 0.94rem;">Ringkasan pengeluaran</span>
                    <span class="badge-wcag-info"><?= htmlspecialchars($activeKatName) ?></span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($kategoriList as $k):
                        $kid = $k['id_kategori_pengeluaran'];
                    ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.82rem;">
                        <span style="color: #334155; display: inline-flex; align-items: center; gap: 6px;">
                            <span style="color: #0369A1; display: inline-flex;"><?= $catIcon(14, $k['nama_kategori']) ?></span>
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </span>
                        <span class="num-tabular" style="font-weight: 600; color: #0F172A;">
                            <?= \App\Core\Helper::rupiah($catTotals[$kid]['total'] ?? 0) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="border-top: 1px solid #E2E8F0; padding-top: 12px; display: flex; align-items: baseline; justify-content: space-between;">
                    <span style="color: #334155; font-size: 0.84rem; font-weight: 600;">Total pengeluaran</span>
                    <span class="num-tabular" style="font-size: 1.15rem; font-weight: 700; color: #0369A1;">
                        <?= \App\Core\Helper::rupiah($overallTotal) ?>
                    </span>
                </div>

                <p style="font-size: 0.74rem; color: #475569; margin: 0; line-height: 1.45;">
                    Setiap pengeluaran yang dicatat otomatis mengurangi Laba Bersih di Laporan Keuangan.
                </p>

                <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 4px;">
                    <button type="button" onclick="openAddExpenseModal()" class="btn-solid-primary" style="width: 100%; height: 40px;">
                        <span>+ Tambah pengeluaran baru</span>
                    </button>
                    <a href="<?= \App\Core\Helper::url('laporan') ?>" class="btn-outline-neutral" style="width: 100%; height: 38px;">
                        Lihat Laporan Keuangan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH & EDIT PENGELUARAN -->
<div id="expenseModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 460px; box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.2); border: 1px solid #E2E8F0; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
            <strong id="modalExpenseTitle" style="font-size: 0.96rem; font-weight: 600; color: #0F172A;">Catat Pengeluaran Baru</strong>
            <button type="button" onclick="closeExpenseModal()" style="border: none; background: #F1F5F9; color: #475569; width: 28px; height: 28px; border-radius: 8px; font-size: 1rem; cursor: pointer; display: flex; align-items: center; justify-content: center;" aria-label="Tutup">&times;</button>
        </div>
        <form id="expenseModalForm" action="<?= \App\Core\Helper::url('pengeluaran', ['action' => 'store']) ?>" method="POST" style="padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <input type="hidden" name="id_pengeluaran" id="m_id_pengeluaran" value="">

            <div>
                <label for="m_tanggal" style="display: block; font-size: 0.78rem; font-weight: 600; color: #334155; margin-bottom: 4px;">Tanggal &amp; Waktu</label>
                <input type="datetime-local" name="tanggal_pengeluaran" id="m_tanggal" class="form-control" style="height: 38px; min-height: 38px; border-radius: 10px; font-size: 0.82rem;" required>
            </div>

            <div>
                <label for="m_kategori" style="display: block; font-size: 0.78rem; font-weight: 600; color: #334155; margin-bottom: 4px;">Kategori Pengeluaran</label>
                <select name="id_kategori_pengeluaran" id="m_kategori" class="form-control" style="height: 38px; min-height: 38px; border-radius: 10px; font-size: 0.82rem;" required>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['id_kategori_pengeluaran'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="m_keterangan" style="display: block; font-size: 0.78rem; font-weight: 600; color: #334155; margin-bottom: 4px;">Keterangan Belanja</label>
                <input type="text" name="keterangan" id="m_keterangan" placeholder="Contoh: Deterjen cair 5L, Token listrik" class="form-control" style="height: 38px; min-height: 38px; border-radius: 10px; font-size: 0.82rem;" required>
            </div>

            <div>
                <label for="m_jumlah" style="display: block; font-size: 0.78rem; font-weight: 600; color: #334155; margin-bottom: 4px;">Nominal (Rp)</label>
                <input type="number" name="jumlah" id="m_jumlah" placeholder="0" min="1000" step="500" class="form-control num-tabular" style="height: 38px; min-height: 38px; border-radius: 10px; font-size: 0.88rem; font-weight: 600;" required>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 6px;">
                <button type="button" onclick="closeExpenseModal()" class="btn-outline-neutral" style="flex: 1; height: 38px;">Batal</button>
                <button type="submit" id="btnSubmitExpense" class="btn-solid-primary" style="flex: 1; height: 38px;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function handleExpenseFilter(q) {
    q = (q || '').toLowerCase();
    const rows = document.querySelectorAll('.expense-row-card');
    let visibleCount = 0;
    rows.forEach(row => {
        const text = (row.querySelector('.exp-title-text')?.textContent || '').toLowerCase();
        const cat = (row.getAttribute('data-cat') || '').toLowerCase();
        if (text.includes(q) || cat.includes(q)) {
            row.style.display = 'flex';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    const badge = document.getElementById('expenseBadgeCount');
    if (badge) badge.textContent = visibleCount + ' item';
}

function openAddExpenseModal() {
    const modal = document.getElementById('expenseModal');
    const form = document.getElementById('expenseModalForm');
    const title = document.getElementById('modalExpenseTitle');
    if (!modal || !form) return;

    title.textContent = 'Tambah Pengeluaran Baru';
    form.action = '<?= \App\Core\Helper::url('pengeluaran', ['action' => 'store']) ?>';
    document.getElementById('m_id_pengeluaran').value = '';
    document.getElementById('m_keterangan').value = '';
    document.getElementById('m_jumlah').value = '';

    const now = new Date();
    const offset = now.getTimezoneOffset() * 60000;
    const localISOTime = (new Date(now - offset)).toISOString().slice(0, 16);
    document.getElementById('m_tanggal').value = localISOTime;

    modal.style.display = 'flex';
}

function openEditExpenseModal(data) {
    const modal = document.getElementById('expenseModal');
    const form = document.getElementById('expenseModalForm');
    const title = document.getElementById('modalExpenseTitle');
    if (!modal || !form || !data) return;

    title.textContent = 'Edit Pengeluaran';
    form.action = '<?= \App\Core\Helper::url('pengeluaran', ['action' => 'update']) ?>';
    document.getElementById('m_id_pengeluaran').value = data.id || '';
    document.getElementById('m_keterangan').value = data.keterangan || '';
    document.getElementById('m_jumlah').value = data.jumlah || '';
    document.getElementById('m_kategori').value = data.kategori || '';
    document.getElementById('m_tanggal').value = data.tanggal || '';

    modal.style.display = 'flex';
}

function closeExpenseModal() {
    const modal = document.getElementById('expenseModal');
    if (modal) modal.style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeExpenseModal();
});
</script>
