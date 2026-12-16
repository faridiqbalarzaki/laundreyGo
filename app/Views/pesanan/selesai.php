<?php
use App\Core\ServiceIcon;

$searchQuery = $_GET['q'] ?? '';
$activeRak = $_GET['rak'] ?? 'Semua';
$activeTab = $currentTab ?? ($_GET['tab'] ?? 'aktif');
$ordersList = $orders ?? [];
$nowTs = time();
?>

<div class="page-sheet-container is-orders-page">
    <?php if (\App\Core\Auth::isKasir()): ?>
    <!-- Tier 1: Header Bar Cucian Selesai (Khusus Kasir karena tidak memiliki topbar global) -->
    <div class="selesai-header-bar">
        <div class="selesai-title-group">
            <h2 class="selesai-page-title">Cucian Selesai</h2>
            <span class="selesai-sub-pill">
                <?= $activeTab === 'riwayat' ? 'Riwayat Penyerahan Hari Ini' : 'Siap Diambil di Rak' ?>
            </span>
        </div>
        <?php include __DIR__ . '/../layouts/kasir_header_actions.php'; ?>
    </div>
    <?php endif; ?>

    <!-- Tier 2: Toolbar Inline -->
    <div class="orders-inline-toolbar orders-filter-bar-wrap" style="justify-content: space-between;">
        <div class="orders-search-box" style="flex: 1 1 240px; max-width: 300px;">
            <span class="orders-search-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <input type="text" id="search-selesai-input" class="form-control"
                placeholder="Cari nota, pelanggan, atau rak..."
                value="<?= htmlspecialchars($searchQuery) ?>"
                oninput="filterSelesaiRows(this.value)">
        </div>

        <!-- Segmented Tab: Menunggu di Rak (Aktif) vs Diserahkan Hari Ini -->
        <nav class="period-pills-group" aria-label="Status penyerahan cucian">
            <a href="<?= \App\Core\Helper::url('pesanan', ['action' => 'selesai', 'tab' => 'aktif', 'rak' => $activeRak]) ?>"
                class="period-pill-btn <?= $activeTab === 'aktif' ? 'active' : '' ?>"
                <?= $activeTab === 'aktif' ? 'aria-current="page"' : '' ?>>
                Menunggu di Rak
            </a>
            <a href="<?= \App\Core\Helper::url('pesanan', ['action' => 'selesai', 'tab' => 'riwayat', 'rak' => $activeRak]) ?>"
                class="period-pill-btn <?= $activeTab === 'riwayat' ? 'active' : '' ?>"
                <?= $activeTab === 'riwayat' ? 'aria-current="page"' : '' ?>>
                Diserahkan Hari Ini
            </a>
        </nav>
    </div>

    <!-- Tier 3: Data Table Card Cucian Selesai (Fokus Aksi Serah Terima Loket) -->
    <div class="modern-table-card orders-table-card">
        <div class="orders-table-scroll">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Nomor Nota</th>
                        <th>Pelanggan</th>
                        <th>Layanan &amp; Spesifikasi</th>
                        <th style="text-align: center;">Lokasi Rak</th>
                        <th style="text-align: center;">Status Bayar</th>
                        <th style="text-align: right;">Total Tagihan</th>
                        <th style="text-align: center;">Notifikasi WA</th>
                        <th style="text-align: center;">Aksi Penyerahan</th>
                    </tr>
                </thead>
                <tbody id="selesaiTableBody">
                    <?php if (empty($ordersList)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px 16px; color: #475569;">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 8px; display: block; opacity: 0.45;"><path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                <?= $activeTab === 'riwayat' ? 'Belum ada cucian yang diserahkan hari ini.' : 'Semua cucian di rak telah diserahkan ke pelanggan.' ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ordersList as $order):
                            $isLunas = (strtolower($order['status_pembayaran'] ?? '') === 'lunas');
                            $orderId = $order['id_pesanan'] ?? $order['no_nota'] ?? 'LG-000';
                            $rawPhone = trim((string)($order['no_telepon'] ?? ''));
                            $waClean = preg_replace('/[^0-9]/', '', $rawPhone);
                            if (str_starts_with($waClean, '0')) $waClean = '62' . substr($waClean, 1);
                            $hasValidWa = ($waClean !== '' && strlen($waClean) >= 9);
                            $statusDiserahkan = ($order['status_cucian'] === 'Sudah Diambil' || $order['status_cucian'] === 'Selesai');

                            $serviceTitle = !empty($order['daftar_layanan']) ? $order['daftar_layanan'] : (!empty($order['nama_layanan']) ? $order['nama_layanan'] : 'Cuci Kering + Setrika');
                            $beratVal = !empty($order['total_berat']) ? (float)$order['total_berat'] : 1;
                            $satuanVal = ServiceIcon::formatUnit($order['satuan'] ?? 'kg');
                            $serviceSub = !empty($order['ringkasan_muatan']) ? $order['ringkasan_muatan'] : "{$beratVal} {$satuanVal}";
                            $payMethod = !empty($order['metode_bayar']) ? $order['metode_bayar'] : ($isLunas ? 'Tunai' : '');
                            
                            // Ambil list rak unik dari semua item layanan
                            $rakList = [];
                            if (!empty($order['items_json'])) {
                                $items = json_decode($order['items_json'], true) ?: [];
                                foreach ($items as $it) {
                                    $itStatus = $it['status_item'] ?? '';
                                    if (strpos($itStatus, '|') !== false) {
                                        $parts = explode('|', $itStatus);
                                        $rakName = trim($parts[1] ?? '');
                                        if ($rakName && $rakName !== 'N/A' && !in_array($rakName, $rakList)) {
                                            $rakList[] = $rakName;
                                        }
                                    }
                                }
                            }
                            
                            // Jika list rak kosong, pakai dari kolom pesanan.lokasi_rak
                            if (empty($rakList) && !empty($order['lokasi_rak'])) {
                                $rakList = array_filter(array_map('trim', explode(',', $order['lokasi_rak'])));
                            }
                            
                            $rakLocation = !empty($rakList) ? implode(', ', $rakList) : 'Belum di rak';
                            $custName = $order['nama_pelanggan'] ?? 'Pelanggan Umum';
                            $waMessage = urlencode("Halo {$custName}, cucian Anda dengan nomor nota {$orderId} sudah selesai dan siap diambil di LaundryGo ({$rakLocation}). Total tagihan: " . ($isLunas ? 'Lunas' : \App\Core\Helper::rupiah($order['total_harga'] ?? 0)) . ". Terima kasih!");
                            $waHref = $hasValidWa ? "https://wa.me/{$waClean}?text={$waMessage}" : '';

                            // Aturan 24 jam tombol Kabari WA
                            $waNotifiedAt = $order['wa_notified_at'] ?? null;
                            $waTs = !empty($waNotifiedAt) ? (int)strtotime($waNotifiedAt) : 0;
                            $elapsedSec = $waTs > 0 ? ($nowTs - $waTs) : PHP_INT_MAX;
                            $isWithin24h = ($waTs > 0 && $elapsedSec < 86400);
                            $isOverdue24h = ($waTs > 0 && $elapsedSec >= 86400);
                            $waTimeLabel = $waTs > 0 ? date('H:i', $waTs) : '';
                            $waFullLabel = $waTs > 0 ? date('d M Y, H:i', $waTs) . ' WIB' : '';
                        ?>
                            <tr class="selesai-row-item <?= $statusDiserahkan ? 'is-delivered-row' : '' ?>">
                                <td>
                                    <span class="table-order-code num-tabular nota-val"><?= htmlspecialchars($orderId) ?></span>
                                </td>
                                <td>
                                    <strong class="cust-val" style="display: block; line-height: 1.25; color: var(--ink); white-space: nowrap;"><?= htmlspecialchars($custName) ?></strong>
                                    <div class="orders-spec-sub" style="font-variant-numeric: tabular-nums; white-space: nowrap;"><?= htmlspecialchars($rawPhone ?: '-') ?></div>
                                </td>
                                <td>
                                    <strong style="display: block; line-height: 1.25; color: var(--ink); white-space: nowrap;"><?= htmlspecialchars($serviceTitle) ?></strong>
                                    <div class="orders-spec-sub" style="white-space: nowrap;"><?= htmlspecialchars($serviceSub) ?></div>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <span class="ticket-tag-rack">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span class="rak-val"><?= htmlspecialchars($rakLocation) ?></span>
                                    </span>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <span class="orders-pay-badge" data-paid="<?= $isLunas ? 'true' : 'false' ?>">
                                        <?= $isLunas ? 'Lunas' : 'Belum Lunas' ?>
                                    </span>
                                    <?php if ($isLunas && !empty($payMethod)): ?>
                                        <div class="orders-spec-sub" style="justify-content: center;"><?= htmlspecialchars($payMethod) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="num-tabular font-mono" style="font-size: 0.84rem; font-weight: 700; text-align: right; white-space: nowrap; color: var(--ink);">
                                    <?= \App\Core\Helper::rupiah($order['total_harga'] ?? 0) ?>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <?php if ($statusDiserahkan): ?>
                                        <span style="font-size: 0.72rem; color: #94A3B8;">&mdash;</span>
                                    <?php elseif (!$hasValidWa): ?>
                                        <span style="font-size: 0.72rem; color: #94A3B8;">Tanpa WA</span>
                                    <?php else: ?>
                                        <div class="wa-notify-cell"
                                             data-order-id="<?= htmlspecialchars($orderId, ENT_QUOTES) ?>"
                                             data-cust-name="<?= htmlspecialchars($custName, ENT_QUOTES) ?>"
                                             data-wa-href="<?= htmlspecialchars($waHref, ENT_QUOTES) ?>"
                                             data-wa-ts="<?= $waTs ?>">
                                            <?php if ($isWithin24h): ?>
                                                <span class="wa-sent-chip" title="Sudah dikabari pada <?= htmlspecialchars($waFullLabel) ?>. Tombol Kabari WA akan muncul kembali otomatis setelah 24 jam jika cucian belum diambil."
                                                    style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 9999px; background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; font-size: 0.70rem; font-weight: 700;">
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                    <span>Dikabari (<?= htmlspecialchars($waTimeLabel) ?>)</span>
                                                </span>
                                            <?php else: ?>
                                                <a href="<?= htmlspecialchars($waHref) ?>" target="_blank" rel="noopener noreferrer"
                                                   class="btn btn-secondary orders-action-btn <?= $isOverdue24h ? 'is-wa-reminder' : '' ?>"
                                                   onclick="handleSelesaiKabariWa(this, '<?= htmlspecialchars($orderId, ENT_QUOTES) ?>', '<?= htmlspecialchars($custName, ENT_QUOTES) ?>')"
                                                   style="text-decoration: none; <?= $isOverdue24h ? 'border-color: #FCD34D; background: #FFFBEB; color: #B45309;' : '' ?>"
                                                   title="<?= $isOverdue24h ? 'Belum diambil lebih dari 24 jam sejak kabar terakhir (' . htmlspecialchars($waFullLabel) . ')' : 'Hubungi Pelanggan via WhatsApp' ?>">
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                                    <span><?= $isOverdue24h ? 'Kabari Ulang WA' : 'Kabari WA' ?></span>
                                                </a>
                                                <?php if ($isOverdue24h): ?>
                                                    <div style="font-size: 0.65rem; color: #B45309; font-weight: 600; margin-top: 2px;">Belum diambil &gt; 24 jam</div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                        <?php if ($isLunas): ?>
                                            <button type="button" class="btn btn-secondary orders-action-btn"
                                                onclick="window.ReceiptShare && window.ReceiptShare.openFromOrderId('<?= htmlspecialchars($orderId, ENT_QUOTES) ?>', { title: 'Nota Lunas' })"
                                                title="Kirim nota (gambar) ke WhatsApp pelanggan"
                                                style="color: #15803D; border-color: #BBF7D0; background: #F0FDF4;">
                                                Nota WA
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($statusDiserahkan): ?>
                                            <span class="orders-delivered-chip">Sudah diserahkan</span>
                                        <?php else: ?>
                                            <?php if ($isLunas): ?>
                                                <form action="<?= \App\Core\Helper::url('pesanan', ['action' => 'serahkan']) ?>" method="POST" style="display: inline;"
                                                    data-confirm="true"
                                                    data-confirm-title="Serahkan Cucian ke Pelanggan?"
                                                    data-confirm-message="Pastikan fisik cucian telah diperiksa dengan teliti dan diserahkan ke pelanggan."
                                                    data-confirm-badge="<?= htmlspecialchars($orderId) ?> &bull; <?= htmlspecialchars($custName) ?> &bull; <?= htmlspecialchars($rakLocation) ?>"
                                                    data-confirm-btn="Ya, Serahkan Cucian"
                                                    data-confirm-type="primary">
                                                    <input type="hidden" name="id_pesanan" value="<?= htmlspecialchars($order['id_pesanan']) ?>">
                                                    <button type="submit" class="btn btn-primary orders-action-btn">
                                                        Serahkan
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="<?= \App\Core\Helper::url('pesanan', ['action' => 'bayarDanSerahkan']) ?>" method="POST" style="display: inline;"
                                                    data-confirm="true"
                                                    data-confirm-payment="true"
                                                    data-confirm-total="<?= (float)($order['total_harga'] ?? 0) ?>"
                                                    data-confirm-title="Konfirmasi Pembayaran Pelunasan?"
                                                    data-confirm-message="Tagihan sebesar <?= \App\Core\Helper::rupiah($order['total_harga'] ?? 0) ?> akan dilunasi. Setelah lunas, silakan klik Serahkan untuk menyerahkan cucian."
                                                    data-confirm-badge="<?= htmlspecialchars($orderId) ?> &bull; <?= htmlspecialchars($custName) ?> &bull; <?= \App\Core\Helper::rupiah($order['total_harga'] ?? 0) ?>"
                                                    data-confirm-btn="Ya, Lunasi Pembayaran"
                                                    data-confirm-type="primary">
                                                    <input type="hidden" name="id_pesanan" value="<?= htmlspecialchars($order['id_pesanan']) ?>">
                                                    <input type="hidden" name="id_metode" value="MET-01">
                                                    <input type="hidden" name="jumlah_bayar" value="<?= (float)($order['total_harga'] ?? 0) ?>">
                                                    <input type="hidden" name="pay_only" value="1">
                                                    <button type="submit" class="btn btn-secondary orders-action-btn btn-outline-pay">
                                                        Bayar
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar Seragam -->
        <div class="orders-table-footer-bar">
            <span id="selesai-total-count-label" class="orders-footer-meta">Menampilkan 0 cucian</span>
            <div id="selesai-pagination-dock" class="orders-pagination-dock">
                <nav id="pagi-nav-selesai" class="wg-capsule" aria-label="Halaman Cucian Selesai">
                    <button type="button" id="pagi-prev-selesai" class="wg-nav is-prev" onclick="goToSelesaiPage(currentSelesaiPage - 1)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
                        <span>Sebelumnya</span>
                    </button>
                    <div id="pagi-track-selesai" class="wg-pages-track" data-window-sig="">
                        <span id="pagi-lens-selesai" class="wg-active-pill" aria-hidden="true"></span>
                    </div>
                    <button type="button" id="pagi-next-selesai" class="wg-nav is-next" onclick="goToSelesaiPage(currentSelesaiPage + 1)">
                        <span>Berikutnya</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                    </button>
                </nav>
            </div>
        </div>
    </div>
</div>

<script>
const SELESAI_PAGE_SIZE = 8;
let currentSelesaiPage = 1;
let activeRows = [];

function renderWaSentChipHtml(timeLabel, fullLabel) {
    return `
        <span class="wa-sent-chip" title="Sudah dikabari pada ${fullLabel}. Tombol Kabari WA akan muncul kembali otomatis setelah 24 jam jika cucian belum diambil."
            style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 9999px; background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; font-size: 0.70rem; font-weight: 700;">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <span>Dikabari (${timeLabel})</span>
        </span>
    `;
}

function handleSelesaiKabariWa(btn, orderId, custName) {
    const cell = btn.closest('.wa-notify-cell');
    const now = new Date();
    const hh = String(now.getHours()).padStart(2, '0');
    const mm = String(now.getMinutes()).padStart(2, '0');
    const timeLabel = `${hh}:${mm}`;

    if (cell) {
        cell.dataset.waTs = String(Math.floor(Date.now() / 1000));
        cell.innerHTML = renderWaSentChipHtml(timeLabel, `Hari ini, ${timeLabel} WIB`);
    }

    // Simpan ke PostgreSQL agar persisten lintas refresh & muncul lagi otomatis setelah 24 jam
    fetch('<?= \App\Core\Helper::url('pesanan', ['action' => 'catatNotifWa']) ?>', {
        method: 'POST',
        keepalive: true,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ id_pesanan: orderId })
    }).then(r => r.json()).then(res => {
        if (res && res.success && cell && res.notified_ts) {
            cell.dataset.waTs = String(res.notified_ts);
            cell.innerHTML = renderWaSentChipHtml(res.time_label || timeLabel, res.full_label || timeLabel);
        }
    }).catch(() => {});

    if (typeof window.showToast === 'function') {
        window.showToast(`Kabar WA untuk ${custName} (${orderId}) dicatat. Tombol akan muncul kembali otomatis dalam 24 jam jika belum diambil.`, 'success', 'WhatsApp Terkirim');
    }
}

