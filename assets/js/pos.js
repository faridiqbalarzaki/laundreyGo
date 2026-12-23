/**
 * LaundryGo Aqua - POS Workstation Native Client Engine
 * 100% Identik dengan Video 1 & index.html
 */

(function() {
  'use strict';

  // --- 1. SVGs & ICON HELPERS ---
  function getCleanSvg(name, size = 16) {
    const s = size;
    switch (name) {
      case 'search':
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>`;
      case 'x':
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`;
      case 'check':
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;
      case 'clock':
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`;
      case 'trash':
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>`;
      case 'user-plus':
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>`;
      default:
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>`;
    }
  }

  function getSvgIcon(iconName) {
    switch (iconName) {
      case 'shirt':
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>`;
      case 'washing-machine':
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="20" x="3" y="2" rx="2"/><circle cx="12" cy="13" r="5"/><path d="M12 18a2.5 2.5 0 0 0 0-5"/><path d="M7 6h.01"/><path d="M11 6h.01"/></svg>`;
      case 'iron':
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19h16a2 2 0 0 0 2-2l-1.5-6.5A4 4 0 0 0 16.6 7H7a4 4 0 0 0-4 4v7a1 1 0 0 0 1 1z"/><path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/></svg>`;
      case 'zap':
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>`;
      case 'package':
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16.5 9.4-9-5.19M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>`;
      case 'bed':
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M12 4v6"/><path d="M2 18h20"/></svg>`;
      default:
        return `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>`;
    }
  }

  function escapeHtmlAttr(str) {
    if (str === null || str === undefined) return '';
    return String(str).replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function formatRp(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
  }

  function formatRpCompact(num) {
    const n = Math.round(Number(num) || 0);
    return (n > 0 && n % 1000 === 0) ? (n / 1000) + 'rb' : formatRp(n);
  }

  function formatNumberDots(num) {
    if (num === null || num === undefined || isNaN(num) || num === '') return '';
    const val = Math.round(Number(num));
    return val > 0 ? val.toLocaleString('id-ID') : '';
  }

  function parseNumberDots(str) {
    if (!str) return 0;
    const clean = String(str).replace(/[^0-9]/g, '');
    return parseInt(clean, 10) || 0;
  }

  function formatDateTime(dateInput) {
    const d = dateInput ? new Date(dateInput) : new Date();
    const day = String(d.getDate()).padStart(2, '0');
    const mon = String(d.getMonth() + 1).padStart(2, '0');
    const yr = d.getFullYear();
    const hr = String(d.getHours()).padStart(2, '0');
    const mn = String(d.getMinutes()).padStart(2, '0');
    return `${day}/${mon}/${yr} ${hr}:${mn}`;
  }

  // --- 2. POS STATE MANAGEMENT ---
  const rawServices = (window.POS_DATA && window.POS_DATA.services) || [];
  const rawCustomers = (window.POS_DATA && window.POS_DATA.customers) || [];

  // Build catalog from DB services (POS_DATA.services) — mendukung kg, pcs, pasang, m2
  function formatUnitLabel(unit) {
    const u = String(unit || 'kg').trim().toLowerCase();
    return u === 'm2' ? 'm²' : (u || 'kg');
  }

  function isDecimalUnit(unit) {
    const u = String(unit || 'kg').trim().toLowerCase();
    return u === 'kg' || u === 'm2';
  }

  function getStep3TitleByUnit(unit) {
    const u = String(unit || 'kg').trim().toLowerCase();
    if (u === 'm2') return 'Pilih Luas (m²)';
    if (u === 'pasang') return 'Pilih Jumlah Pasang';
    if (u === 'pcs') return 'Pilih Jumlah Item';
    return 'Pilih Berat Cucian';
  }

  function renderServiceAssetIcon(iconUrl, altText, size = 20) {
    const src = iconUrl || 'assets/img/services/cuci-setrika.svg';
    return `<img src="${escapeHtmlAttr(src)}" alt="${escapeHtmlAttr(altText || 'Layanan')}" width="${size}" height="${size}" style="display:block;object-fit:contain;">`;
  }

  function formatEstLabel(hours) {
    const h = parseInt(hours, 10) || 24;
    return h < 24 ? `${h} jam` : `${Math.ceil(h / 24)} hari`;
  }

  function isKilatRow(s) {
    const category = s.nama_kategori || '';
    return /kilat|express/i.test(s.nama_layanan) || /express/i.test(category);
  }

  function mapDirectService(s) {
    const hours = parseInt(s.estimasi_waktu, 10) || 24;
    const kilat = isKilatRow(s);
    const unitRaw = String(s.satuan || 'kg').trim().toLowerCase();
    return {
      id: s.id_layanan,
      name: s.nama_layanan,
      category: kilat ? 'Kilat' : (s.nama_kategori || (unitRaw === 'kg' ? 'Kiloan' : 'Satuan')),
      unit: unitRaw,
      unitLabel: s.unit_label || formatUnitLabel(unitRaw),
      isDecimal: isDecimalUnit(unitRaw),
      price: Math.round(parseFloat(s.harga) || 0),
      estHours: hours,
      estText: formatEstLabel(hours),
      iconUrl: s.ikon_url || 'assets/img/services/cuci-setrika.svg',
      iconBg: s.ikon_bg || '',
      isKilat: kilat,
      isSatuanGroup: false
    };
  }

  // Semua layanan kg, m2, dan pasang tampil sebagai tile mandiri; pcs dikelompokkan rapi di Cuci Satuan
  const directRows = rawServices.filter(s => String(s.satuan || 'kg').trim().toLowerCase() !== 'pcs');
  const satuanRows = rawServices
    .filter(s => String(s.satuan || '').trim().toLowerCase() === 'pcs')
    .map(s => ({
      id: s.id_layanan,
      name: s.nama_layanan,
      unit: 'pcs',
      unitLabel: 'pcs',
      price: Math.round(parseFloat(s.harga) || 0),
      estHours: parseInt(s.estimasi_waktu, 10) || 24,
      estText: formatEstLabel(s.estimasi_waktu),
      iconUrl: s.ikon_url || 'assets/img/services/satuan.svg',
      iconBg: s.ikon_bg || ''
    }))
    .sort((a, b) => {
      const aBed = /bed\s*cover/i.test(a.name) ? 0 : 1;
      const bBed = /bed\s*cover/i.test(b.name) ? 0 : 1;
      if (aBed !== bBed) return aBed - bBed;
      return String(a.id).localeCompare(String(b.id));
    });

  const SERVICES = directRows.map(mapDirectService);
  if (satuanRows.length > 0) {
    const prices = satuanRows.map(v => v.price);
    const minP = Math.min(...prices);
    const maxP = Math.max(...prices);
    SERVICES.push({
      id: 'satuan-group',
      name: 'Cuci Satuan',
      category: 'Satuan',
      unit: 'pcs',
      unitLabel: 'pcs',
      isDecimal: false,
      variants: satuanRows,
      minRate: minP,
      maxRate: maxP,
      price: minP,
      estHours: Math.max(...satuanRows.map(v => v.estHours)),
      estText: satuanRows[0].estText,
      iconUrl: (window.POS_DATA && window.POS_DATA.satuanIconUrl) || 'assets/img/services/satuan.svg',
      iconBg: 'rgba(16, 185, 129, 0.11)',
      isKilat: false,
      isSatuanGroup: true
    });
  }

  const defaultService = SERVICES.find(s => /cuci kering saja/i.test(s.name)) || SERVICES[0] || null;
  const defaultVariant = satuanRows.length > 0 ? satuanRows[0] : null;

  const STATE = {
    services: SERVICES,
    customers: rawCustomers.map(c => ({
      id: c.id_pelanggan,
      name: c.nama_pelanggan,
      phone: c.no_telepon || ''
    })),
    cartItems: [], // Multi-item cart
    posForm: {
      serviceId: defaultService ? defaultService.id : '',
      variantId: defaultVariant ? defaultVariant.id : '',
      variantPrice: defaultVariant ? defaultVariant.price : 0,
      weightStr: '',
      weightVal: 0,
      dirtyWeight: false,
      notes: [],
      customNote: '',
      isPaid: true,
      paymentMethod: 'Tunai',
      cashReceived: 0,
      selectedCustomer: null,
      customerNameInput: ''
    },
    justSwitchedService: false
  };

  function getActiveService() {
    return STATE.services.find(s => s.id === STATE.posForm.serviceId)
      || STATE.services[0]
      || { id: '', name: '-', unit: 'kg', unitLabel: 'kg', isDecimal: true, price: 0, estHours: 24, estText: '-', category: 'Kiloan', isKilat: false, isSatuanGroup: false, variants: null, iconUrl: 'assets/img/services/cuci-setrika.svg' };
  }

  function getPosTotals() {
    const activeSrv = getActiveService();
    const isSatuanGroup = Boolean(activeSrv.isSatuanGroup && activeSrv.variants && activeSrv.variants.length > 0);
    const isDecimal = Boolean(activeSrv.isDecimal);

    let weightVal = 0;
    const rawWeight = String(STATE.posForm.weightStr || '').trim();
    if (rawWeight !== '' && rawWeight !== '0') {
      if (!isDecimal) {
        weightVal = parseInt(rawWeight, 10) || 0;
        if (weightVal < 0) weightVal = 0;
      } else {
        const normalized = rawWeight.replace(',', '.');
        weightVal = parseFloat(normalized);
        if (isNaN(weightVal) || weightVal < 0) weightVal = 0;
      }
    }

    const appliedRate = isSatuanGroup ? STATE.posForm.variantPrice : activeSrv.price;
    const itemSubtotal = Math.round(weightVal * appliedRate);

    // Total tagihan gabungan dari seluruh cartItems jika ada, atau item saat ini jika cart kosong
    let totalTagihan = 0;
    if (STATE.cartItems && STATE.cartItems.length > 0) {
      totalTagihan = STATE.cartItems.reduce((acc, it) => acc + (it.subtotal || 0), 0);
    } else if (weightVal > 0) {
      totalTagihan = itemSubtotal;
    } else {
      totalTagihan = 0;
    }

    let presetMid = 20000;
    if (totalTagihan > 100000) presetMid = 150000;
    else if (totalTagihan > 50000) presetMid = 100000;
    else if (totalTagihan > 20000) presetMid = 50000;

    let kembalian = 0;
    let isUnderpaid = false;
    if (totalTagihan > 0 && STATE.posForm.isPaid && STATE.posForm.paymentMethod === 'Tunai') {
      kembalian = STATE.posForm.cashReceived - totalTagihan;
      if (kembalian < 0) isUnderpaid = true;
    }

    return {
      activeSrv,
      isSatuan: isSatuanGroup,
      isDecimal,
      weightVal,
      appliedRate,
      itemSubtotal,
      totalTagihan,
      kembalian,
      isUnderpaid,
      presetMid
    };
  }

  // --- 3. TOAST NOTIFICATIONS ---
  function showToast(message, type = 'info') {
    if (typeof window.showToast === 'function') {
      window.showToast(message, type);
      return;
    }
    const container = document.getElementById('toast-container');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = 'toast-alert is-visible';
    toast.style.cssText = 'background: #0F172A; color: #FFFFFF; padding: 10px 16px; border-radius: 10px; font-size: 0.84rem; font-weight: 600; box-shadow: 0 10px 25px rgba(0,0,0,0.2); pointer-events: auto; display: flex; align-items: center; gap: 8px; animation: toastEnter 0.25s ease-out;';
    toast.innerHTML = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#38BDF8" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> <span>${escapeHtmlAttr(message)}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(8px)';
      toast.style.transition = 'opacity 0.2s, transform 0.2s';
      setTimeout(() => toast.remove(), 250);
    }, 3200);
  }

  // --- 4. VIEW RENDERING (Identik dengan index.html) ---
  function renderPosWorkstation() {
    const root = document.getElementById('pos-app-root');
    if (!root) return;

    const {
      activeSrv,
      isSatuan,
      isDecimal,
      weightVal,
      appliedRate,
      itemSubtotal,
      totalTagihan,
      kembalian,
      isUnderpaid,
      presetMid
    } = getPosTotals();

    const switchAnimClass = STATE.justSwitchedService ? 'is-switching' : '';
    STATE.justSwitchedService = false;

    let effectiveEstHours = activeSrv.estHours || 24;
    if (STATE.cartItems && STATE.cartItems.length > 0) {
      const hasKilatCart = STATE.cartItems.some(it => it.isKilat);
      const maxCartEst = Math.max(...STATE.cartItems.map(it => Number(it.estHours) || 24));
      effectiveEstHours = hasKilatCart ? Math.min(maxCartEst, 6) : maxCartEst;
    }
    const effectiveEstText = formatEstLabel(effectiveEstHours);
    let estimasiText = effectiveEstHours <= 12
      ? `~${effectiveEstText} hari ini`
      : `~${effectiveEstText} ke depan`;

    const hasCustomer = Boolean(STATE.posForm.selectedCustomer);
    const activeCustName = STATE.posForm.selectedCustomer
      ? STATE.posForm.selectedCustomer.name
      : (STATE.posForm.customerNameInput && STATE.posForm.customerNameInput.trim() ? 'Belum Terdaftar' : 'Belum Dipilih');

    root.innerHTML = `
      <div class="pos-grid-container">
        <!-- KOLOM KIRI: ALUR TERPANDU (1 -> 2 -> 3 -> 4) -->
        <div class="pos-left-column">
          <!-- LANGKAH 1: DATA PELANGGAN -->
          <div class="pos-step-customer-card">
            <div class="pos-step-header">
              <span class="pos-step-title-wrap">
                <span class="pos-step-badge">1</span>
                <span class="pos-step-label">Data Pelanggan</span>
              </span>
              <span id="pos-cust-active-pill" class="pos-cust-active-pill ${!hasCustomer ? 'is-unselected' : ''}" title="Pelanggan terpilih">
                ${escapeHtmlAttr(activeCustName)}
              </span>
            </div>
            <div class="customer-bar-inline">
              <div class="customer-input-search-box">
                <input type="text" id="pos-cust-search" class="form-control" 
                  placeholder="Cari atau isi nama / no. HP pelanggan..." 
                  value="${STATE.posForm.selectedCustomer ? escapeHtmlAttr(STATE.posForm.selectedCustomer.name + ' (' + STATE.posForm.selectedCustomer.phone + ')') : escapeHtmlAttr(STATE.posForm.customerNameInput)}"
                  ${STATE.posForm.selectedCustomer ? 'readonly style="background:#f0f9ff;border-color:#bae6fd;color:#0369a1;font-weight:700;"' : ''}
                  autocomplete="off">
                <div class="autocomplete-float-list" id="pos-cust-dropdown" style="display:none; top: calc(100% + 4px);"></div>
              </div>

              <div class="customer-quick-actions" style="display:flex;gap:6px;">
                ${STATE.posForm.selectedCustomer ? `
                  <button type="button" class="btn btn-secondary" id="btn-unlock-cust" title="Ganti pelanggan" onclick="window.POS_APP_UNLOCK_CUST()">
                    Ganti
                  </button>
                ` : ''}
                <button type="button" class="btn btn-secondary" style="color: var(--primary);" id="btn-add-cust-trigger" title="Tambah pelanggan baru">
                  + Baru
                </button>
              </div>
            </div>
          </div>

          <!-- LANGKAH 2: PILIH LAYANAN -->
          <div>
            <div class="pos-step-header">
              <span class="pos-step-title-wrap">
                <span class="pos-step-badge">2</span>
                <span class="pos-step-label">Pilih Layanan</span>
              </span>
              <span class="pos-step-hint">Pilih 1 layanan utama</span>
            </div>

            <div class="services-tile-grid">
              ${STATE.services.map(srv => `
                  <div class="service-tile ${srv.id === STATE.posForm.serviceId ? 'active' : ''} ${srv.isKilat ? 'is-kilat' : ''} ${srv.isSatuanGroup ? 'is-satuan-wide' : ''}" data-srv-id="${srv.id}">
                    <div class="service-tile-left">
                      <div class="service-tile-icon" ${srv.iconBg ? `style="background: ${srv.iconBg};"` : ''}>
                        ${renderServiceAssetIcon(srv.iconUrl, srv.name, 20)}
                      </div>
                      <div>
                        <div class="service-tile-name">${escapeHtmlAttr(srv.name)}</div>
                        <div class="service-tile-rate">${srv.isSatuanGroup ? (srv.minRate === srv.maxRate ? `${formatRp(srv.minRate)}/${srv.unitLabel}` : `${formatRp(srv.minRate)} - ${formatRp(srv.maxRate)}/${srv.unitLabel}`) : `${formatRp(srv.price)}/${srv.unitLabel}`}</div>
                      </div>
                    </div>
                    <span class="service-tile-badge">${srv.estText}</span>
                  </div>
                `).join('')}
            </div>
          </div>

          <!-- LANGKAH 3 (KALKULATOR) & LANGKAH 4 (CATATAN) -->
          <div class="pos-input-split">
            <!-- LANGKAH 3: PILIH BERAT / JUMLAH / LUAS -->
            <div class="pos-split-step-col">
              <div class="pos-step-header">
                <span class="pos-step-title-wrap">
                  <span class="pos-step-badge">3</span>
                  <span class="pos-step-label">${getStep3TitleByUnit(activeSrv.unit)}</span>
                </span>
                <span class="pos-step-hint">Angka / Enter</span>
              </div>
              <div class="keypad-popover-shell">
                <div class="keypad-card-clean ${switchAnimClass}">
                  <div class="keypad-display-head">
                    <div class="keypad-head-meta">
                      <span class="keypad-service-name">${escapeHtmlAttr(isSatuan && activeSrv.variants ? (activeSrv.variants.find(v => v.id === STATE.posForm.variantId) || activeSrv.variants[0]).name : activeSrv.name)}</span>
                      <span id="keypad-rate-tag" class="keypad-rate-tag num-tabular">${formatRp(appliedRate)}/${activeSrv.unitLabel}</span>
                    </div>
                    <div class="keypad-readout-row">
                      <span id="keypad-weight-val" class="keypad-readout-num num-tabular" style="${!STATE.posForm.weightStr || weightVal <= 0 ? 'opacity: 0.45;' : ''}">${STATE.posForm.weightStr || '0'}</span>
                      <span class="keypad-readout-unit">${activeSrv.unitLabel}</span>
                    </div>
                    <div class="keypad-subtotal-bar">
                      <span class="keypad-subtotal-label">Subtotal</span>
                      <span id="keypad-subtotal-val" class="keypad-subtotal-val num-tabular">${formatRp(itemSubtotal)}</span>
                    </div>
                  </div>

                  <div class="keypad-hairline-grid" role="group" aria-label="Keypad timbangan cucian">
                    <button type="button" class="btn-numpad-cell" data-num="1">1</button>
                    <button type="button" class="btn-numpad-cell" data-num="2">2</button>
                    <button type="button" class="btn-numpad-cell" data-num="3">3</button>
                    <button type="button" class="btn-numpad-cell is-utility" data-action="backspace" title="Hapus satu digit" aria-label="Hapus digit">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 4H8l-7 8 7 8h13a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><line x1="18" y1="9" x2="12" y2="15"/><line x1="12" y1="9" x2="18" y2="15"/></svg>
                    </button>

                    <button type="button" class="btn-numpad-cell" data-num="4">4</button>
                    <button type="button" class="btn-numpad-cell" data-num="5">5</button>
                    <button type="button" class="btn-numpad-cell" data-num="6">6</button>
                    <button type="button" class="btn-numpad-cell is-utility" data-add="${isDecimal ? 0.5 : 1}" title="Tambah cepat">
                      +${isDecimal ? '0,5' : '1'}
                    </button>

                    <button type="button" class="btn-numpad-cell" data-num="7">7</button>
                    <button type="button" class="btn-numpad-cell" data-num="8">8</button>
                    <button type="button" class="btn-numpad-cell" data-num="9">9</button>
                    <button type="button" class="btn-numpad-cell is-utility" data-add="${isDecimal ? 1 : 2}" title="Tambah cepat">
                      +${isDecimal ? '1' : '2'}
                    </button>

                    ${!isDecimal
                      ? `<button type="button" class="btn-numpad-cell is-utility" data-add="-1" title="Kurangi 1">-1</button>`
                      : `<button type="button" class="btn-numpad-cell" data-num="," title="Koma desimal">,</button>`
                    }
                    <button type="button" class="btn-numpad-cell" data-num="0">0</button>
                    <button type="button" class="btn-numpad-cell is-clear" data-action="clear" title="Kosongkan angka">C</button>
                    <button type="button" class="btn-numpad-cell is-utility" data-add="5" title="Tambah 5">+5</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- LANGKAH 4: CATATAN (OPSIONAL) -->
            <div class="pos-split-step-col" id="pos-step-catatan-col">
              <div class="pos-step-header">
                <span class="pos-step-title-wrap">
                  <span class="pos-step-badge">4</span>
                  <span class="pos-step-label">Catatan (Opsional)</span>
                </span>
                <button type="button" class="pos-reset-btn" id="btn-reset-pos-form">
                  Reset
                </button>
              </div>
              <div class="pos-options-sheet">
                ${isSatuan && activeSrv.variants ? `
                  <div class="quiet-option-group" id="pos-satuan-group">
                    <span class="quiet-group-label">Item Satuan</span>
                    <div class="rate-segmented-pill" style="display: flex; flex-direction: column; gap: 6px; background: transparent; border: none; padding: 0; width: 100%;">
                      ${activeSrv.variants.map(v => `
                        <button type="button" class="rate-pill-btn ${STATE.posForm.variantId === v.id ? 'active' : ''}"
                          data-var-id="${v.id}" data-var-price="${v.price}"
                          style="display: flex; justify-content: space-between; align-items: center; gap: 8px; width: 100%; padding: 7px 11px; border-radius: 10px; border: 1px solid ${STATE.posForm.variantId === v.id ? '#0284c7' : '#e2e8f0'}; background: ${STATE.posForm.variantId === v.id ? '#f0f9ff' : '#ffffff'}; color: ${STATE.posForm.variantId === v.id ? '#0284c7' : '#334155'}; font-size: 0.78rem; font-weight: ${STATE.posForm.variantId === v.id ? '700' : '600'};">
                          <span style="display: inline-flex; align-items: center; gap: 7px;">
                            ${renderServiceAssetIcon(v.iconUrl, v.name, 16)}
                            <span>${escapeHtmlAttr(v.name)}</span>
                          </span>
                          <span class="num-tabular" style="font-weight: 700;">${formatRp(v.price)}</span>
                        </button>
                      `).join('')}
                    </div>
                  </div>
                ` : ''}
                <div class="quiet-option-group">
                  <span class="quiet-group-label">Catatan Cucian</span>
                  <div class="option-chips-container">
                    ${['Pisahkan Putih', 'Jangan Dilipat', 'Gantung'].map(note => {
                      const isChecked = STATE.posForm.notes.includes(note);
                      return `
                        <button type="button" class="chip-toggle ${isChecked ? 'active' : ''}"
                          data-note="${note}" aria-pressed="${isChecked}">
                          <span class="note-check-slot" style="display: contents;">${isChecked ? '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"/></svg>' : ''}</span>
                          <span>${note}</span>
                        </button>
                      `;
                    }).join('')}
                  </div>
                  <input type="text" id="pos-custom-note-input" class="form-control pos-custom-note-input"
                    placeholder="Catatan khusus (mis. kerah, noda)..."
                    value="${escapeHtmlAttr(STATE.posForm.customNote || '')}">
                </div>
              </div>
              <button type="button" class="keypad-submit-footer" id="btn-confirm-weight" style="width: 100%; height: 36px; min-height: 36px; padding: 0 12px; font-size: 0.78rem; border-radius: 10px; margin-top: 8px;">
                <span id="keypad-confirm-icon" class="keypad-icon-swap">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <span id="keypad-confirm-label">Terapkan ke Nota</span>
              </button>
            </div>
          </div>
        </div>

        <!-- KOLOM KANAN: NOTA LANGSUNG -->
        <div class="pos-right-column">
          <!-- 1. Header Nota -->
          <div class="receipt-header-row">
            <div class="receipt-title-wrap">
              <span class="receipt-main-text">Nota</span>
              <span id="receipt-cust-badge" class="receipt-cust-badge ${!hasCustomer ? 'is-unselected' : ''}">
                ${escapeHtmlAttr(activeCustName)}
              </span>
            </div>
            <button type="button" class="btn-receipt-reset" id="btn-clear-nota">Kosongkan</button>
          </div>

          <!-- 2. Kartu Rincian Layanan Terkunci (Multi-Layanan dalam 1 Nota) -->
          <div id="receipt-items-container" class="receipt-items-container" style="display: flex; flex-direction: column; gap: 8px;">
            ${STATE.cartItems.length > 0 ? `
              <div style="font-size: 0.72rem; font-weight: 700; color: #0284C7; margin-bottom: 2px; display: flex; align-items: center; justify-content: space-between;">
                <span>${STATE.cartItems.length} Layanan Terkunci</span>
                <span style="font-size: 0.68rem; color: var(--ink-muted);">+ Pilih layanan lagi untuk menambah</span>
              </div>
              ${STATE.cartItems.map((item, idx) => `
                <div class="receipt-item-box is-locked" style="border-left: 3px solid #0284C7;">
                  <div class="item-box-top-row">
                    <div class="item-desc-col">
                      <span class="item-name-heading" style="color: var(--ink);">${escapeHtmlAttr(item.name)}</span>
                      <span class="item-rate-caption num-tabular">
                        ${item.weight} ${formatUnitLabel(item.unit)} &times; ${formatRp(item.rate)}/${formatUnitLabel(item.unit)}
                      </span>
                    </div>
                    <div class="item-price-trash-wrap">
                      <span class="item-price-amount num-tabular" style="font-weight: 800; color: var(--ink);">${formatRp(item.subtotal)}</span>
                      <button type="button" class="btn-trash-item" onclick="window.removePosCartItem('${item.id}')" title="Hapus layanan ini">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                      </button>
                    </div>
                  </div>
                  ${(item.notes.length > 0 || item.customNote) ? `
                    <div class="item-sub-tags-row">
                      ${item.notes.map(n => `<span class="receipt-note-chip">${escapeHtmlAttr(n)}</span>`).join('')}
                      ${item.customNote ? `<span class="receipt-note-chip">${escapeHtmlAttr(item.customNote)}</span>` : ''}
                    </div>
                  ` : ''}
                </div>
              `).join('')}
            ` : (weightVal > 0 ? `
              <!-- Preview Item Saat Cart Belum Diterapkan tapi berat > 0 -->
              <div class="receipt-item-box is-preview" id="receipt-item-box" style="border: 1px dashed #CBD5E1;">
                <div class="item-box-top-row">
                  <div class="item-desc-col">
                    <span class="item-name-heading">${escapeHtmlAttr(isSatuan && activeSrv.variants ? (activeSrv.variants.find(v => v.id === STATE.posForm.variantId) || activeSrv.variants[0]).name : activeSrv.name)}</span>
                    <span class="item-rate-caption num-tabular">
                      <span id="receipt-item-weight" class="item-qty-readonly">${STATE.posForm.weightStr || weightVal}</span> ${activeSrv.unitLabel} &times; <span id="receipt-rate-caption">${formatRp(appliedRate)}/${activeSrv.unitLabel}</span>
                    </span>
                  </div>
                  <div class="item-price-trash-wrap">
                    <span class="item-price-amount num-tabular" id="receipt-item-price">${formatRp(itemSubtotal)}</span>
                  </div>
                </div>
                <div id="receipt-notes-chips" class="item-sub-tags-row">
                  ${STATE.posForm.notes.map(n => `<span class="receipt-note-chip">${escapeHtmlAttr(n)}</span>`).join('')}
                  ${STATE.posForm.customNote ? `<span class="receipt-note-chip">${escapeHtmlAttr(STATE.posForm.customNote)}</span>` : ''}
                </div>
                <div style="font-size: 0.72rem; color: #0284C7; font-weight: 600; margin-top: 6px; text-align: center;">
                  Klik "Terapkan ke Nota" untuk mengunci layanan ini
                </div>
              </div>
            ` : `
              <!-- Empty State Nota Bersih -->
              <div class="receipt-empty-state">
                <div style="width: 44px; height: 44px; border-radius: 50%; background: #E0F2FE; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; color: #0284C7;">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                  </svg>
                </div>
                <div style="font-size: 0.88rem; font-weight: 600; color: var(--ink); margin-bottom: 4px;">Nota Masih Kosong</div>
                <div style="font-size: 0.76rem; color: var(--ink-muted); line-height: 1.45; max-width: 240px;">
                  Pilih layanan terlebih dahulu, masukkan berat atau jumlah cucian, lalu terapkan ke nota.
                </div>
              </div>
            `)}
          </div>

          <div class="receipt-sticky-bottom">
          <!-- 3. Panel Total Tagihan Ice-Blue -->
          <div class="total-summary-card">
            <div class="total-sla-row">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span>Selesai: ${estimasiText}</span>
            </div>
            <div class="total-sum-row">
              <span class="total-sum-label">Total tagihan</span>
              <span class="total-sum-huge num-tabular" id="receipt-total-val">${formatRp(totalTagihan)}</span>
            </div>
          </div>

          <!-- 5. Segmented Toggle Bayar Sekarang vs Bayar Saat Ambil -->
          <div class="pay-timing-toggle">
            <button type="button" class="pay-timing-btn ${STATE.posForm.isPaid ? 'active' : ''}" data-is-paid="true">
              Bayar sekarang
            </button>
            <button type="button" class="pay-timing-btn ${!STATE.posForm.isPaid ? 'active' : ''}" data-is-paid="false">
              Bayar saat ambil
            </button>
          </div>

          <!-- 6. Metode Pembayaran 3 Kolom -->
          ${STATE.posForm.isPaid ? `
            <div class="payment-options-grid">
              ${['Tunai', 'Transfer', 'E-Wallet'].map(m => `
                <button type="button" class="pay-method-pill ${STATE.posForm.paymentMethod === m ? 'active' : ''}" data-method="${m}">
                  ${m}
                </button>
              `).join('')}
            </div>

            <!-- 7. Presets Uang Tunai -->
            ${STATE.posForm.paymentMethod === 'Tunai' ? `
              ${(() => {
                const isExactActive = STATE.posForm.cashReceived === totalTagihan && totalTagihan > 0;
                const isMidActive = STATE.posForm.cashReceived === presetMid && !isExactActive;
                const isMaxActive = STATE.posForm.cashReceived === 100000 && !isExactActive && !isMidActive;
                return `
                  <div class="cash-presets-row" role="radiogroup" aria-label="Preset Nominal Pembayaran">
                    <button type="button" class="preset-cash-chip ${isExactActive ? 'active is-exact' : ''}" id="btn-preset-exact" data-cash-mode="exact" title="Bayar Uang Pas">
                      Uang pas
                    </button>
                    <button type="button" id="preset-mid-chip" class="preset-cash-chip ${isMidActive ? 'active' : ''}" data-preset="${presetMid}" data-cash-mode="mid" title="Preset Rp ${formatNumberDots(presetMid)}">
                      Rp ${formatNumberDots(presetMid)}
                    </button>
                    <button type="button" class="preset-cash-chip ${isMaxActive ? 'active' : ''}" data-preset="100000" data-cash-mode="max" title="Preset Rp 100.000">
                      Rp 100.000
                    </button>
                  </div>
                `;
              })()}

              <!-- Input Nominal Tunai Manual Terformat -->
              <div class="cash-input-group-modern" id="cash-input-group">
                <span class="cash-input-prefix font-mono">Rp</span>
                <input type="text" inputmode="numeric" 
                  class="form-control num-tabular font-mono cash-input-formatted" 
                  id="pos-cash-input"
                  placeholder="0" 
                  value="${STATE.posForm.cashReceived > 0 ? formatNumberDots(STATE.posForm.cashReceived) : ''}" 
                  autocomplete="off"
                  spellcheck="false">
                ${STATE.posForm.cashReceived > 0 ? `
                  <button type="button" class="btn-clear-cash-input" id="btn-clear-cash-input" title="Kosongkan nominal">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                  </button>
                ` : ''}
              </div>

              <!-- 8. Bar Kembalian Mint -->
              <div class="kembalian-mint-strip ${isUnderpaid ? 'is-underpaid' : ''}" id="receipt-kembalian-strip">
                <span id="receipt-kembalian-label">${isUnderpaid ? 'Uang Masih Kurang' : 'Kembalian'}</span>
                <span class="num-tabular font-mono" id="receipt-kembalian-val">
                  ${isUnderpaid ? '-' + formatRp(Math.abs(kembalian)) : formatRp(kembalian)}
                </span>
              </div>
            ` : `
              <div style="background: var(--primary-light); color: var(--primary-hover); padding: 0.5rem 0.8rem; border-radius: var(--radius-md); font-size: 0.78rem; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Pembayaran ${STATE.posForm.paymentMethod} otomatis ditandai lunas.</span>
              </div>
            `}
          ` : `
            <div style="background: var(--danger-bg); color: var(--danger-text); padding: 0.5rem 0.8rem; border-radius: var(--radius-md); font-size: 0.78rem; font-weight: 600;">
              Pesanan dicatat sebagai piutang. Tagihan dilunasi saat penyerahan cucian.
            </div>
          `}

          <!-- 9. Tombol Simpan & Cetak Nota -->
          <button type="button" id="btn-submit-nota" class="btn-submit-nota" ${STATE.cartItems.length === 0 ? "disabled" : ""}>
            <span>Simpan & cetak nota</span>
          </button>
          </div>
        </div>
      </div>

      <!-- Sticky Floating Checkout Bar untuk Mobile -->
      <div class="pos-mobile-checkout-bar" id="pos-mobile-checkout-bar">
        <div class="pos-mobile-checkout-info">
          <span class="pos-mobile-checkout-total font-mono">${formatRp(totalTagihan)}</span>
          <span class="pos-mobile-checkout-sub">${STATE.posForm.weightStr || weightVal} ${activeSrv.unitLabel} • ${escapeHtmlAttr(activeSrv.name)}</span>
        </div>
        <button type="button" class="pos-mobile-checkout-btn" onclick="document.querySelector('.pos-right-column')?.scrollIntoView({ behavior: 'smooth', block: 'start' })">
          <span>Buka Nota &amp; Bayar</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
      </div>
    `;

    bindPosEvents();
    // Lock submit button jika keranjang kosong
    const btnSubmit = document.getElementById('btn-submit-nota');
    if (btnSubmit) {
      btnSubmit.disabled = !(STATE.cartItems && STATE.cartItems.length > 0);
    }
    setupMobileCheckoutBarVisibility();
  }

  let mobileBarObserver = null;
  function setupMobileCheckoutBarVisibility() {
    if (mobileBarObserver) {
      mobileBarObserver.disconnect();
      mobileBarObserver = null;
    }
    const bar = document.getElementById('pos-mobile-checkout-bar');
    const notaCol = document.querySelector('.pos-right-column');
    if (!bar || !notaCol || typeof IntersectionObserver === 'undefined') return;

    mobileBarObserver = new IntersectionObserver((entries) => {
      const entry = entries[0];
      if (!entry) return;
      bar.classList.toggle('is-hidden-by-nota', entry.isIntersecting);
    }, { threshold: 0.12 });
    mobileBarObserver.observe(notaCol);
  }

  // --- 5. EVENT BINDINGS & CLIENT FLOW ---
  function bindPosEvents() {
    // Layanan Tiles
    document.querySelectorAll('.service-tile').forEach(tile => {
      tile.addEventListener('click', () => {
        const id = tile.getAttribute('data-srv-id');
        const srv = STATE.services.find(s => s.id === id);
        if (!srv) return;
        STATE.posForm.serviceId = srv.id;
        if (!STATE.posForm.dirtyWeight) {
          STATE.posForm.weightStr = '';
          STATE.posForm.weightVal = 0;
        }
        STATE.justSwitchedService = true;
        renderPosWorkstation();
      });
    });

    // Satuan Variant Pills
    document.querySelectorAll('.rate-pill-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        STATE.posForm.variantId = btn.getAttribute('data-var-id');
        STATE.posForm.variantPrice = parseInt(btn.getAttribute('data-var-price'), 10) || 0;
        renderPosWorkstation();
      });
    });

    // Numpad Buttons
    document.querySelectorAll('.btn-numpad-cell').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const num = btn.getAttribute('data-num');
        const action = btn.getAttribute('data-action');
        const add = btn.getAttribute('data-add');

        if (num !== null) {
          handleNumpad(num);
        } else if (action === 'backspace') {
          handleNumpad('backspace');
        } else if (action === 'clear') {
          STATE.posForm.weightStr = '';
          STATE.posForm.weightVal = 0;
          renderPosWorkstation();
        } else if (add !== null) {
          addQuickWeight(parseFloat(add));
        }
      });
    });

    // Confirm weight to nota
    const btnConfirm = document.getElementById('btn-confirm-weight');
    if (btnConfirm) {
      btnConfirm.addEventListener('click', () => {
        applyCurrentServiceToNota();
      });
    }

    // Reset Form
    const btnReset = document.getElementById('btn-reset-pos-form');
    if (btnReset) btnReset.addEventListener('click', resetPosForm);

    const btnClearNota = document.getElementById('btn-clear-nota');
    if (btnClearNota) btnClearNota.addEventListener('click', resetPosForm);

    const btnTrash = document.getElementById('btn-trash-pos');
    if (btnTrash) btnTrash.addEventListener('click', resetPosForm);

    // Note Chips
    document.querySelectorAll('.chip-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        const note = btn.getAttribute('data-note');
        const idx = STATE.posForm.notes.indexOf(note);
        if (idx >= 0) {
          STATE.posForm.notes.splice(idx, 1);
        } else {
          STATE.posForm.notes.push(note);
        }
        renderPosWorkstation();
      });
    });

    // Custom Note Input
    const noteInput = document.getElementById('pos-custom-note-input');
    if (noteInput) {
      noteInput.addEventListener('input', (e) => {
        STATE.posForm.customNote = e.target.value;
        const chipsSlot = document.getElementById('receipt-notes-chips');
        if (chipsSlot) {
          chipsSlot.innerHTML = `
            ${STATE.posForm.notes.map(n => `<span class="receipt-note-chip">${escapeHtmlAttr(n)}</span>`).join('')}
            ${STATE.posForm.customNote ? `<span class="receipt-note-chip">${escapeHtmlAttr(STATE.posForm.customNote)}</span>` : ''}
          `;
        }
      });
    }

    // Customer Autocomplete Search
    const custSearch = document.getElementById('pos-cust-search');
    const custDropdown = document.getElementById('pos-cust-dropdown');
    if (custSearch && custDropdown) {
      custSearch.addEventListener('input', (e) => {
        const rawVal = e.target.value;
        const cleanTyped = rawVal.trim();
        const query = cleanTyped.toLowerCase();
        STATE.posForm.customerNameInput = rawVal;
        STATE.posForm.selectedCustomer = null;

        const pill = document.getElementById('pos-cust-active-pill');
        const badge = document.getElementById('receipt-cust-badge');
        if (query.length > 0) {
          if (pill) { pill.textContent = 'Belum Terdaftar'; pill.classList.add('is-unselected'); }
          if (badge) { badge.textContent = 'Belum Terdaftar'; badge.classList.add('is-unselected'); }
        } else {
          if (pill) { pill.textContent = 'Belum Dipilih'; pill.classList.add('is-unselected'); }
          if (badge) { badge.textContent = 'Belum Dipilih'; badge.classList.add('is-unselected'); }
        }

        if (query.length < 1) {
          custDropdown.style.display = 'none';
          return;
        }

        const matches = STATE.customers.filter(c =>
          c.name.toLowerCase().includes(query) || c.phone.includes(query)
        );

        if (matches.length === 0) {
          custDropdown.innerHTML = `
            <div class="dropdown-item-empty" style="padding: 10px 12px; font-size: 0.8rem; color: var(--ink-muted);">
              Tidak ada pelanggan cocok.
              <button type="button" id="quick-create-cust" style="width: 100%; margin-top: 6px; padding: 6px 10px; border-radius: 8px; border: 1px solid #BAE6FD; background: #F0F9FF; color: #0284C7; font-weight: 700; font-size: 0.78rem; cursor: pointer; text-align: left;">
                + Daftarkan '${escapeHtmlAttr(cleanTyped)}' (Isi No. HP)
              </button>
            </div>
          `;
          custDropdown.style.display = 'block';
          document.getElementById('quick-create-cust')?.addEventListener('click', () => {
            custDropdown.style.display = 'none';
            openNewCustomerModal(cleanTyped);
          });
        } else {
          custDropdown.innerHTML = matches.map(c => `
            <div class="dropdown-item" data-cust-id="${c.id}" style="padding: 8px 12px; cursor: pointer; border-bottom: 1px solid var(--line); font-size: 0.82rem;">
              <strong style="color: var(--ink);">${escapeHtmlAttr(c.name)}</strong>
              <span style="color: var(--ink-muted); font-size: 0.74rem; margin-left: 6px;">(${escapeHtmlAttr(c.phone || '-')})</span>
            </div>
          `).join('');
          custDropdown.style.display = 'block';

          custDropdown.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', () => {
              const cId = item.getAttribute('data-cust-id');
              const found = STATE.customers.find(c => c.id === cId);
              if (found) {
                STATE.posForm.selectedCustomer = found;
                STATE.posForm.customerNameInput = found.name;
                custSearch.value = `${found.name} (${found.phone})`;
                custDropdown.style.display = 'none';
                renderPosWorkstation();
              }
            });
          });
        }
      });
    }

    // Trigger New Customer Modal (bawa teks ketikan jika sudah ada)
    const btnAddCust = document.getElementById('btn-add-cust-trigger');
    if (btnAddCust) {
      btnAddCust.addEventListener('click', () => {
        const preset = !STATE.posForm.selectedCustomer ? (STATE.posForm.customerNameInput || '').trim() : '';
        openNewCustomerModal(preset);
      });
    }

    // Pay Timing (Bayar Sekarang vs Nanti)
    document.querySelectorAll('.pay-timing-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const isPaid = btn.getAttribute('data-is-paid') === 'true';
        STATE.posForm.isPaid = isPaid;
        renderPosWorkstation();
      });
    });

    // Payment Method Pills
    document.querySelectorAll('.pay-method-pill').forEach(btn => {
      btn.addEventListener('click', () => {
        const method = btn.getAttribute('data-method');
        STATE.posForm.paymentMethod = method;
        renderPosWorkstation();
      });
    });

    // Helper untuk update visual cash UI (Input, Chip Preset, Kembalian) tanpa full rerender
    function updateCashUI(amt, skipInputVal = false) {
      const { totalTagihan, presetMid } = getPosTotals();
      const cashInput = document.getElementById('pos-cash-input');
      if (cashInput && !skipInputVal) {
        cashInput.value = amt > 0 ? formatNumberDots(amt) : '';
      }

      // Update clear button
      let clearBtn = document.getElementById('btn-clear-cash-input');
      const group = document.getElementById('cash-input-group');
      if (amt > 0) {
        if (!clearBtn && group) {
          clearBtn = document.createElement('button');
          clearBtn.type = 'button';
          clearBtn.className = 'btn-clear-cash-input';
          clearBtn.id = 'btn-clear-cash-input';
          clearBtn.title = 'Kosongkan nominal';
          clearBtn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
          clearBtn.addEventListener('click', clearCash);
          group.appendChild(clearBtn);
        }
      } else if (clearBtn) {
        clearBtn.remove();
      }

      // Sync active classes with spring pop
      const isExact = amt === totalTagihan && totalTagihan > 0;
      const isMid = amt === presetMid && !isExact;
      const isMax = amt === 100000 && !isExact && !isMid;

      const btnExact = document.getElementById('btn-preset-exact');
      const btnMid = document.getElementById('preset-mid-chip');
      const btnMax = document.querySelector('.preset-cash-chip[data-cash-mode="max"]') || document.querySelector('.preset-cash-chip[data-preset="100000"]');

      if (btnExact) {
        btnExact.classList.toggle('active', isExact);
        btnExact.classList.toggle('is-exact', isExact);
      }
      if (btnMid) btnMid.classList.toggle('active', isMid);
      if (btnMax) btnMax.classList.toggle('active', isMax);

      // Kembalian calculation
      const diff = amt - totalTagihan;
      const strip = document.getElementById('receipt-kembalian-strip');
      const valSpan = document.getElementById('receipt-kembalian-val');
      const lblSpan = document.getElementById('receipt-kembalian-label');
      const submitBtn = document.getElementById('btn-submit-nota');

      if (valSpan) {
        valSpan.classList.remove('kembalian-pulse');
        void valSpan.offsetWidth; // trigger reflow
        valSpan.classList.add('kembalian-pulse');
      }

      if (diff < 0) {
        if (strip) strip.classList.add('is-underpaid');
        if (lblSpan) lblSpan.textContent = 'Uang Masih Kurang';
        if (valSpan) valSpan.textContent = '-' + formatRp(Math.abs(diff));
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.style.opacity = '0.5';
          submitBtn.style.cursor = 'not-allowed';
        }
      } else {
        if (strip) strip.classList.remove('is-underpaid');
        if (lblSpan) lblSpan.textContent = 'Kembalian';
        if (valSpan) valSpan.textContent = formatRp(diff);
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.style.opacity = '1';
          submitBtn.style.cursor = 'pointer';
        }
      }
    }

    function clearCash() {
      STATE.posForm.cashReceived = 0;
      updateCashUI(0);
      const cashInput = document.getElementById('pos-cash-input');
      if (cashInput) cashInput.focus();
    }

    // Cash Preset Buttons
    const btnExact = document.getElementById('btn-preset-exact');
    if (btnExact) {
      btnExact.addEventListener('click', () => {
        const { totalTagihan } = getPosTotals();
        STATE.posForm.cashReceived = totalTagihan;
        updateCashUI(totalTagihan);
      });
    }

    document.querySelectorAll('.preset-cash-chip[data-preset]').forEach(btn => {
      btn.addEventListener('click', () => {
        const amt = parseInt(btn.getAttribute('data-preset'), 10);
        STATE.posForm.cashReceived = amt;
        updateCashUI(amt);
      });
    });

    const clearBtnInit = document.getElementById('btn-clear-cash-input');
    if (clearBtnInit) {
      clearBtnInit.addEventListener('click', clearCash);
    }

    // Manual Cash Input with Live Thousand Separator Masking
    const cashInput = document.getElementById('pos-cash-input');
    if (cashInput) {
      cashInput.addEventListener('input', (e) => {
        const raw = e.target.value.replace(/[^0-9]/g, '');
        const amt = raw ? parseInt(raw, 10) : 0;
        STATE.posForm.cashReceived = amt;

        // Preserve cursor position during live-masking
        const prevLen = e.target.value.length;
        const prevPos = e.target.selectionStart || 0;
        const formatted = amt > 0 ? formatNumberDots(amt) : '';
        e.target.value = formatted;

        const newLen = formatted.length;
        const newPos = Math.max(0, prevPos + (newLen - prevLen));
        e.target.setSelectionRange(newPos, newPos);

        updateCashUI(amt, true);
      });
    }

    // Submit Order Button
    const btnSubmit = document.getElementById('btn-submit-nota');
    if (btnSubmit) {
      btnSubmit.addEventListener('click', submitPosOrder);
    }
  }

  // --- 6. NUMPAD & CALCULATOR ACTIONS ---
  function handleNumpad(key) {
    const activeSrv = getActiveService();
    const isDecimal = Boolean(activeSrv.isDecimal);

    if (key === 'backspace') {
      let str = String(STATE.posForm.weightStr || '');
      STATE.posForm.weightStr = str.slice(0, -1);
      if (!STATE.posForm.weightStr) STATE.posForm.weightStr = '0';
    } else if (key === ',' || key === '.') {
      if (!isDecimal) return;
      let str = String(STATE.posForm.weightStr || '0');
      if (!str.includes(',')) STATE.posForm.weightStr = str + ',';
    } else {
      let str = String(STATE.posForm.weightStr || '');
      if (str === '0' || (str === '1' && !STATE.posForm.dirtyWeight)) {
        STATE.posForm.weightStr = key;
      } else {
        STATE.posForm.weightStr += key;
      }
      STATE.posForm.dirtyWeight = true;
    }

    renderPosWorkstation();
  }

  function addQuickWeight(amount) {
    const activeSrv = getActiveService();
    const isDecimal = Boolean(activeSrv.isDecimal);
    let cur = !isDecimal
      ? parseInt(STATE.posForm.weightStr || '0', 10)
      : parseFloat(String(STATE.posForm.weightStr || '0').replace(',', '.'));
    if (isNaN(cur)) cur = 0;
    cur = Math.round((cur + amount) * 100) / 100;
    const minVal = isDecimal ? 0.5 : 1;
    if (cur < minVal) cur = minVal;

    STATE.posForm.weightStr = !isDecimal ? String(Math.round(cur)) : String(cur).replace('.', ',');
    STATE.posForm.dirtyWeight = true;
    renderPosWorkstation();
  }

  function applyCurrentServiceToNota() {
    const { activeSrv, isSatuan, weightVal, appliedRate, itemSubtotal } = getPosTotals();
    if (weightVal <= 0) {
      showToast('Silakan masukkan jumlah/berat cucian lebih dari 0 terlebih dahulu.', 'warning', 'Perhatian');
      const numpad = document.querySelector('.keypad-hairline-grid');
      if (numpad) {
        numpad.classList.add('is-invalid-shake');
        setTimeout(() => numpad.classList.remove('is-invalid-shake'), 600);
      }
      return false;
    }

    const variant = isSatuan && activeSrv.variants
      ? (activeSrv.variants.find(v => v.id === STATE.posForm.variantId) || activeSrv.variants[0])
      : null;

    const itemUnit = variant ? variant.unit : activeSrv.unit;
    const itemUnitLabel = formatUnitLabel(itemUnit);

    const newItem = {
      id: 'it_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
      serviceId: activeSrv.id,
      dbId: variant ? variant.id : activeSrv.id,
      name: variant ? variant.name : activeSrv.name,
      unit: itemUnit,
      unitLabel: itemUnitLabel,
      weight: weightVal,
      rate: appliedRate,
      subtotal: itemSubtotal,
      notes: [...STATE.posForm.notes],
      customNote: (STATE.posForm.customNote || '').trim(),
      estHours: variant ? variant.estHours : (activeSrv.estHours || 24),
      isKilat: activeSrv.isKilat
    };

    STATE.cartItems.push(newItem);

    // Auto update cash received jika pas atau belum diisi
    const newTotal = STATE.cartItems.reduce((acc, it) => acc + it.subtotal, 0);
    if (STATE.posForm.paymentMethod === 'Tunai' && (STATE.posForm.cashReceived < newTotal || STATE.posForm.cashReceived === 0)) {
      STATE.posForm.cashReceived = newTotal;
    }

    // Reset weight dan notes agar kasir siap memilih layanan berikutnya
    STATE.posForm.weightStr = '';
    STATE.posForm.weightVal = 0;
    STATE.posForm.dirtyWeight = false;
    STATE.posForm.notes = [];
    STATE.posForm.customNote = '';

    showToast(`Layanan ${newItem.name} (${newItem.weight} ${itemUnitLabel}) dikunci ke nota.`, 'success', 'Item Ditambahkan');
    const btnSubmit = document.getElementById('btn-submit-nota');
    if (btnSubmit) btnSubmit.disabled = false;
    renderPosWorkstation();
    return true;
  }

  window.removePosCartItem = function(itemId) {
    STATE.cartItems = STATE.cartItems.filter(it => it.id !== itemId);
    const newTotal = STATE.cartItems.reduce((acc, it) => acc + it.subtotal, 0);
    if (newTotal === 0) {
      STATE.posForm.cashReceived = 0;
    } else if (STATE.posForm.cashReceived > newTotal) {
      STATE.posForm.cashReceived = newTotal;
    }
    showToast('Layanan dihapus dari nota.', 'info', 'Nota Diperbarui');
    renderPosWorkstation();
  };

  function resetPosForm(skipToast = false) {
    STATE.cartItems = [];
    STATE.posForm.serviceId = defaultService ? defaultService.id : '';
    STATE.posForm.variantId = defaultVariant ? defaultVariant.id : '';
    STATE.posForm.variantPrice = defaultVariant ? defaultVariant.price : 0;
    STATE.posForm.weightStr = '';
    STATE.posForm.weightVal = 0;
    STATE.posForm.dirtyWeight = false;
    STATE.posForm.notes = [];
    STATE.posForm.customNote = '';
    STATE.posForm.isPaid = true;
    STATE.posForm.paymentMethod = 'Tunai';
    STATE.posForm.cashReceived = 0;
    STATE.posForm.selectedCustomer = null;
    STATE.posForm.customerNameInput = '';
    renderPosWorkstation();
    if (!skipToast) {
      showToast('Form kasir & rincian nota telah dikosongkan.', 'info', 'Form Dikosongkan');
    }
  }

  // --- 7. SUBMIT PESANAN VIA AJAX ---
  function submitPosOrder() {
    // GERBANG 1: Validasi Pelanggan (Wajib terdaftar dengan No. HP valid)
    if (!STATE.posForm.selectedCustomer) {
      const typedName = (STATE.posForm.customerNameInput || '').trim();
      const dropdown = document.getElementById('pos-cust-dropdown');
      if (dropdown) dropdown.style.display = 'none';

      if (typedName.length > 0) {
        showToast(`Pelanggan '${typedName}' belum terdaftar. Lengkapi nomor WhatsApp terlebih dahulu.`, 'warning', 'Pelanggan Belum Terdaftar');
        openNewCustomerModal(typedName);
      } else {
        showToast('Silakan pilih pelanggan terdaftar atau klik + Baru terlebih dahulu!', 'warning', 'Data Pelanggan Kosong');
        const custInput = document.getElementById('pos-cust-search');
        if (custInput) {
          custInput.focus();
          custInput.classList.add('is-invalid-shake');
          setTimeout(() => custInput.classList.remove('is-invalid-shake'), 600);
        }
      }
      return;
    }

    const { activeSrv, weightVal, totalTagihan } = getPosTotals();

    // GERBANG 2: Validasi Keranjang / Layanan & Berat
    // Wajib ada item di nota
    if (!STATE.cartItems || STATE.cartItems.length === 0) {
      // Jika user sudah input berat tapi belum apply, beri pesan jelas
      if (weightVal > 0) {
        showToast('Berat belum dikunci ke nota. Tekan "Terapkan ke Nota" terlebih dahulu.', 'warning', 'Layanan Belum Dikunci');
      } else {
        showToast('Silakan masukkan berat cucian dan tekan "Terapkan ke Nota" terlebih dahulu!', 'warning', 'Layanan & Berat Kosong');
      }
      const numpad = document.querySelector('.keypad-hairline-grid');
      if (numpad) {
        numpad.classList.add('is-invalid-shake');
        setTimeout(() => numpad.classList.remove('is-invalid-shake'), 600);
      }
      return;
    }

    const currentTotals = getPosTotals();
    const finalTotal = currentTotals.totalTagihan;

    if (finalTotal <= 0 || !STATE.cartItems || STATE.cartItems.length === 0) {
      showToast('Rincian nota masih kosong. Masukkan berat cucian terlebih dahulu!', 'warning', 'Nota Kosong');
      return;
    }

    // GERBANG 3: Validasi Pembayaran Tunai
    if (STATE.posForm.isPaid && STATE.posForm.paymentMethod === 'Tunai') {
      if (STATE.posForm.cashReceived < finalTotal) {
        showToast('Uang tunai yang dibayarkan kurang dari total tagihan!', 'error', 'Uang Kurang');
        const cashInput = document.getElementById('pos-cash-input');
        if (cashInput) {
          cashInput.focus();
          cashInput.classList.add('is-invalid-shake');
          setTimeout(() => cashInput.classList.remove('is-invalid-shake'), 600);
        }
        return;
      }
    }

    let itemsToSend = [];
    let isAnyKilat = false;
    let allNotes = [];

    itemsToSend = STATE.cartItems.map(it => {
      if (it.isKilat) isAnyKilat = true;
      const noteStr = it.notes.concat(it.customNote ? [it.customNote] : []).join(', ');
      if (noteStr) allNotes.push(`${it.name}: ${noteStr}`);
      return {
        id_layanan: it.dbId,
        jumlah: it.weight
      };
    });

    const custId = STATE.posForm.selectedCustomer ? STATE.posForm.selectedCustomer.id : '';
    const custName = STATE.posForm.selectedCustomer 
      ? STATE.posForm.selectedCustomer.name 
      : STATE.posForm.customerNameInput.trim();
    const custPhone = STATE.posForm.selectedCustomer 
      ? (STATE.posForm.selectedCustomer.phone || '-') 
      : '-';

    // Prepare JSON payload for PosController::store
    const payload = {
      id_pelanggan: custId,
      nama_pelanggan_baru: custId ? '' : custName,
      no_telepon_baru: custId ? '' : custPhone,
      catatan_khusus: allNotes.join(' | '),
      is_kilat: isAnyKilat,
      bayar_sekarang: STATE.posForm.isPaid ? 1 : 0,
      // Untuk Transfer/E-Wallet nominal dianggap pas sebesar total tagihan (otomatis lunas)
      jumlah_bayar: !STATE.posForm.isPaid
        ? 0
        : (STATE.posForm.paymentMethod === 'Tunai' ? STATE.posForm.cashReceived : finalTotal),
      id_metode: STATE.posForm.isPaid 
        ? (STATE.posForm.paymentMethod === 'Tunai' ? 'MET-01' : (STATE.posForm.paymentMethod === 'Transfer' ? 'MET-02' : 'MET-03'))
        : 'MET-04',
      items: itemsToSend
    };

    const submitBtn = document.getElementById('btn-submit-nota');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Menyimpan transaksi...</span>';
    }

    const storeUrl = (window.POS_DATA && window.POS_DATA.storeUrl) || 'index.php?page=pos&action=store';

    fetch(storeUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(payload)
    })
    .then(async (r) => {
      const res = await r.json().catch(() => ({}));
      if (!r.ok || res.success === false) {
        throw new Error(res.message || 'Gagal menyimpan transaksi pesanan.');
      }
      return res;
    })
    .then(res => {
      const orderCode = res.id_pesanan || 'LG-' + Date.now().toString().slice(-6);
      showToast(`Pesanan ${orderCode} berhasil disimpan & siap diproses.`, 'success', 'Transaksi Berhasil');

      const orderForPrint = {
        code: orderCode,
        createdAt: new Date().toISOString(),
        cashier: (window.POS_DATA && window.POS_DATA.cashierName) || 'Siti Rahayu',
        customerName: custName,
        customerPhone: custPhone,
        items: [...STATE.cartItems],
        serviceName: STATE.cartItems.length === 1 ? STATE.cartItems[0].name : `${STATE.cartItems.length} Layanan Laundry`,
        weight: STATE.cartItems.reduce((acc, it) => acc + it.weight, 0),
        weightSummary: STATE.cartItems.map(it => `${it.weight} ${formatUnitLabel(it.unit)}`).join(' + '),
        unit: 'kg',
        rate: 0,
        subtotal: finalTotal,
        notes: allNotes,
        status: 'antrean',
        isKilat: isAnyKilat,
        isPaid: STATE.posForm.isPaid,
        paymentMethod: STATE.posForm.paymentMethod,
        deadlineAt: new Date(Date.now() + Math.max(...STATE.cartItems.map(it => Number(it.estHours) || 24)) * 3600 * 1000).toISOString(),
        rackLocation: res.lokasi_rak || ''
      };

      previewThermalReceipt(orderForPrint);
      resetPosForm(true);
    })
    .catch(err => {
      console.error('Simpan transaksi gagal:', err);
      showToast(err.message || 'Gagal menyimpan transaksi. Periksa kembali data pesanan.', 'error', 'Gagal Simpan');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<span>Simpan & cetak nota</span>';
      }
    });
  }

  // --- 8. MODAL THERMAL STRUK (Identik dengan index.html) ---
  function previewThermalReceipt(order) {
    const sandbox = document.getElementById('modal-sandbox');
    if (!sandbox) return;

    sandbox.innerHTML = `
      <div class="dialog-backdrop" id="receipt-modal-backdrop">
        <div class="dialog-panel" style="max-width: 360px;" onclick="event.stopPropagation()">
          <div class="dialog-head">
            <span class="dialog-title">Preview Struk Termal</span>
            <button type="button" class="btn btn-ghost" style="padding: 2px 6px;" id="btn-close-receipt">Esc</button>
          </div>
          <div class="dialog-body" style="background: #F8FAFC;">
            <div class="receipt-paper-box" id="thermal-receipt-content">
              <div style="text-align: center;">
                <strong>ADI LAUNDRY</strong><br>
                Jl. Panglima Sudirman, Karangploso<br>
                Kab. Malang  •  WA: 0812-3456-7890<br>
              </div>
              <div class="receipt-dash-line"></div>
              <div>
                No. Nota : <strong style="font-size: 13.5px; font-weight: 800; color: #000000; letter-spacing: 0.25px;">${order.code}</strong><br>
                Tanggal  : ${formatDateTime(order.createdAt)}<br>
                Kasir    : ${order.cashier || 'Siti Rahayu'}<br>
                Pelanggan: ${order.customerName}<br>
                No. Telp : ${order.customerPhone}<br>
              </div>
              <div class="receipt-dash-line"></div>
              <div>
                ${(order.items && order.items.length > 0) ? order.items.map(it => `
                  <div style="margin-bottom: 5px;">
                    <strong>${escapeHtmlAttr(it.name)}</strong><br>
                    ${it.weight} ${formatUnitLabel(it.unit)} &times; ${formatRp(it.rate)} = ${formatRp(it.subtotal)}
                    ${it.notes && it.notes.length ? `<br><small style="color:#64748B;">Catatan: ${escapeHtmlAttr(it.notes.join(', '))}</small>` : ''}
                    ${it.customNote ? `<br><small style="color:#64748B;">Khusus: ${escapeHtmlAttr(it.customNote)}</small>` : ''}
                  </div>
                `).join('') : `
                  ${order.serviceName}<br>
                  ${order.weight} ${formatUnitLabel(order.unit)} x ${formatRp(order.rate)} = ${formatRp(order.subtotal)}<br>
                  ${order.notes && order.notes.length ? `Catatan  : ${order.notes.join(', ')}<br>` : ''}
                `}
                Estimasi : ${formatDateTime(order.deadlineAt)}
              </div>
              <div class="receipt-dash-line"></div>
              <div style="display: flex; justify-content: space-between;">
                <strong>TOTAL:</strong>
                <strong>${formatRp(order.subtotal)}</strong>
              </div>
              <div style="display: flex; justify-content: space-between;">
                <span>Status:</span>
                <strong>${order.isPaid ? 'LUNAS (' + order.paymentMethod + ')' : 'BAYAR SAAT AMBIL'}</strong>
              </div>
              <div class="receipt-dash-line"></div>
              <div style="text-align: center; font-size: 9.5px; line-height: 1.3;">
                SYARAT & KETENTUAN:<br>
                1. Pengambilan wajib membawa nota ini / bukti WA.<br>
                2. Mohon ambil cucian maksimal 7 hari agar tetap terjaga kerapiannya.<br>
                3. Bahan kain yang mudah luntur mohon diinfokan ke kasir sebelumnya.<br>
                -- Terima Kasih --
              </div>
            </div>
          </div>
          <div class="dialog-foot" style="flex-wrap: wrap;">
            <button type="button" class="btn btn-secondary" id="btn-close-receipt-foot">Tutup</button>
            <button type="button" class="btn btn-secondary" id="btn-label-receipt" style="display: inline-flex; align-items: center; gap: 6px;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><circle cx="7" cy="7" r="1"/></svg>
              <span>Cetak Label</span>
            </button>
            <button type="button" class="btn btn-primary" id="btn-print-receipt-direct" style="display: inline-flex; align-items: center; gap: 6px; background: #16A34A; border-color: #16A34A;">
              ${(window.ReceiptShare && window.ReceiptShare.WA_ICON) || ''} <span>Kirim ke WhatsApp</span>
            </button>
          </div>
        </div>
      </div>
    `;

    document.getElementById('receipt-modal-backdrop')?.addEventListener('click', closeModal);
    document.getElementById('btn-close-receipt')?.addEventListener('click', closeModal);
    document.getElementById('btn-close-receipt-foot')?.addEventListener('click', closeModal);
    document.getElementById('btn-label-receipt')?.addEventListener('click', () => previewOrderLabel(order));
    if (window.ReceiptShare) window.ReceiptShare.preload();
    const sendWaBtn = document.getElementById('btn-print-receipt-direct');
    if (window.ReceiptShare && sendWaBtn) {
      window.ReceiptShare.prepareReceipt({
        element: '#thermal-receipt-content',
        button: sendWaBtn
      }).catch(() => {});
    }
    sendWaBtn?.addEventListener('click', () => {
      if (!window.ReceiptShare) {
        showToast('Modul kirim nota belum termuat. Muat ulang halaman.', 'error');
        return;
      }
      window.ReceiptShare.sendToWhatsApp({
        element: '#thermal-receipt-content',
        phone: order.customerPhone,
        orderCode: order.code,
        customerName: order.customerName,
        total: formatRp(order.subtotal),
        statusText: order.isPaid ? `Lunas - ${order.paymentMethod}` : 'Bayar saat ambil',
        button: sendWaBtn
      });
    });
  }

  // --- 8b. LABEL CUCIAN (58x40mm) — dicetak kasir setelah simpan pesanan ---
  function getOrderStatusLabel(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'diterima' || s === 'antrean') return 'Antrean';
    if (s === 'dicuci') return 'Dicuci';
    if (s === 'disetrika') return 'Disetrika';
    if (s === 'siap diambil' || s === 'selesai' || s === 'diambil' || s === 'sudah diambil') return 'Siap Diambil';
    return s ? s.charAt(0).toUpperCase() + s.slice(1) : 'Antrean';
  }

  function previewOrderLabel(order) {
    const sandbox = document.getElementById('modal-sandbox');
    if (!sandbox) return;

    const dt = order.createdAt ? new Date(order.createdAt) : new Date();
    const d = isNaN(dt.getTime()) ? new Date() : dt;
    const day = String(d.getDate()).padStart(2, '0');
    const mon = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][d.getMonth()];
    const time = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
    const weightText = order.weightSummary || `${order.weight} ${formatUnitLabel(order.unit)}`;
    const notesHtml = (order.notes || []).filter(Boolean)
      .map(n => `<div style="font-size: 0.66rem; font-weight: 700; color: #B45309; margin-top: 3px;">Catatan: ${escapeHtmlAttr(n)}</div>`)
      .join('');

    sandbox.innerHTML = `
      <div class="dialog-backdrop" id="label-modal-backdrop">
        <div class="dialog-panel" style="max-width: 380px;" onclick="event.stopPropagation()">
          <div class="dialog-head">
            <div>
              <span class="dialog-title">Label Cucian</span>
              <div style="font-size: 0.7rem; color: var(--ink-muted); margin-top: 1px;">Format Cetak Termal 58 \u00d7 40 mm</div>
            </div>
            <button type="button" class="btn btn-ghost" style="padding: 2px 6px;" id="btn-close-label">Esc</button>
          </div>
          <div class="dialog-body" style="background: linear-gradient(180deg, #EFF9FF 0%, #E6F4FA 100%);">
            <div class="modern-thermal-label" id="pos-thermal-label-content" style="background: #fff; border: 1.5px solid #0284C7; border-radius: 8px; padding: 12px 14px; font-family: 'Plus Jakarta Sans', sans-serif;">
              <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E2E8F0; padding-bottom: 6px; margin-bottom: 8px;">
                <span style="font-size: 0.68rem; font-weight: 800; color: #0284C7;">LAUNDRYGO \u2022 ADI LAUNDRY</span>
                <span style="font-size: 0.65rem; color: #64748B;">${day} ${mon} \u2022 ${time}</span>
              </div>
              <div style="font-size: 1.3rem; font-weight: 800; font-family: 'JetBrains Mono', monospace; color: #0F172A; margin-bottom: 6px;">
                ${escapeHtmlAttr(order.code)}
              </div>
              <div style="margin-bottom: 6px;">
                <span class="label-priority-pill ${order.isKilat ? 'is-kilat' : 'is-reguler'}">
                  ${order.isKilat ? '\u26a1 KILAT EXPRESS' : '\u23f1 REGULER'}
                </span>
              </div>
              <div style="font-size: 0.88rem; font-weight: 800; color: #0F172A;">${escapeHtmlAttr(order.customerName)}</div>
              <div style="font-size: 0.75rem; color: #475569; margin-bottom: 4px;">${escapeHtmlAttr(order.serviceName)} \u2022 ${escapeHtmlAttr(weightText)}</div>
              ${notesHtml}
              <div style="display: flex; justify-content: space-between; margin-top: 8px; padding-top: 6px; border-top: 1px dashed #CBD5E1; font-size: 0.7rem; font-weight: 700; color: #64748B;">
                <span>STATUS: ${escapeHtmlAttr(getOrderStatusLabel(order.status))}</span>
                <span>RAK: ${escapeHtmlAttr(order.rackLocation || '\u2014')}</span>
              </div>
            </div>
          </div>
          <div class="dialog-foot" style="justify-content: space-between;">
            <button type="button" class="btn btn-secondary" id="btn-back-receipt">Kembali ke Nota</button>
            <button type="button" class="btn btn-primary" id="btn-print-label-direct" style="display: inline-flex; align-items: center; gap: 6px;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
              <span>Cetak Label</span>
            </button>
          </div>
        </div>
      </div>
    `;

    document.getElementById('label-modal-backdrop')?.addEventListener('click', closeModal);
    document.getElementById('btn-close-label')?.addEventListener('click', closeModal);
    document.getElementById('btn-back-receipt')?.addEventListener('click', () => previewThermalReceipt(order));
    document.getElementById('btn-print-label-direct')?.addEventListener('click', printOrderLabel);
  }

  function printOrderLabel() {
    const el = document.getElementById('pos-thermal-label-content');
    if (!el) return;
    let sandbox = document.getElementById('print-sandbox');
    if (!sandbox) {
      sandbox = document.createElement('div');
      sandbox.id = 'print-sandbox';
      document.body.appendChild(sandbox);
    }
    sandbox.innerHTML = `<div class="modern-thermal-label">${el.innerHTML}</div>`;
    closeModal();
    document.body.classList.add('printing-label');
    let pageStyle = document.getElementById('label-print-page-style');
    if (!pageStyle) {
      pageStyle = document.createElement('style');
      pageStyle.id = 'label-print-page-style';
      pageStyle.textContent = '@page { size: 58mm 40mm; margin: 0; }';
      document.head.appendChild(pageStyle);
    }
    let cleaned = false;
    const cleanupPrint = () => {
      if (cleaned) return;
      cleaned = true;
      window.removeEventListener('afterprint', cleanupPrint);
      document.body.classList.remove('printing-label');
      if (pageStyle) pageStyle.remove();
      sandbox.innerHTML = '';
    };
    window.addEventListener('afterprint', cleanupPrint);
    setTimeout(() => {
      try {
        window.print();
      } catch (err) {
        cleanupPrint();
        return;
      }
      setTimeout(cleanupPrint, 12000);
    }, 80);
  }

  // --- 9. MODAL TAMBAH PELANGGAN BARU ---
  function openNewCustomerModal(presetName = '') {
    const sandbox = document.getElementById('modal-sandbox');
    if (!sandbox) return;

    const cleanPreset = String(presetName || '').trim();
    sandbox.innerHTML = `
      <div class="dialog-backdrop" id="cust-modal-backdrop">
        <div class="dialog-panel" style="max-width: 440px;" onclick="event.stopPropagation()">
          <div class="dialog-head">
            <span class="dialog-title">Daftarkan Pelanggan Baru</span>
            <button type="button" class="btn btn-ghost" style="padding: 2px 6px;" id="btn-close-cust-x">Esc</button>
          </div>
          <form id="form-new-cust-quick">
            <div class="dialog-body" style="padding: 18px 22px; display: flex; flex-direction: column; gap: 14px;">
              ${cleanPreset ? `
                <div style="background: #F0F9FF; border: 1px solid #BAE6FD; color: #0369A1; border-radius: 10px; padding: 9px 11px; font-size: 0.76rem; font-weight: 600;">
                  Nama <strong>${escapeHtmlAttr(cleanPreset)}</strong> belum terdaftar. Masukkan nomor WhatsApp / HP agar bisa melanjutkan pesanan.
                </div>
              ` : ''}
              <div>
                <label style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--ink); margin-bottom: 5px;">Nama Lengkap:</label>
                <input type="text" id="new-cust-name" class="form-control" required minlength="2" maxlength="100" pattern="^[a-zA-Z\\s\\.\\'\\-]+$" placeholder="Contoh: Ibu Rina Kartika" value="${escapeHtmlAttr(cleanPreset)}">
              </div>
              <div>
                <label style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--ink); margin-bottom: 5px;">Nomor WhatsApp / HP:</label>
                <input type="tel" id="new-cust-phone" class="form-control" required inputmode="tel" placeholder="Contoh: 081298765432" oninput="this.value=this.value.replace(/[^0-9+]/g,'')" pattern="^(\\+62|62|08)[0-9]{8,13}$" title="Nomor HP Indonesia valid: diawali 08, 62, atau +62 (10-15 digit)">
                <div style="font-size: 0.7rem; color: var(--ink-muted); margin-top: 4px;">Wajib diisi untuk notifikasi WhatsApp saat cucian selesai (contoh: 08123456789).</div>
              </div>
            </div>
            <div class="dialog-foot">
              <button type="button" class="btn btn-secondary" id="btn-cancel-cust">Batal</button>
              <button type="submit" class="btn btn-primary">Simpan &amp; Pilih</button>
            </div>
          </form>
        </div>
      </div>
    `;

    document.getElementById('cust-modal-backdrop')?.addEventListener('click', closeModal);
    document.getElementById('btn-close-cust-x')?.addEventListener('click', closeModal);
    document.getElementById('btn-cancel-cust')?.addEventListener('click', closeModal);

    // Fokus otomatis ke No. HP jika nama sudah terisi, atau ke Nama jika masih kosong
    setTimeout(() => {
      const targetFocus = cleanPreset ? document.getElementById('new-cust-phone') : document.getElementById('new-cust-name');
      if (targetFocus) targetFocus.focus();
    }, 40);

    document.getElementById('form-new-cust-quick')?.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('new-cust-name').value.trim();
      const phone = document.getElementById('new-cust-phone').value.trim();
      if (name.length < 2 || !/^[a-zA-Z\s\.\'\-]+$/.test(name)) {
        showToast('Nama pelanggan minimal 2 huruf (hanya huruf, spasi, titik, atau strip).', 'warning', 'Nama Tidak Valid');
        document.getElementById('new-cust-name')?.focus();
        return;
      }
      if (!/^(\+62|62|08)[0-9]{8,13}$/.test(phone)) {
        showToast('Nomor WhatsApp / HP tidak valid. Gunakan format Indonesia (contoh: 08123456789).', 'warning', 'Nomor HP Tidak Valid');
        document.getElementById('new-cust-phone')?.focus();
        return;
      }

      const submitBtn = e.target.querySelector('button[type="submit"]');
      const url = (window.POS_DATA && window.POS_DATA.customerStoreUrl) || 'index.php?page=pos&action=pelangganBaru';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
      }

      // Simpan ke database agar ID pelanggan asli (PEL-xxx) dan transaksi tidak gagal FK
      fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ nama_pelanggan: name, no_telepon: phone })
      })
      .then(async (r) => {
        const res = await r.json().catch(() => ({}));
        if (!r.ok || res.success === false) {
          throw new Error(res.message || 'Gagal menyimpan pelanggan baru.');
        }
        return res;
      })
      .then(res => {
        const c = res.customer || {};
        const newCust = {
          id: c.id_pelanggan,
          name: c.nama_pelanggan || name,
          phone: c.no_telepon || phone
        };
        STATE.customers.unshift(newCust);
        STATE.posForm.selectedCustomer = newCust;
        STATE.posForm.customerNameInput = newCust.name;

        closeModal();
        renderPosWorkstation();
        showToast(`Pelanggan baru '${newCust.name}' (${newCust.phone}) berhasil disimpan & dipilih.`, 'success', 'Pelanggan Terdaftar');
      })
      .catch(err => {
        showToast(err.message || 'Gagal menyimpan pelanggan baru.', 'error', 'Gagal Simpan');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'Simpan &amp; Pilih';
        }
      });
    });
  }

  function closeModal() {
    const sandbox = document.getElementById('modal-sandbox');
    if (sandbox) sandbox.innerHTML = '';
  }

  // --- 10. KEYBOARD SHORTCUTS ---
  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModal();
      const dropdown = document.getElementById('pos-cust-dropdown');
      if (dropdown) dropdown.style.display = 'none';
      return;
    }

    if (e.altKey && e.key.toLowerCase() === 'p') {
      e.preventDefault();
      const { totalTagihan } = getPosTotals();
      STATE.posForm.cashReceived = totalTagihan;
      renderPosWorkstation();
      return;
    }

    const activeEl = document.activeElement;
    const isInput = Boolean(activeEl && (['INPUT', 'TEXTAREA', 'SELECT'].includes(activeEl.tagName) || activeEl.isContentEditable));
    const hasOpenModal = Boolean(document.getElementById('modal-sandbox')?.children.length);

    if (!isInput && !hasOpenModal && !e.ctrlKey && !e.metaKey && !e.altKey) {
      if (/^[0-9]$/.test(e.key) || e.key === ',' || e.key === '.') {
        e.preventDefault();
        handleNumpad(e.key);
        return;
      }
      if (e.key === 'Backspace') {
        e.preventDefault();
        handleNumpad('backspace');
        return;
      }
      if (e.key === 'c' || e.key === 'C') {
        e.preventDefault();
        STATE.posForm.weightStr = '';
        STATE.posForm.weightVal = 0;
        renderPosWorkstation();
        return;
      }
      if (e.key === 'Enter') {
        e.preventDefault();
        const btn = document.getElementById('btn-confirm-weight');
        if (btn) btn.click();
        return;
      }
      if (e.key === 'n' || e.key === 'N') {
        e.preventDefault();
        openNewCustomerModal();
        return;
      }
    }

    if (e.key === 'F2' && !hasOpenModal) {
      e.preventDefault();
      submitPosOrder();
      return;
    }

    if (e.key === 'Enter' && !hasOpenModal && activeEl && activeEl.id === 'pos-cash-input') {
      e.preventDefault();
      submitPosOrder();
      return;
    }
  });

  // Init on DOM ready or immediately if already loaded
  function initPosWithDemoCheck() {
    // Pre-fill otomatis pelanggan jika dibuka dari tombol '+ Buat Order' di Data Pelanggan (?cust=PEL-XXX)
    const urlParams = new URLSearchParams(window.location.search);
    const preselectId = String((window.POS_DATA && window.POS_DATA.preselectedCustomerId) || urlParams.get('cust') || '').trim();
    let preselectedMatch = null;
    if (preselectId) {
      preselectedMatch = STATE.customers.find(c => c.id === preselectId) || null;
      if (preselectedMatch) {
        STATE.posForm.selectedCustomer = preselectedMatch;
        STATE.posForm.customerNameInput = preselectedMatch.name;
      }
      // Bersihkan parameter &cust=... dari URL agar refresh setelah checkout tidak mengunci ulang pelanggan lama
      if (urlParams.has('cust') && window.history && typeof window.history.replaceState === 'function') {
        urlParams.delete('cust');
        const cleanQuery = urlParams.toString();
        const newUrl = window.location.pathname + (cleanQuery ? '?' + cleanQuery : '');
        window.history.replaceState({}, '', newUrl);
      }
    }

    if (window.location.search.includes('demo_multicart=1')) {
      STATE.cartItems = [
        {
          id: 'it_demo_1',
          serviceId: 'LAY-01',
          dbId: 'LAY-01',
          name: 'Cuci Kering + Setrika',
          unit: 'kg',
          weight: 3.5,
          rate: 6500,
          subtotal: 22750,
          notes: ['Pisahkan Putih'],
          customNote: '',
          estHours: 24,
          isKilat: false
        },
        {
          id: 'it_demo_2',
          serviceId: 'LAY-04',
          dbId: 'LAY-04',
          name: 'Bed Cover',
          unit: 'pcs',
          weight: 1,
          rate: 25000,
          subtotal: 25000,
          notes: ['Parfum Lavender'],
          customNote: '',
          estHours: 24,
          isKilat: false
        }
      ];
      STATE.posForm.cashReceived = 47750;
    }
    renderPosWorkstation();
    if (window.ReceiptShare) window.ReceiptShare.preload();

    if (preselectedMatch) {
      if (!preselectedMatch.phone || preselectedMatch.phone === '-') {
        showToast(`Pelanggan '${preselectedMatch.name}' dipilih, namun nomor HP masih kosong. Lengkapi di Data Pelanggan.`, 'warning', 'Nomor HP Kosong');
      } else {
        showToast(`Pelanggan '${preselectedMatch.name}' (${preselectedMatch.phone}) otomatis dipilih untuk pesanan baru.`, 'info', 'Pelanggan Terpilih');
      }
    }
  }

  window.POS_APP_UNLOCK_CUST = function () {
    STATE.posForm.selectedCustomer = null;
    STATE.posForm.customerNameInput = '';
    renderPosWorkstation();
    const inp = document.getElementById('pos-cust-search');
    if (inp) inp.focus();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPosWithDemoCheck);
  } else {
    initPosWithDemoCheck();
  }

})();
