<!-- MODAL TAMBAH PELANGGAN CEPAT (GLOBAL) -->
<div class="modal-backdrop" id="addCustomerGlobalModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Pelanggan Baru</h3>
            <button type="button" class="btn-close-modal" onclick="closeAddCustomerModal()">&times;</button>
        </div>
        <form action="<?= \App\Core\Helper::url('pelanggan', ['action' => 'store']) ?>" method="POST" id="addCustomerForm">
            <div class="modal-body">
                <div class="form-group">
                    <label for="newCustNama">Nama Lengkap Pelanggan:</label>
                    <input type="text" name="nama_pelanggan" id="newCustNama" class="form-input" required placeholder="Contoh: Amanda Putri" minlength="2" maxlength="100" pattern="^[a-zA-Z\s\.\'\-]+$" title="Nama hanya boleh berisi huruf, spasi, titik (min 2 karakter)">
                </div>
                <div class="form-group">
                    <label for="newCustTelp">Nomor WhatsApp / HP:</label>
                    <input type="tel" name="no_telepon" id="newCustTelp" class="form-input" required placeholder="Contoh: 081234567890" oninput="this.value=this.value.replace(/[^0-9+]/g,'')" pattern="^(\+62|62|08)[0-9]{8,13}$" title="Nomor HP Indonesia yang valid: diawali 08, 62, atau +62 (10-15 digit)">
                    <small style="color: #64748b; font-size: 0.72rem; margin-top: 3px; display: block;">Format nomor HP: contoh 08123456789 (10-15 digit)</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAddCustomerModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL BANTUAN SHORTCUT KEYBOARD -->
<div class="modal-backdrop" id="keyboardShortcutModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Pintasan Keyboard (Shortcuts)</h3>
            <button type="button" class="btn-close-modal" onclick="closeShortcutModal()">&times;</button>
        </div>
        <div class="modal-body">
            <table class="shortcut-table">
                <tr><td><kbd>F2</kbd></td><td>Buka Kasir POS / Simpan & Cetak Pesanan</td></tr>
                <tr><td><kbd>F3</kbd></td><td>Cetak Label Stiker Thermal (58x40mm)</td></tr>
                <tr><td><kbd>N</kbd></td><td>Buka Modal Tambah Pelanggan Baru</td></tr>
                <tr><td><kbd>/</kbd></td><td>Fokus ke Pencarian Global / Pelanggan</td></tr>
                <tr><td><kbd>Esc</kbd></td><td>Tutup Modal / Drawer yang Aktif</td></tr>
            </table>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeShortcutModal()">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL PILIH CETAK (STRUK KASIR VS LABEL STIKER) -->
<div class="modal-backdrop" id="printSelectModal" style="display:none;">
    <div class="modal-box" style="max-width:440px;">
        <div class="modal-header">
            <h3 class="modal-title">Cetak Dokumen Pesanan</h3>
            <button type="button" class="btn-close-modal" onclick="closePrintModal()">&times;</button>
        </div>
        <div class="modal-body text-center">
            <p class="text-muted" style="margin-bottom:20px;">Pilih format dokumen yang ingin dicetak ke printer:</p>
            <div class="print-options-grid">
                <button type="button" class="btn-print-choice" onclick="executePrintReceipt()">
                    <div class="choice-icon" style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;background:#F0F9FF;color:#0369A1;margin:0 auto 8px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                    </div>
                    <div class="choice-title">Struk Nota Kasir</div>
                    <div class="choice-sub text-muted">Format Thermal 58mm / 80mm</div>
                </button>
                <button type="button" class="btn-print-choice" onclick="executePrintLabel()">
                    <div class="choice-icon" style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;background:#F0F9FF;color:#0369A1;margin:0 auto 8px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><circle cx="7" cy="7" r="1"/></svg>
                    </div>
                    <div class="choice-title">Label Stiker Pakaian</div>
                    <div class="choice-sub text-muted">Format Label 58x40mm</div>
                </button>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-block" onclick="closePrintModal()">Selesai & Tutup</button>
        </div>
    </div>
</div>

<script>
let activePrintOrderId = null;

function openAddCustomerModal(initialName = '') {
    const modal = document.getElementById('addCustomerGlobalModal');
    if (modal) {
        modal.style.display = 'flex';
        const nameInput = document.getElementById('newCustNama');
        if (nameInput) {
            nameInput.value = initialName;
            nameInput.focus();
        }
    }
}

function closeAddCustomerModal() {
    const modal = document.getElementById('addCustomerGlobalModal');
    if (modal) modal.style.display = 'none';
}

function openShortcutModal() {
    document.getElementById('keyboardShortcutModal').style.display = 'flex';
}
function closeShortcutModal() {
    document.getElementById('keyboardShortcutModal').style.display = 'none';
}

function openPrintModal(orderId) {
    activePrintOrderId = orderId;
    document.getElementById('printSelectModal').style.display = 'flex';
}
function closePrintModal() {
    document.getElementById('printSelectModal').style.display = 'none';
}

async function executePrintReceipt() {
    if (!activePrintOrderId) return;
    await loadOrderToThermalPrint(activePrintOrderId, 'receipt');
    window.print();
}

async function executePrintLabel() {
    if (!activePrintOrderId) return;
    await loadOrderToThermalPrint(activePrintOrderId, 'label');
    const printArea = document.getElementById('thermal-print-area');
    document.body.classList.add('printing-legacy-label');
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
        document.body.classList.remove('printing-legacy-label');
        if (pageStyle) pageStyle.remove();
        if (printArea) printArea.style.display = 'none';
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
</script>
