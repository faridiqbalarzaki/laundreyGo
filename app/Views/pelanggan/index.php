<?php
$customerList = $pelanggan ?? [];
$totalCustomers = count($customerList);
$showArchived = !empty($showArchived);
$archivedCount = (int)($archivedCount ?? 0);
$isAdmin = \App\Core\Auth::isAdmin();
$isKasir = \App\Core\Auth::isKasir();
?>

<div class="page-sheet-container is-orders-page">
    <?php if ($isKasir): ?>
    <!-- Tier 1: Header Bar (Khusus Kasir karena tidak menggunakan topbar global) -->
    <div class="selesai-header-bar">
        <div class="selesai-title-group">
            <h2 class="selesai-page-title">Data Pelanggan</h2>
            <span class="selesai-sub-pill">
                <span id="cust-count-badge"><?= $totalCustomers ?></span> dari <?= $totalCustomers ?> Kontak
            </span>
        </div>
        <?php include __DIR__ . '/../layouts/kasir_header_actions.php'; ?>
    </div>
    <?php endif; ?>

    <!-- Tier 2: Toolbar Inline Seragam Admin & Kasir -->
    <div class="orders-inline-toolbar orders-filter-bar-wrap" style="justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; flex: 1 1 260px;">
            <div class="orders-search-box" style="flex: 1 1 240px; max-width: 320px;">
                <span class="orders-search-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <input type="text" id="customer-list-search-input" class="form-control"
                    placeholder="Cari nama, ID, atau no. WhatsApp..."
                    oninput="filterCustomerTable(this.value)">
            </div>
            <?php if ($isAdmin && ($archivedCount > 0 || $showArchived)): ?>
                <a href="<?= \App\Core\Helper::url('pelanggan', $showArchived ? [] : ['show_archived' => '1']) ?>"
                   class="filter-pill-trigger <?= $showArchived ? 'is-active' : '' ?>" style="text-decoration: none;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
                    <span><?= $showArchived ? 'Sembunyikan Arsip' : "Arsip ({$archivedCount})" ?></span>
                </a>
            <?php endif; ?>
        </div>
        <div class="toolbar-end">
            <button type="button" class="btn-solid-primary" onclick="openCustomerModal()" style="height: 34px; padding: 0 14px; font-size: 0.78rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                <span>Tambah Pelanggan</span>
            </button>
        </div>
    </div>

    <!-- Tier 3: Tabel Pelanggan Seragam & Responsif -->
    <div class="modern-table-card orders-table-card">
        <div class="orders-table-scroll">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th style="width: 105px;">ID</th>
                        <th>Pelanggan</th>
                        <th>WhatsApp / No. HP</th>
                        <th style="text-align: center; width: 125px;">Total Order</th>
                        <th style="text-align: right; width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="customerTableBody">
                    <?php if (empty($customerList)): ?>
                        <tr id="cust-empty-static">
                            <td colspan="5" style="text-align: center; padding: 40px 16px; color: #475569;">
                                Belum ada data pelanggan yang tersimpan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customerList as $c):
                            $cName = $c['nama_pelanggan'];
                            $cWords = array_values(array_filter(explode(' ', trim($cName))));
                            $cInitials = strtoupper(substr($cWords[0] ?? 'C', 0, 1) . (isset($cWords[1]) ? substr($cWords[1], 0, 1) : substr($cWords[0] ?? 'P', 1, 1)));
                            $rawPhone = trim((string)($c['no_telepon'] ?? ''));
                            $waClean = preg_replace('/[^0-9]/', '', $rawPhone);
                            if (str_starts_with($waClean, '0')) $waClean = '62' . substr($waClean, 1);
                            $hasValidPhone = ($waClean !== '' && strlen($waClean) >= 9);
                            $orderCount = (int)($c['total_order'] ?? 0);
                            $activeOrders = (int)($c['active_order_count'] ?? 0);
                            $unpaidOrders = (int)($c['unpaid_order_count'] ?? 0);
                            $isArchived = ((int)($c['status_aktif'] ?? 1) === 0);
                        ?>
                            <tr class="customer-row-item <?= $isArchived ? 'is-delivered-row' : '' ?>"
                                data-search="<?= htmlspecialchars(mb_strtolower($c['id_pelanggan'] . ' ' . $cName . ' ' . $rawPhone), ENT_QUOTES) ?>">
                                <td style="white-space: nowrap;">
                                    <span class="table-order-code num-tabular"><?= htmlspecialchars($c['id_pelanggan']) ?></span>
                                </td>
                                <td style="white-space: nowrap;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span class="cust-avatar-flat" style="<?= $isArchived ? 'background:#F1F5F9;color:#475569;border-color:#CBD5E1;' : '' ?>">
                                            <?= htmlspecialchars($cInitials) ?>
                                        </span>
                                        <div style="line-height: 1.25; min-width: 0;">
                                            <strong class="cust-name-val" style="color: #0F172A; font-size: 0.84rem; font-weight: 600; white-space: nowrap;"><?= htmlspecialchars($cName) ?></strong>
                                            <?php if ($isArchived): ?>
                                                <div style="margin-top: 1px; color: #475569; font-size: 0.71rem; font-weight: 600;">Diarsipkan</div>
                                            <?php elseif ($orderCount >= 5): ?>
                                                <div style="margin-top: 1px; color: #0369A1; font-size: 0.71rem; font-weight: 600;">Pelanggan loyal</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="white-space: nowrap;">
                                    <?php if ($hasValidPhone): ?>
                                        <a href="https://wa.me/<?= $waClean ?>" target="_blank" rel="noopener noreferrer" class="cust-wa-link" title="Buka obrolan WhatsApp">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            <span class="cust-phone-val"><?= htmlspecialchars($rawPhone) ?></span>
                                        </a>
                                    <?php else: ?>
                                        <span class="cust-phone-val" style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; font-size: 0.72rem; font-weight: 600;">Belum ada No. HP</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <span class="num-tabular" style="font-weight: 600; font-size: 0.80rem; color: #0F172A;">
                                        <?= $orderCount ?> order
                                    </span>
                                    <?php if ($activeOrders > 0): ?>
                                        <div style="font-size: 0.70rem; color: #0369A1; font-weight: 600;"><?= $activeOrders ?> aktif</div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 5px;">
                                        <?php if ($isKasir && !$isArchived): ?>
                                            <a href="<?= \App\Core\Helper::url('pos', ['cust' => $c['id_pelanggan']]) ?>" class="btn btn-secondary orders-action-btn" style="text-decoration: none;">
                                                + Buat Order
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!$isArchived): ?>
                                            <button type="button" class="btn btn-secondary orders-action-btn"
                                                onclick="editCustomerModal('<?= htmlspecialchars($c['id_pelanggan'], ENT_QUOTES) ?>', '<?= htmlspecialchars($cName, ENT_QUOTES) ?>', '<?= htmlspecialchars($rawPhone === '-' ? '' : $rawPhone, ENT_QUOTES) ?>')">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                <span>Edit</span>
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($isAdmin): ?>
                                            <?php if ($isArchived): ?>
                                                <form action="<?= \App\Core\Helper::url('pelanggan', ['action' => 'restore']) ?>" method="POST" style="display:inline;">
                                                    <input type="hidden" name="id_pelanggan" value="<?= htmlspecialchars($c['id_pelanggan']) ?>">
                                                    <button type="submit" class="btn btn-secondary orders-action-btn" style="color: #047857; border-color: #A7F3D0; background: #ECFDF5;">
                                                        Pulihkan
                                                    </button>
                                                </form>
                                            <?php elseif ($orderCount === 0): ?>
                                                <form action="<?= \App\Core\Helper::url('pelanggan', ['action' => 'delete']) ?>" method="POST" style="display:inline;"
                                                    data-confirm="true"
                                                    data-confirm-title="Hapus Pelanggan Permanen?"
                                                    data-confirm-message="Pelanggan ini belum memiliki riwayat pesanan sehingga akan dihapus permanen dari database."
                                                    data-confirm-badge="<?= htmlspecialchars($cName) ?> &bull; <?= htmlspecialchars($rawPhone ?: '-') ?>"
                                                    data-confirm-btn="Ya, Hapus Permanen"
                                                    data-confirm-type="danger">
                                                    <input type="hidden" name="id_pelanggan" value="<?= htmlspecialchars($c['id_pelanggan']) ?>">
                                                    <button type="submit" class="btn btn-secondary orders-action-btn" style="color: #B91C1C; border-color: #FECACA; background: #FEF2F2;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            <?php elseif ($activeOrders > 0 || $unpaidOrders > 0): ?>
                                                <button type="button" class="btn btn-secondary orders-action-btn" disabled
                                                    title="Tidak dapat diarsipkan: masih memiliki <?= $activeOrders ?> pesanan aktif &amp; <?= $unpaidOrders ?> tagihan belum lunas."
                                                    style="color: #475569; border-color: #E2E8F0; background: #F8FAFC; opacity: 0.72; cursor: not-allowed;">
                                                    Terkunci
                                                </button>
                                            <?php else: ?>
                                                <form action="<?= \App\Core\Helper::url('pelanggan', ['action' => 'delete']) ?>" method="POST" style="display:inline;"
                                                    data-confirm="true"
                                                    data-confirm-title="Arsipkan Data Pelanggan?"
                                                    data-confirm-message="Pelanggan ini memiliki <?= $orderCount ?> riwayat transaksi selesai. Data akan disembunyikan dari daftar aktif &amp; Kasir POS tanpa menghapus histori nota dan laporan keuangan."
                                                    data-confirm-badge="<?= htmlspecialchars($cName) ?> &bull; <?= $orderCount ?> transaksi"
                                                    data-confirm-btn="Ya, Arsipkan"
                                                    data-confirm-type="warning">
                                                    <input type="hidden" name="id_pelanggan" value="<?= htmlspecialchars($c['id_pelanggan']) ?>">
                                                    <button type="submit" class="btn btn-secondary orders-action-btn" style="color: #92400E; border-color: #FDE68A; background: #FFFBEB;">
                                                        Arsipkan
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="cust-empty-search" style="display: none;">
                            <td colspan="5" style="text-align: center; padding: 34px 16px; color: #475569;">
                                Tidak ditemukan pelanggan yang cocok dengan kata kunci pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer Pagination Dock Seragam dengan Daftar Pesanan -->
        <div class="orders-table-footer-bar">
            <span id="cust-total-count" class="orders-footer-meta">Menampilkan 0 dari <?= $totalCustomers ?> kontak</span>
            <div id="customer-pagination-dock" class="orders-pagination-dock">
                <nav id="pagi-nav-cust" class="wg-capsule" aria-label="Halaman Pelanggan">
                    <button type="button" id="pagi-prev-cust" class="wg-nav is-prev" onclick="goToCustomerPage(custCurrentPage - 1)" disabled>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
                        <span>Sebelumnya</span>
                    </button>
                    <div id="pagi-track-cust" class="wg-pages-track" data-window-sig="">
                        <span id="pagi-lens-cust" class="wg-active-pill" aria-hidden="true"></span>
                    </div>
                    <button type="button" id="pagi-next-cust" class="wg-nav is-next" onclick="goToCustomerPage(custCurrentPage + 1)" disabled>
                        <span>Berikutnya</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                    </button>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pelanggan Baru & Edit -->