// Timer berkala: jika halaman dibiarkan terbuka melewati 24 jam & cucian belum diserahkan, munculkan ulang tombol Kabari Ulang WA
function checkWa24HourExpiry() {
    const nowSec = Math.floor(Date.now() / 1000);
    document.querySelectorAll('.wa-notify-cell[data-wa-ts]').forEach(cell => {
        const ts = parseInt(cell.dataset.waTs || '0', 10);
        if (ts > 0 && (nowSec - ts) >= 86400 && !cell.querySelector('a')) {
            const href = cell.dataset.waHref || '#';
            const orderId = cell.dataset.orderId || '';
            const custName = cell.dataset.custName || 'Pelanggan';
            const safeOrder = orderId.replace(/'/g, "\\'");
            const safeName = custName.replace(/'/g, "\\'");
            cell.innerHTML = `
                <a href="${href}" target="_blank" rel="noopener noreferrer"
                   class="btn btn-secondary orders-action-btn is-wa-reminder"
                   onclick="handleSelesaiKabariWa(this, '${safeOrder}', '${safeName}')"
                   style="text-decoration: none; border-color: #FCD34D; background: #FFFBEB; color: #B45309;">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>Kabari Ulang WA</span>
                </a>
                <div style="font-size: 0.65rem; color: #B45309; font-weight: 600; margin-top: 2px;">Belum diambil &gt; 24 jam</div>
            `;
        }
    });
}
setInterval(checkWa24HourExpiry, 60000);

function initSelesaiPagination() {
    activeRows = Array.from(document.querySelectorAll('.selesai-row-item'));
    const urlParams = new URLSearchParams(window.location.search);
    const initialPage = parseInt(urlParams.get('pagi') || '1', 10);
    renderSelesaiPage(initialPage, true);
    window.addEventListener('resize', () => syncSelesaiPaginationPill(true));
}

function getSelesaiPaginationWindow(totalPages, activePage) {
    if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }
    let start = Math.max(2, activePage - 1);
    let end = Math.min(totalPages - 1, activePage + 1);
    if (activePage <= 3) { start = 2; end = 4; }
    if (activePage >= totalPages - 2) { start = totalPages - 3; end = totalPages - 1; }
    const items = [1];
    if (start > 2) items.push('gap');
    for (let i = start; i <= end; i++) items.push(i);
    if (end < totalPages - 1) items.push('gap');
    items.push(totalPages);
    return items;
}

function syncSelesaiPaginationPill(instant = false) {
    const trackEl = document.getElementById('pagi-track-selesai');
    const lensEl = document.getElementById('pagi-lens-selesai');
    if (!trackEl || !lensEl) return;

    const activeDot = trackEl.querySelector('.pagination-dot.is-active');
    if (!activeDot || activeDot.offsetWidth === 0) {
        lensEl.style.opacity = '0';
        return;
    }

    const targetX = activeDot.offsetLeft;
    const targetW = activeDot.offsetWidth;
    lensEl.style.width = `${targetW}px`;

    if (instant) {
        lensEl.style.transition = 'none';
        lensEl.style.transform = `translate3d(${targetX}px, 0, 0)`;
        lensEl.style.opacity = '1';
        void lensEl.offsetWidth;
        lensEl.style.transition = '';
    } else {
        lensEl.style.transform = `translate3d(${targetX}px, 0, 0)`;
        lensEl.style.opacity = '1';
    }
}

function renderSelesaiPage(page, instantPill = false) {
    const totalItems = activeRows.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / SELESAI_PAGE_SIZE));
    currentSelesaiPage = Math.min(Math.max(1, page || 1), totalPages);

    const start = (currentSelesaiPage - 1) * SELESAI_PAGE_SIZE;
    const end = Math.min(start + SELESAI_PAGE_SIZE, totalItems);

    activeRows.forEach((row, idx) => {
        row.style.display = (idx >= start && idx < end) ? '' : 'none';
    });

    const metaEl = document.getElementById('selesai-total-count-label');
    if (metaEl) {
        metaEl.textContent = totalItems === 0
            ? 'Menampilkan 0 cucian'
            : `Menampilkan ${start + 1}–${end} dari ${totalItems} cucian`;
    }

    const trackEl = document.getElementById('pagi-track-selesai');
    if (trackEl) {
        const windowItems = getSelesaiPaginationWindow(totalPages, currentSelesaiPage);
        const newSig = windowItems.join(',');
        if (trackEl.dataset.windowSig !== newSig) {
            trackEl.dataset.windowSig = newSig;
            let lensEl = document.getElementById('pagi-lens-selesai');
            if (!lensEl) {
                lensEl = document.createElement('span');
                lensEl.id = 'pagi-lens-selesai';
                lensEl.className = 'wg-active-pill';
                lensEl.setAttribute('aria-hidden', 'true');
            }
            trackEl.querySelectorAll('.pagination-dot, .pagination-gap').forEach(el => el.remove());
            if (!trackEl.contains(lensEl)) trackEl.appendChild(lensEl);

            windowItems.forEach(item => {
                if (item === 'gap') {
                    const gap = document.createElement('span');
                    gap.className = 'pagination-gap';
                    gap.setAttribute('aria-hidden', 'true');
                    gap.innerHTML = '&hellip;';
                    trackEl.appendChild(gap);
                } else {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'pagination-dot';
                    btn.dataset.page = String(item);
                    btn.setAttribute('aria-label', `Halaman ${item}`);
                    btn.textContent = String(item);
                    btn.addEventListener('click', () => goToSelesaiPage(item));
                    trackEl.appendChild(btn);
                }
            });
        }

        trackEl.querySelectorAll('.pagination-dot').forEach(dot => {
            const isActive = parseInt(dot.dataset.page, 10) === currentSelesaiPage;
            dot.classList.toggle('is-active', isActive);
            if (isActive) dot.setAttribute('aria-current', 'page');
            else dot.removeAttribute('aria-current');
        });

        requestAnimationFrame(() => syncSelesaiPaginationPill(instantPill));
    }

    const prevBtn = document.getElementById('pagi-prev-selesai');
    const nextBtn = document.getElementById('pagi-next-selesai');
    if (prevBtn) prevBtn.disabled = (currentSelesaiPage <= 1);
    if (nextBtn) nextBtn.disabled = (currentSelesaiPage >= totalPages);
}

