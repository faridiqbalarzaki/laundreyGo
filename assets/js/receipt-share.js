/**
 * LaundryGo - Kirim Nota sebagai Gambar ke WhatsApp Pelanggan
 * ------------------------------------------------------------
 * Alur:
 *  1. Gambar nota (PNG) disiapkan lebih awal saat modal struk tampil (html2canvas lokal).
 *  2. Saat tombol Kirim ke WhatsApp diklik:
 *     - Desktop: gambar disalin ke clipboard & chat WA nomor pelanggan dibuka otomatis
 *       dengan teks pengantar sudah terisi di kolom pesan. Kasir tinggal tekan Ctrl+V / Cmd+V
 *       untuk menempel gambar nota lalu kirim.
 *     - HP/tablet: lembar "Bagikan" bawaan perangkat dipakai sehingga gambar + teks
 *       bisa langsung dikirim lewat aplikasi WhatsApp.
 *  3. Jika popup diblokir / clipboard gagal, panel pemulihan muncul dengan tombol manual.
 */
(function () {
  'use strict';

  const OUTLET = {
    name: 'ADI LAUNDRY',
    address: 'Jl. Panglima Sudirman, Karangploso',
    city: 'Kab. Malang',
    wa: '0812-3456-7890'
  };

  let html2canvasPromise = null;
  const receiptCache = new WeakMap();
  let activePanelCleanup = null;

  function loadHtml2Canvas() {
    if (window.html2canvas) return Promise.resolve(window.html2canvas);
    if (html2canvasPromise) return html2canvasPromise;
    html2canvasPromise = new Promise((resolve, reject) => {
      const s = document.createElement('script');
      s.src = 'assets/js/vendor/html2canvas.min.js';
      s.async = true;
      s.onload = () => resolve(window.html2canvas);
      s.onerror = () => {
        html2canvasPromise = null;
        reject(new Error('Gagal memuat modul pembuat gambar nota.'));
      };
      document.head.appendChild(s);
    });
    return html2canvasPromise;
  }

  function toast(msg, type = 'info', title = null, duration = 6000) {
    if (typeof window.showToast === 'function') {
      window.showToast(msg, type, title, duration);
    } else {
      alert(msg);
    }
  }

  function esc(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function formatRp(n) {
    return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
  }

  function formatDateTime(val) {
    if (!val) return '-';
    const d = new Date(String(val).replace(' ', 'T'));
    if (isNaN(d.getTime())) return String(val);
    const p = (x) => String(x).padStart(2, '0');
    return `${p(d.getDate())}/${p(d.getMonth() + 1)}/${d.getFullYear()} ${p(d.getHours())}:${p(d.getMinutes())}`;
  }

  /** Normalisasi nomor ke format internasional WA (62xxxxxxxx). */
  function normalizeWaNumber(phone) {
    let n = String(phone || '').replace(/[^0-9]/g, '');
    if (n.startsWith('0')) n = '62' + n.slice(1);
    else if (n.startsWith('8')) n = '62' + n;
    return /^62\d{8,15}$/.test(n) ? n : '';
  }

  function buildGreeting(opts) {
    const code = opts.orderCode || 'NOTA';
    return [
      `Halo Kak ${opts.customerName || ''},`.replace(' ,', ','),
      `Terima kasih telah mempercayakan cucian Anda di ${OUTLET.name}.`,
      `Berikut nota pesanan *${code}*` + (opts.total ? ` dengan total *${opts.total}*` : '') + (opts.statusText ? ` (${opts.statusText})` : '') + '.',
      'Simpan nota ini sebagai bukti pengambilan cucian ya.'
    ].join('\n');
  }

  function buildWaUrl(phone, greeting) {
    const number = normalizeWaNumber(phone);
    if (!number) return '';
    return `https://wa.me/${number}` + (greeting ? `?text=${encodeURIComponent(greeting)}` : '');
  }

  function resolveElement(target) {
    return typeof target === 'string' ? document.querySelector(target) : target;
  }

  function receiptSignature(el) {
    return `${el.offsetWidth}|${window.devicePixelRatio || 1}|${el.innerHTML}`;
  }

  async function renderToBlob(el) {
    const h2c = await loadHtml2Canvas();
    if (document.fonts && document.fonts.ready) {
      try { await document.fonts.ready; } catch (e) { /* abaikan */ }
    }
    // Clone ke kontainer statis di luar layar agar padding atas tidak pernah terpotong akibat scroll modal
    const clone = el.cloneNode(true);
    const width = el.offsetWidth || 316;
    clone.style.width = `${width}px`;
    clone.style.margin = '0';
    clone.style.boxSizing = 'border-box';
    const stage = document.createElement('div');
    stage.style.cssText = 'position:fixed;left:-9999px;top:0;z-index:-1;background:#FFFFFF;padding:0;margin:0;';
    stage.appendChild(clone);
    document.body.appendChild(stage);

    try {
      const scope = Math.min(3, Math.max(2, window.devicePixelRatio || 1));
      const canvas = await h2c(clone, {
        scale: scope,
        backgroundColor: '#FFFFFF',
        useCORS: true,
        logging: false
      });
      return await new Promise((resolve, reject) => {
        canvas.toBlob((b) => (b ? resolve(b) : reject(new Error('Gagal membuat gambar nota.'))), 'image/png');
      });
    } finally {
      stage.remove();
    }
  }

  /**
   * Siapkan gambar nota lebih awal (saat modal tampil) agar klik WhatsApp tidak menunggu render.
   * Cache per elemen struk; signature mencegah gambar lama terpakai bila isi struk berubah.
   */
  function prepareReceipt(opts = {}) {
    const el = typeof opts === 'string' ? document.querySelector(opts) : resolveElement(opts.element);
    const button = opts.button || null;
    if (!el) return Promise.reject(new Error('Struk tidak ditemukan untuk dijadikan gambar.'));

    const signature = receiptSignature(el);
    let entry = receiptCache.get(el);
    if (!entry || entry.signature !== signature) {
      const next = { signature, promise: null, blob: null };
      next.promise = renderToBlob(el).then((blob) => {
        next.blob = blob;
        return blob;
      });
      receiptCache.set(el, next);
      next.promise.catch(() => {
        if (receiptCache.get(el) === next) receiptCache.delete(el);
      });
      entry = next;
    }

    if (button) {
      const token = (button._rsPrepToken || 0) + 1;
      button._rsPrepToken = token;
      setBusy(button, true);
      const restore = () => {
        if (button._rsPrepToken === token) setBusy(button, false);
      };
      entry.promise.then(restore, restore);
    }
    return entry.promise;
  }

  function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 4000);
  }

  function isTouchDevice() {
    return (navigator.maxTouchPoints || 0) > 0 && /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent);
  }

  function setBusy(btn, busy) {
    if (!btn) return;
    if (busy) {
      if (!btn.dataset.originalHtml) btn.dataset.originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span>Menyiapkan gambar nota...</span>';
    } else {
      btn.disabled = false;
      if (btn.dataset.originalHtml) {
        btn.innerHTML = btn.dataset.originalHtml;
        delete btn.dataset.originalHtml;
      }
    }
  }

  function closeImageResultPanel() {
    if (typeof activePanelCleanup === 'function') {
      const cleanup = activePanelCleanup;
      activePanelCleanup = null;
      cleanup();
    }
  }

  /**
   * Kirim struk ke WhatsApp pelanggan.
   * @param {Object} opts
   * @param {HTMLElement|string} opts.element  Elemen struk / selector
   * @param {string} opts.phone                Nomor HP pelanggan
   * @param {string} opts.orderCode            Nomor nota
   * @param {string} [opts.customerName]
   * @param {string} [opts.total]              Total terformat
   * @param {string} [opts.statusText]         Status pembayaran
   * @param {HTMLElement} [opts.button]        Tombol pemicu (untuk state loading)
   */
  async function sendToWhatsApp(opts = {}) {
    const el = resolveElement(opts.element);
    if (!el) {
      toast('Struk tidak ditemukan untuk dijadikan gambar.', 'error', 'Gagal');
      return;
    }

    const button = opts.button || null;
    setBusy(button, true);

    const signature = receiptSignature(el);
    const entry = receiptCache.get(el);
    let blob = entry && entry.signature === signature ? entry.blob : null;

    if (!blob) {
      // Gambar belum siap (biasanya terhalang tombol disabled): tunggu lalu tampilkan panel manual.
      try {
        blob = await (entry && entry.signature === signature ? entry.promise : prepareReceipt({ element: el }));
      } catch (err) {
        console.error('Kirim nota WA gagal:', err);
        toast(err.message || 'Gagal membuat gambar nota.', 'error', 'Gagal Kirim Nota');
        setBusy(button, false);
        return;
      }
      return deliverToWhatsApp(opts, blob, true);
    }

    return deliverToWhatsApp(opts, blob, false);
  }

  async function deliverToWhatsApp(opts, blob, gestureLost) {
    const code = opts.orderCode || 'NOTA';
    const filename = `Nota-${code}.png`;
    const greeting = buildGreeting(opts);
    const waUrl = buildWaUrl(opts.phone, greeting);
    const button = opts.button || null;
    const isMac = /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent);
    const pasteKey = isMac ? '⌘ Cmd + V' : 'Ctrl + V';

    // 1) HP / tablet: Web Share API harus dipanggil sinkron di dalam gesture klik.
    if (!gestureLost && isTouchDevice() && navigator.canShare) {
      const file = new File([blob], filename, { type: 'image/png' });
      if (navigator.canShare({ files: [file] })) {
        try {
          const sharePromise = navigator.share({ files: [file], title: `Nota ${code}`, text: greeting });
          sharePromise.then(() => {
            setBusy(button, false);
            toast(`Nota ${code} siap dikirim lewat WhatsApp.`, 'success', 'Nota Dibagikan');
          }).catch((err) => {
            setBusy(button, false);
            if (err && err.name === 'AbortError') return;
            console.warn('Web Share gagal:', err);
            showImageResultPanel({ blob, filename, copied: false, waUrl, customerName: opts.customerName, code, popupBlocked: false, pasteKey });
            toast('Menu Bagikan gagal. Gunakan panel untuk menyalin/mengunduh nota.', 'warning', 'Bagikan Gagal', 6000);
          });
          return;
        } catch (err) {
          console.warn('Web Share tidak tersedia:', err);
        }
      }
    }

    // 2) Desktop: mulai salin gambar (masih dalam gesture + fokus), lalu buka chat WA sinkron
    //    agar tidak diblokir popup blocker. Blob sudah tersedia sehingga tidak ada delay render.
    let copyPromise = null;
    if (!gestureLost && navigator.clipboard && window.ClipboardItem && window.isSecureContext) {
      try {
        copyPromise = navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
      } catch (err) {
        console.warn('Clipboard gambar tidak tersedia:', err);
      }
    }

    let waWin = null;
    let popupBlocked = false;
    if (waUrl) {
      if (gestureLost) {
        popupBlocked = true;
      } else {
        waWin = window.open(waUrl, '_blank');
        if (waWin) {
          try { waWin.opener = null; } catch (e) { /* abaikan */ }
        } else {
          popupBlocked = true;
        }
      }
    }

    let copied = false;
    if (copyPromise) {
      try {
        await copyPromise;
        copied = true;
      } catch (err) {
        console.warn('Clipboard gambar gagal:', err);
      }
    }
    setBusy(button, false);

    if (!waUrl) {
      toast('Nomor WhatsApp pelanggan kosong atau tidak valid. Salin atau unduh nota secara manual.', 'warning', 'Nomor WA Tidak Valid', 7000);
      showImageResultPanel({ blob, filename, copied, waUrl: '', customerName: opts.customerName, code, popupBlocked: false, pasteKey });
      return;
    }

    if (copied && waWin && !popupBlocked) {
      closeImageResultPanel();
      toast(`Chat WhatsApp sudah dibuka dengan teks terisi. Tekan ${pasteKey} untuk menempel gambar nota, lalu kirim.`, 'success', 'Nota Siap Dikirim', 8000);
      return;
    }

    if (popupBlocked && copied) {
      toast('Popup WhatsApp diblokir browser. Klik "Buka Chat WA" di panel.', 'warning', 'Popup Diblokir', 7000);
    } else if (popupBlocked) {
      toast('Popup WA diblokir dan gambar belum tersalin. Gunakan tombol di panel.', 'warning', 'Perlu Buka Manual', 7000);
    } else if (!copied) {
      toast(`Chat WA terbuka. Gambar belum tersalin — klik "Salin Ulang" lalu tempel dengan ${pasteKey}.`, 'warning', 'Clipboard Gagal', 7000);
    }

    showImageResultPanel({ blob, filename, copied, waUrl, customerName: opts.customerName, code, popupBlocked, pasteKey });
  }

  /** Panel pemulihan: pratinjau PNG + tombol salin ulang / unduh / buka WA (dengan teks). */
  function showImageResultPanel({ blob, filename, copied, waUrl, customerName, code, popupBlocked, pasteKey }) {
    closeImageResultPanel();

    const url = URL.createObjectURL(blob);
    const key = pasteKey || (/Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent) ? '⌘ Cmd + V' : 'Ctrl + V');
    const statusHtml = (isCopied) => !waUrl
      ? `<strong>Nomor WhatsApp pelanggan kosong atau tidak valid.</strong><br>${isCopied ? 'Gambar sudah disalin ke clipboard.' : 'Klik <strong>Salin Ulang</strong> atau <strong>Unduh PNG</strong>.'} Lampirkan nota secara manual ke chat pelanggan.`
      : isCopied
        ? `<strong>Gambar sudah disalin ke clipboard.</strong><br>Di chat WhatsApp <strong>${esc(customerName || 'pelanggan')}</strong>, kolom pesan sudah berisi teks. Tekan <strong>${key}</strong> untuk menempelkan gambar nota, lalu kirim.`
        : `<strong>Gambar belum tersalin otomatis.</strong><br>Klik <strong>Salin Ulang</strong> atau <strong>Unduh PNG</strong>, lalu lampirkan di chat WhatsApp <strong>${esc(customerName || 'pelanggan')}</strong>.`;

    let host = document.createElement('div');
    host.id = 'receipt-image-result';
    host.innerHTML = `
      <div style="position: fixed; inset: 0; background: rgba(15,23,42,0.55); z-index: 10050; display: flex; align-items: center; justify-content: center; padding: 16px;" data-rir-close-bg>
        <div style="background: #fff; border-radius: 16px; max-width: 420px; width: 100%; max-height: 92vh; display: flex; flex-direction: column; box-shadow: 0 20px 50px rgba(0,0,0,0.25); font-family: 'Plus Jakarta Sans', sans-serif; overflow: hidden;" onclick="event.stopPropagation()">
          <div style="padding: 14px 18px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
            <strong style="font-size: 0.95rem; color: #0F172A;">Gambar Nota ${esc(code)} (PNG)</strong>
            <button type="button" data-rir-close style="border: 0; background: transparent; font-size: 1.2rem; cursor: pointer; color: #64748B;">&times;</button>
          </div>
          <div style="padding: 14px 18px; overflow-y: auto;">
            <div data-rir-status style="background: ${copied ? '#F0FDF4' : '#FFFBEB'}; border: 1px solid ${copied ? '#BBF7D0' : '#FDE68A'}; color: ${copied ? '#166534' : '#92400E'}; border-radius: 10px; padding: 10px 12px; font-size: 0.8rem; line-height: 1.5; margin-bottom: 12px;">
              ${statusHtml(copied)}
              ${popupBlocked ? '<br><strong>Popup WhatsApp diblokir browser.</strong> Klik tombol <strong>Buka Chat WA</strong> di bawah.' : ''}
              <br><span style="opacity: 0.85;">Bisa juga <strong>seret (drag)</strong> gambar di bawah langsung ke jendela chat WhatsApp.</span>
            </div>
            <img src="${url}" alt="Nota ${esc(code)}" draggable="true" style="width: 100%; border: 1px solid #E2E8F0; border-radius: 8px; display: block; cursor: grab;">
          </div>
          <div style="padding: 12px 18px; border-top: 1px solid #E2E8F0; display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end;">
            <button type="button" class="btn btn-secondary" data-rir-copy>Salin Ulang</button>
            <button type="button" class="btn btn-secondary" data-rir-download>Unduh PNG</button>
            ${waUrl ? `<button type="button" class="btn btn-primary" data-rir-wa style="display: inline-flex; align-items: center; gap: 6px; background: #16A34A; border-color: #16A34A;">${WA_ICON} <span>Buka Chat WA</span></button>` : ''}
          </div>
        </div>
      </div>`;
    document.body.appendChild(host);

    const cleanup = () => {
      document.removeEventListener('keydown', onKey);
      host.remove();
      URL.revokeObjectURL(url);
      if (activePanelCleanup === cleanup) activePanelCleanup = null;
    };
    const onKey = (e) => { if (e.key === 'Escape') cleanup(); };
    activePanelCleanup = cleanup;
    document.addEventListener('keydown', onKey);

    host.querySelector('[data-rir-close-bg]').addEventListener('click', cleanup);
    host.querySelector('[data-rir-close]').addEventListener('click', cleanup);
    host.querySelector('[data-rir-download]').addEventListener('click', () => downloadBlob(blob, filename));

    const copyBtn = host.querySelector('[data-rir-copy]');
    const statusEl = host.querySelector('[data-rir-status]');
    copyBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
        if (statusEl) {
          statusEl.style.background = '#F0FDF4';
          statusEl.style.borderColor = '#BBF7D0';
          statusEl.style.color = '#166534';
          statusEl.innerHTML = statusHtml(true) + '<br><span style="opacity: 0.85;">Bisa juga <strong>seret (drag)</strong> gambar di bawah langsung ke jendela chat WhatsApp.</span>';
        }
        const originalLabel = copyBtn.textContent;
        copyBtn.textContent = 'Tersalin ✓';
        setTimeout(() => { if (copyBtn.isConnected) copyBtn.textContent = originalLabel; }, 2200);
      } catch (e) {
        toast('Clipboard tidak tersedia. Unduh PNG lalu lampirkan manual.', 'warning', 'Gagal Salin', 5000);
      }
    });

    host.querySelector('[data-rir-wa]')?.addEventListener('click', () => {
      const w = window.open(waUrl, '_blank');
      if (w) {
        try { w.opener = null; } catch (e) { /* abaikan */ }
      } else {
        toast('Popup diblokir. Izinkan popup untuk situs ini lalu coba lagi.', 'warning', 'Popup Diblokir');
      }
    });
  }

  /** HTML struk dari data API detail pesanan (index.php?page=pesanan&action=detail). */
  function buildReceiptHtmlFromApi(o) {
    const dash = '<div style="border-top: 1px dashed #000; margin: 8px 0;"></div>';
    const payments = Array.isArray(o.pembayaran) ? o.pembayaran : [];
    const lastPay = payments.length ? payments[payments.length - 1] : null;
    const isPaid = String(o.status_pembayaran || '').toLowerCase() === 'lunas';
    const statusText = isPaid ? `LUNAS (${lastPay ? lastPay.nama_metode : 'Tunai'})` : 'BAYAR SAAT AMBIL';
    const items = Array.isArray(o.items) ? o.items : [];

    return `
      <div style="text-align: center;">
        <strong>${OUTLET.name}</strong><br>
        ${OUTLET.address}<br>
        ${OUTLET.city}  &bull;  WA: ${OUTLET.wa}<br>
      </div>
      ${dash}
      <div>
        No. Nota : <strong style="font-size: 13.5px; font-weight: 800; color: #000000; letter-spacing: 0.25px;">${esc(o.id_pesanan)}</strong><br>
        Tanggal  : ${formatDateTime(o.tanggal_masuk)}<br>
        Kasir    : ${esc(o.nama_anggota || 'Kasir Outlet')}<br>
        Pelanggan: ${esc(o.nama_pelanggan)}<br>
        No. Telp : ${esc(o.no_telepon || '-')}<br>
      </div>
      ${dash}
      <div>
        ${items.map(it => {
          const qty = parseFloat(it.jumlah || 0);
          const rate = parseFloat(it.harga_satuan || 0);
          return `
            <div style="margin-bottom: 5px;">
              <strong>${esc(it.nama_layanan || 'Layanan')}</strong><br>
              ${qty} ${esc(it.satuan || 'kg')} &times; ${formatRp(rate)} = ${formatRp(qty * rate)}
            </div>`;
        }).join('')}
        ${o.catatan_khusus ? `<small style="color:#475569;">Catatan: ${esc(o.catatan_khusus)}</small><br>` : ''}
        Estimasi : ${formatDateTime(o.tanggal_keluar)}
      </div>
      ${dash}
      <div style="display: flex; justify-content: space-between;">
        <strong>TOTAL:</strong>
        <strong>${formatRp(o.total_harga)}</strong>
      </div>
      <div style="display: flex; justify-content: space-between;">
        <span>Status:</span>
        <strong>${esc(statusText)}</strong>
      </div>
      ${isPaid && lastPay ? `
      <div style="display: flex; justify-content: space-between;">
        <span>Dibayar:</span>
        <span>${formatDateTime(lastPay.tanggal_pembayaran)}</span>
      </div>` : ''}
      ${dash}
      <div style="text-align: center; font-size: 9.5px; line-height: 1.35;">
        SYARAT &amp; KETENTUAN:<br>
        1. Pengambilan wajib membawa nota ini / bukti WA.<br>
        2. Mohon ambil cucian maksimal 7 hari agar tetap terjaga kerapiannya.<br>
        3. Bahan kain yang mudah luntur mohon diinfokan ke kasir sebelumnya.<br>
        -- Terima Kasih --
      </div>`;
  }

  const WA_ICON = '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.64-2.05-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.6-.92-2.2-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.75-.72 2-1.41.25-.69.25-1.28.17-1.41-.07-.12-.27-.2-.57-.35M12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.31l-.34-.2-3.57.94.95-3.48-.22-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.24-9.43 9.44-9.43 2.52 0 4.89.98 6.67 2.77a9.37 9.37 0 0 1 2.76 6.67c0 5.2-4.24 9.43-9.44 9.43m8.03-17.46A11.27 11.27 0 0 0 12.05.72C5.8.72.7 5.8.7 12.06c0 2 .52 3.95 1.52 5.67L.6 23.6l6.01-1.58a11.3 11.3 0 0 0 5.43 1.38h.01c6.26 0 11.35-5.09 11.35-11.34 0-3.03-1.18-5.88-3.32-8.02"/></svg>';

  /** Ambil data pesanan dari server lalu tampilkan modal struk + tombol Kirim ke WhatsApp. */
  async function openFromOrderId(orderId, opts = {}) {
    if (!orderId) return;
    loadHtml2Canvas().catch(() => {});
    let order;
    try {
      const res = await fetch(`index.php?page=pesanan&action=detail&id=${encodeURIComponent(orderId)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      const json = await res.json();
      if (!json.success || !json.data) throw new Error(json.message || 'Pesanan tidak ditemukan');
      order = json.data;
    } catch (err) {
      toast('Gagal mengambil data nota: ' + err.message, 'error', 'Gagal');
      return;
    }

    let sandbox = document.getElementById('receipt-share-sandbox');
    if (!sandbox) {
      sandbox = document.createElement('div');
      sandbox.id = 'receipt-share-sandbox';
      document.body.appendChild(sandbox);
    }

    const isPaid = String(order.status_pembayaran || '').toLowerCase() === 'lunas';
    const payments = Array.isArray(order.pembayaran) ? order.pembayaran : [];
    const lastPay = payments.length ? payments[payments.length - 1] : null;
    const close = () => { sandbox.innerHTML = ''; document.removeEventListener('keydown', onKey); };
    const onKey = (e) => { if (e.key === 'Escape') close(); };

    sandbox.innerHTML = `
      <div class="dialog-backdrop" id="rs-backdrop" style="z-index: 10000;">
        <div class="dialog-panel" style="max-width: 360px;" onclick="event.stopPropagation()">
          <div class="dialog-head">
            <span class="dialog-title">${esc(opts.title || 'Nota Pesanan')}</span>
            <button type="button" class="btn btn-ghost" style="padding: 2px 6px;" data-rs-close>Esc</button>
          </div>
          <div class="dialog-body" style="background: #F8FAFC;">
            <div class="receipt-paper-box" id="rs-receipt-content" style="background: #fff; padding: 18px 14px; font-family: 'JetBrains Mono', monospace; font-size: 11px; line-height: 1.5; border-radius: 6px; border: 1px solid #E2E8F0; color: #0F172A;">
              ${buildReceiptHtmlFromApi(order)}
            </div>
          </div>
          <div class="dialog-foot" style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
            <button type="button" class="btn btn-secondary" data-rs-close>Tutup</button>
            <button type="button" class="btn btn-primary" id="rs-send-wa" style="display: inline-flex; align-items: center; gap: 6px; background: #16A34A; border-color: #16A34A;">
              ${WA_ICON} <span>Kirim ke WhatsApp</span>
            </button>
          </div>
        </div>
      </div>`;

    sandbox.querySelector('#rs-backdrop').addEventListener('click', close);
    sandbox.querySelectorAll('[data-rs-close]').forEach(b => b.addEventListener('click', close));
    document.addEventListener('keydown', onKey);
    const sendBtn = sandbox.querySelector('#rs-send-wa');
    prepareReceipt({ element: sandbox.querySelector('#rs-receipt-content'), button: sendBtn }).catch(() => {});
    sendBtn.addEventListener('click', () => {
      sendToWhatsApp({
        element: '#rs-receipt-content',
        phone: order.no_telepon,
        orderCode: order.id_pesanan,
        customerName: order.nama_pelanggan,
        total: formatRp(order.total_harga),
        statusText: isPaid ? `Lunas${lastPay ? ' - ' + lastPay.nama_metode : ''}` : 'Bayar saat ambil',
        button: sendBtn
      });
    });
  }

  window.ReceiptShare = {
    sendToWhatsApp,
    prepareReceipt,
    openFromOrderId,
    preload: () => loadHtml2Canvas().catch(() => {}),
    normalizeWaNumber,
    WA_ICON
  };
})();