<div id="customer-modal-sandbox"></div>

<script>
const CUST_PAGE_SIZE = 8;
let custCurrentPage = 1;
let custAllRows = [];
let custFilteredRows = [];

function getCustomerPaginationWindow(totalPages, activePage) {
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

function syncCustomerPaginationPill(instant = false) {
    const track = document.getElementById('pagi-track-cust');
    const lens = document.getElementById('pagi-lens-cust');
    if (!track || !lens) return;

    const activeDot = track.querySelector('.pagination-dot.is-active');
    if (!activeDot || activeDot.offsetWidth === 0) {
        lens.style.opacity = '0';
        return;
    }

    const targetX = activeDot.offsetLeft;
    const targetW = activeDot.offsetWidth;
    lens.style.width = targetW + 'px';

    if (instant) {
        lens.style.transition = 'none';
        lens.style.transform = `translate3d(${targetX}px, 0, 0)`;
        lens.style.opacity = '1';
        void lens.offsetWidth;
        lens.style.transition = '';
    } else {
        lens.style.opacity = '1';
        lens.style.transform = `translate3d(${targetX}px, 0, 0)`;
    }
}

function renderCustomerPage(page, instantPill = false) {
    const totalFiltered = custFilteredRows.length;
    const totalPages = Math.max(1, Math.ceil(totalFiltered / CUST_PAGE_SIZE));
    custCurrentPage = Math.min(Math.max(1, page || 1), totalPages);

    const start = (custCurrentPage - 1) * CUST_PAGE_SIZE;
    const end = Math.min(start + CUST_PAGE_SIZE, totalFiltered);

    custAllRows.forEach(tr => { tr.style.display = 'none'; });
    custFilteredRows.forEach((tr, idx) => {
        tr.style.display = (idx >= start && idx < end) ? '' : 'none';
    });

    const emptySearchRow = document.getElementById('cust-empty-search');
    if (emptySearchRow) {
        emptySearchRow.style.display = (custAllRows.length > 0 && totalFiltered === 0) ? '' : 'none';
    }

    const badge = document.getElementById('cust-count-badge');
    if (badge) badge.textContent = totalFiltered;

    const metaEl = document.getElementById('cust-total-count');
    if (metaEl) {
        if (totalFiltered === 0) {
            metaEl.textContent = 'Menampilkan 0 kontak';
        } else {
            metaEl.textContent = `Menampilkan ${start + 1}–${end} dari ${totalFiltered} kontak`;
        }
    }

    const track = document.getElementById('pagi-track-cust');
    if (track) {
        const windowItems = getCustomerPaginationWindow(totalPages, custCurrentPage);
        const newSig = windowItems.join(',');
        if (track.dataset.windowSig !== newSig) {
            track.dataset.windowSig = newSig;
            let lens = document.getElementById('pagi-lens-cust');
            if (!lens) {
                lens = document.createElement('span');
                lens.id = 'pagi-lens-cust';
                lens.className = 'wg-active-pill';
                lens.setAttribute('aria-hidden', 'true');
            }
            track.querySelectorAll('.pagination-dot, .pagination-gap').forEach(el => el.remove());
            if (!track.contains(lens)) track.appendChild(lens);

            windowItems.forEach(item => {
                if (item === 'gap') {
                    const gap = document.createElement('span');
                    gap.className = 'pagination-gap';
                    gap.setAttribute('aria-hidden', 'true');
                    gap.innerHTML = '&hellip;';
                    track.appendChild(gap);
                } else {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'pagination-dot';
                    btn.dataset.page = String(item);
                    btn.setAttribute('aria-label', `Halaman ${item}`);
                    btn.textContent = String(item);
                    btn.addEventListener('click', () => goToCustomerPage(item));
                    track.appendChild(btn);
                }
            });
        }

        track.querySelectorAll('.pagination-dot').forEach(dot => {
            const isActive = parseInt(dot.dataset.page, 10) === custCurrentPage;
            dot.classList.toggle('is-active', isActive);
            if (isActive) dot.setAttribute('aria-current', 'page');
            else dot.removeAttribute('aria-current');
        });

        requestAnimationFrame(() => syncCustomerPaginationPill(instantPill));
    }

    const prevBtn = document.getElementById('pagi-prev-cust');
    const nextBtn = document.getElementById('pagi-next-cust');
    if (prevBtn) prevBtn.disabled = (custCurrentPage <= 1);
    if (nextBtn) nextBtn.disabled = (custCurrentPage >= totalPages);
}

function goToCustomerPage(page) {
    renderCustomerPage(page, false);
    const workspace = document.getElementById('app-workspace');
    if (workspace) workspace.scrollTo({ top: 0, behavior: 'smooth' });
}

function filterCustomerTable(query) {
    const q = String(query || '').toLowerCase().trim();
    custFilteredRows = custAllRows.filter(tr => {
        if (!q) return true;
        const haystack = tr.dataset.search || '';
        return haystack.includes(q);
    });
    renderCustomerPage(1, false);
}

function initCustomerPagination() {
    custAllRows = Array.from(document.querySelectorAll('#customerTableBody tr.customer-row-item'));
    custFilteredRows = [...custAllRows];
    renderCustomerPage(1, true);
    window.addEventListener('resize', () => syncCustomerPaginationPill(true));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCustomerPagination);
} else {
    initCustomerPagination();
}