function goToSelesaiPage(page) {
    renderSelesaiPage(page, false);
    const workspace = document.getElementById('app-workspace');
    if (workspace) workspace.scrollTo({ top: 0, behavior: 'smooth' });
}

function filterSelesaiRows(q) {
    q = q.toLowerCase().trim();
    const allTableRows = Array.from(document.querySelectorAll('.selesai-row-item'));
    activeRows = allTableRows.filter(row => {
        const nota = (row.querySelector('.nota-val')?.textContent || '').toLowerCase();
        const cust = (row.querySelector('.cust-val')?.textContent || '').toLowerCase();
        const rak = (row.querySelector('.rak-val')?.textContent || '').toLowerCase();
        const match = nota.includes(q) || cust.includes(q) || rak.includes(q);
        if (!match) row.style.display = 'none';
        return match;
    });
    renderSelesaiPage(1, false);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSelesaiPagination);
} else {
    initSelesaiPagination();
}

<?php if (!empty($receiptShareOrder)): ?>
// Pelunasan baru saja berhasil: tampilkan nota lunas (gambar) agar langsung dikirim ke WA pelanggan
window.addEventListener('load', () => {
    if (window.ReceiptShare) {
        window.ReceiptShare.openFromOrderId(<?= json_encode($receiptShareOrder) ?>, { title: 'Nota Lunas' });
    }
});
<?php endif; ?>
</script>