function openCustomerModal(id = '', name = '', phone = '') {
    const sandbox = document.getElementById('customer-modal-sandbox');
    const isEdit = Boolean(id);
    const actionUrl = isEdit ? 'index.php?page=pelanggan&action=update' : 'index.php?page=pelanggan&action=store';

    sandbox.innerHTML = `
        <div class="dialog-backdrop" onclick="this.remove()">
            <div class="dialog-panel" style="max-width: 440px;" onclick="event.stopPropagation()">
                <div class="dialog-head">
                    <span class="dialog-title">${isEdit ? 'Edit Pelanggan' : 'Pelanggan Baru'}</span>
                    <button type="button" class="btn btn-ghost" style="padding: 2px 6px;" onclick="this.closest('.dialog-backdrop').remove()">Esc</button>
                </div>
                <form action="${actionUrl}" method="POST">
                    ${isEdit ? `<input type="hidden" name="id_pelanggan" value="${id}">` : ''}
                    <div class="dialog-body" style="padding: 18px 22px; display: flex; flex-direction: column; gap: 14px;">
                        <div>
                            <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #0F172A; margin-bottom: 5px;">Nama Lengkap:</label>
                            <input type="text" name="nama_pelanggan" class="form-control" required placeholder="Contoh: Ibu Rina Kartika" value="${name}" minlength="2" maxlength="100" pattern="^[a-zA-Z\\s\\.\\'\\-]+$" title="Nama hanya boleh berisi huruf, spasi, titik, atau tanda hubung (min 2 karakter)">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.78rem; font-weight: 700; color: #0F172A; margin-bottom: 5px;">Nomor WhatsApp / HP:</label>
                            <input type="tel" name="no_telepon" class="form-control" required placeholder="Contoh: 081298765432" value="${phone}" oninput="this.value=this.value.replace(/[^0-9+]/g,'')" pattern="^(\\+62|62|08)[0-9]{8,13}$" title="Nomor HP Indonesia yang valid: diawali 08, 62, atau +62 (10-15 digit)">
                            <div style="font-size: 0.7rem; color: #64748B; margin-top: 4px;">Contoh: 08123456789 atau +628123456789</div>
                        </div>
                    </div>
                    <div class="dialog-foot">
                        <button type="button" class="btn btn-secondary" onclick="this.closest('.dialog-backdrop').remove()">Batal</button>
                        <button type="submit" class="btn btn-primary" style="background: #0284C7;">${isEdit ? 'Simpan Perubahan' : 'Simpan Pelanggan'}</button>
                    </div>
                </form>
            </div>
        </div>
    `;
}

function editCustomerModal(id, name, phone) {
    openCustomerModal(id, name, phone);
}
</script>
