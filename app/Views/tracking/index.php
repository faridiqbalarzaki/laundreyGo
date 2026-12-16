<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Nota &amp; Transaksi - LaundryGo Aqua</title>

    <!-- Google Fonts Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- LaundryGo Design System (token & komponen panel Cek Nota) -->
    <link rel="stylesheet" href="<?= \App\Core\Helper::asset('css/laundrygo.css') ?>">
    <link rel="stylesheet" href="<?= \App\Core\Helper::asset('css/tracking.css') ?>">
    <link rel="stylesheet" href="<?= \App\Core\Helper::asset('css/toast.css') ?>">
    <link rel="icon" type="image/png" href="<?= \App\Core\Helper::asset('img/logo_icon_drop.png') ?>">
</head>
<body class="tracking-body">
    <main class="tracking-page">
        <section class="tracking-card" aria-label="Cek Nota dan Transaksi">
            <header class="login-brand-header">
                <img src="<?= \App\Core\Helper::asset('img/logo_horizontal_laundrygo.png') ?>" alt="LaundryGo" class="login-brand-logo-img">
                <div class="login-outlet-pill">
                    <span class="login-outlet-dot"></span>
                    <span>Adi Laundry, Karangploso</span>
                </div>
            </header>

            <h1 class="login-heading">Cek Nota &amp; Transaksi</h1>
            <p class="login-subheading">Masukkan kode nota untuk melihat status dan lokasi rak cucian.</p>

            <form action="index.php" method="GET" class="login-inner-box tracking-form" onsubmit="return validateTrackingSubmit(this);">
                <input type="hidden" name="page" value="tracking">

                <div class="login-field-group">
                    <label for="nota-input" class="login-field-label">Kode Nota</label>
                    <div class="track-search-row">
                        <div class="nota-prefix-wrap" id="nota-prefix-wrap">
                            <span class="nota-prefix-badge" aria-hidden="true">LG-</span>
                            <input type="text" id="nota-input" name="nota" class="form-control num-tabular tracking-input nota-prefix-input"
                                   value="<?= htmlspecialchars($inputSuffix ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="261114-001" inputmode="numeric" pattern="[0-9\-]*" maxlength="11"
                                   autocomplete="off" spellcheck="false"
                                   oninput="handleTrackInput(this)"
                                   required autofocus>
                        </div>
                        <button type="submit" id="tracking-submit-btn" class="btn btn-primary tracking-cek-btn" disabled>Cek</button>
                    </div>
                    <div style="font-size: 0.72rem; margin-top: 6px; color: var(--ink-muted);">
                        Cukup ketik angka saja (contoh: <strong style="color: var(--primary);">261114001</strong>), tanda <strong>-</strong> terisi otomatis.
                    </div>
                </div>

                <div id="nota-hint" class="tracking-hint" aria-live="polite"></div>

                <?php if (!empty($error)): ?>
                    <div class="login-error-banner tracking-error" role="alert">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>
                            <strong><?= ($errorType === 'invalid_format') ? 'Format Nomor Nota Tidak Valid' : 'Nomor Nota Tidak Ditemukan' ?></strong><br>
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($order)):
                    $items = $order['items'] ?? [];
                    $timeline = $order['timeline'] ?? [];
                    $totalItemCount = count($items);
                    $doneItemCount = 0;
                    $inProgressItemCount = 0;
                    foreach ($items as $it) {
                        $rawItSt = (string)($it['status_item'] ?? $order['status_cucian'] ?? 'Antrean');
                        $st = trim(explode('|', $rawItSt, 2)[0]);
                        if (in_array($st, ['Siap Diambil', 'Selesai', 'Sudah Diambil'], true)) {
                            $doneItemCount++;
                        } elseif (in_array($st, ['Dicuci', 'Disetrika'], true)) {
                            $inProgressItemCount++;
                        }
                    }

                    $stepDefs = [
                        ['label' => 'Diterima',     'statuses' => ['Antrean']],
                        ['label' => 'Diproses',     'statuses' => ['Dicuci', 'Disetrika']],
                        ['label' => 'Siap Diambil', 'statuses' => ['Siap Diambil']],
                        ['label' => 'Diambil',      'statuses' => ['Selesai', 'Sudah Diambil']],
                    ];

                    $orderStatus = $order['status_cucian'] ?? 'Antrean';
                    if (in_array($orderStatus, ['Selesai', 'Sudah Diambil'], true)) {
                        $currentStep = 3;
                    } elseif ($orderStatus === 'Siap Diambil' || ($totalItemCount > 0 && $doneItemCount === $totalItemCount)) {
                        $currentStep = 2;
                    } elseif ($inProgressItemCount > 0 || $doneItemCount > 0 || in_array($orderStatus, ['Dicuci', 'Disetrika'], true)) {
                        $currentStep = 1;
                    } else {
                        $currentStep = 0;
                    }

                    $stepTimes = ['-', '-', '-', '-'];
                    // Step 0: Diterima
                    $t0 = null;
                    foreach ($timeline as $tl) {
                        if (($tl['status'] ?? '') === 'Antrean' && !empty($tl['waktu_status'])) {
                            $t0 = $tl['waktu_status'];
                            break;
                        }
                    }
                    if (!$t0 && !empty($order['tanggal_masuk'])) $t0 = $order['tanggal_masuk'];
                    $stepTimes[0] = $t0 ? date('d M, H:i', strtotime($t0)) : '-';

                    // Step 1: Diproses (hanya jika sudah mencapai tahap Diproses)
                    if ($currentStep >= 1) {
                        $t1 = null;
                        foreach ($timeline as $tl) {
                            if (in_array($tl['status'] ?? '', ['Dicuci', 'Disetrika', 'Siap Diambil'], true) && !empty($tl['waktu_status'])) {
                                $t1 = $tl['waktu_status'];
                                break;
                            }
                        }
                        $stepTimes[1] = $t1 ? date('d M, H:i', strtotime($t1)) : '-';
                    }

                    // Step 2: Siap Diambil (waktu tampil hanya jika SEMUA layanan sudah siap; jika parsial tampilkan X/Y siap)
                    if ($currentStep >= 2) {
                        $t2 = null;
                        foreach ($timeline as $tl) {
                            if (($tl['status'] ?? '') === 'Siap Diambil' && !empty($tl['waktu_status'])) {
                                $t2 = $tl['waktu_status']; // ambil waktu terakhir saat seluruh item selesai
                            }
                        }
                        $stepTimes[2] = $t2 ? date('d M, H:i', strtotime($t2)) : '-';
                    } elseif ($doneItemCount > 0 && $totalItemCount > 1) {
                        $stepTimes[2] = "{$doneItemCount}/{$totalItemCount} siap";
                    }

                    // Step 3: Diambil (hanya jika sudah diambil/selesai)
                    if ($currentStep >= 3) {
                        $t3 = null;
                        foreach ($timeline as $tl) {
                            if (in_array($tl['status'] ?? '', ['Selesai', 'Sudah Diambil'], true) && !empty($tl['waktu_status'])) {
                                $t3 = $tl['waktu_status'];
                            }
                        }
                        if (!$t3 && !empty($order['tanggal_keluar'])) $t3 = $order['tanggal_keluar'];
                        $stepTimes[3] = $t3 ? date('d M, H:i', strtotime($t3)) : '-';
                    }

                    // Badge status utama yang konsisten dengan rincian per layanan
                    if ($currentStep === 3) {
                        $headerStatusLabel = 'Selesai';
                        $statusPillClass = 'is-selesai';
                    } elseif ($currentStep === 2) {
                        $headerStatusLabel = 'Siap Diambil';
                        $statusPillClass = 'is-siap';
                    } elseif ($totalItemCount > 1 && $doneItemCount > 0 && $doneItemCount < $totalItemCount) {
                        $headerStatusLabel = "Diproses ({$doneItemCount}/{$totalItemCount} Siap)";
                        $statusPillClass = 'is-dicuci';
                    } else {
                        $headerStatusLabel = $orderStatus;
                        $statusPillClass = [
                            'Antrean'      => 'is-antrean',
                            'Dicuci'       => 'is-dicuci',
                            'Disetrika'    => 'is-disetrika',
                            'Siap Diambil' => 'is-siap',
                            'Selesai'      => 'is-selesai',
                        ][$orderStatus] ?? 'is-dicuci';
                    }

                    // Ringkasan layanan & satuan campuran akurat (mis: 3 kg, 2 pcs)
                    $names = array_values(array_unique(array_column($items, 'nama_layanan')));
                    $layananLabel = $names ? implode(', ', $names) : 'Layanan Laundry';
                    $unitTotals = [];
                    foreach ($items as $it) {
                        $u = \App\Core\ServiceIcon::formatUnit($it['satuan'] ?? 'kg');
                        $unitTotals[$u] = ($unitTotals[$u] ?? 0) + (float)($it['jumlah'] ?? 0);
                    }
                    ksort($unitTotals);
                    $unitParts = [];
                    foreach ($unitTotals as $u => $qtySum) {
                        $qtyFmt = rtrim(rtrim(number_format($qtySum, 1, ',', '.'), '0'), ',');
                        $unitParts[] = "{$qtyFmt} {$u}";
                    }
                    $qtySummary = $unitParts ? implode(', ', $unitParts) : '1 kg';
                    $layananBerat = $layananLabel . ' • ' . $qtySummary;

                    if ($currentStep >= 2) {
                        $rakDisplay = $order['lokasi_rak'] ?: 'Siap di Kasir';
                    } elseif ($doneItemCount > 0 && !empty($order['lokasi_rak'])) {
                        $rakDisplay = "{$order['lokasi_rak']} ({$doneItemCount}/{$totalItemCount} layanan siap)";
                    } else {
                        $rakDisplay = 'Dalam Proses Pengerjaan';
                    }

                    $pembayaranLabel = htmlspecialchars($order['status_pembayaran'], ENT_QUOTES, 'UTF-8')
                        . ' • ' . \App\Core\Helper::rupiah($order['total_harga']);
                ?>
                    <div class="tracking-result">
                        <div class="tracking-result-head">
                            <h2 class="tracking-result-code num-tabular"><?= htmlspecialchars($order['id_pesanan'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <span class="tracking-status <?= $statusPillClass ?>"><?= htmlspecialchars($headerStatusLabel, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                        <ol class="tracking-steps" aria-label="Progres pengerjaan cucian">
                            <?php foreach ($stepDefs as $idx => $def):
                                $state = $idx < $currentStep ? 'is-done' : ($idx === $currentStep ? 'is-current' : 'is-pending');
                            ?>
                                <li class="tracking-step <?= $state ?>" <?= $idx === $currentStep ? 'aria-current="step"' : '' ?>>
                                    <span class="tracking-step-dot" aria-hidden="true"></span>
                                    <span class="tracking-step-label"><?= htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="tracking-step-time num-tabular" style="display: block; font-size: 0.65rem; color: var(--ink-muted); margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($stepTimes[$idx] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>

                        <?php if (!empty($items)): ?>
                            <div style="border: 1px solid var(--line); border-radius: 12px; padding: 10px 12px; background: var(--surface-subtle, #f8fafc);">
                                <div style="font-size: 0.72rem; font-weight: 700; color: var(--ink-muted); margin-bottom: 6px;">Rincian Status per Layanan</div>
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <?php foreach ($items as $it):
                                        $itStatus = $it['status_item'] ?? $order['status_cucian'] ?? 'Antrean';
                                        // Parse status|rak bila ada (format: "status|RAK-01" atau hanya "status")
                                        $itRak = null;
                                        if (strpos($itStatus, '|') !== false) {
                                            $parts = explode('|', $itStatus, 2);
                                            $itStatus = $parts[0];
                                            $itRak = $parts[1] !== 'N/A' ? $parts[1] : null;
                                        }
                                        $itPillClass = [
                                            'Antrean'      => 'is-antrean',
                                            'Dicuci'       => 'is-dicuci',
                                            'Disetrika'    => 'is-disetrika',
                                            'Siap Diambil' => 'is-siap',
                                            'Selesai'      => 'is-selesai',
                                        ][$itStatus] ?? 'is-antrean';
                                        $itQtyFmt = rtrim(rtrim(number_format((float)$it['jumlah'], 1, ',', '.'), '0'), ',');
                                        
                                        // Tampilkan rak jika ada (biasanya saat status Siap Diambil atau lebih)
                                        $itRakLabel = $itRak ? (preg_match('/^rak\b/i', $itRak) ? $itRak : 'Rak ' . $itRak) : '';
                                        $itRakBadge = $itRakLabel ? '<span style="font-size:0.68rem;color:#0F172A;margin-left:4px;">(' . htmlspecialchars($itRakLabel, ENT_QUOTES, 'UTF-8') . ')</span>' : '';
                                    ?>
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 0.78rem;">
                                            <span style="font-weight: 600; color: var(--ink);">
                                                <?= htmlspecialchars($it['nama_layanan'], ENT_QUOTES, 'UTF-8') ?>
                                                <span class="num-tabular" style="font-weight: 500; color: var(--ink-muted);">&bull; <?= $itQtyFmt ?> <?= htmlspecialchars(\App\Core\ServiceIcon::formatUnit($it['satuan'] ?? 'kg'), ENT_QUOTES, 'UTF-8') ?></span>
                                                <?= $itRakBadge ?>
                                            </span>
                                            <span class="tracking-status <?= $itPillClass ?>" style="font-size: 0.68rem; padding: 2px 8px;">
                                                <?= htmlspecialchars($itStatus, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <dl class="tracking-info-grid">
                            <div>
                                <dt>Pelanggan</dt>
                                <dd><?= htmlspecialchars($order['nama_pelanggan'], ENT_QUOTES, 'UTF-8') ?></dd>
                            </div>
                            <div>
                                <dt>Layanan &amp; Berat</dt>
                                <dd><?= htmlspecialchars($layananBerat, ENT_QUOTES, 'UTF-8') ?></dd>
                            </div>
                            <div>
                                <dt>Lokasi Rak</dt>
                                <dd><?= htmlspecialchars($rakDisplay, ENT_QUOTES, 'UTF-8') ?></dd>
                            </div>
                            <div>
                                <dt>Pembayaran</dt>
                                <dd class="num-tabular"><?= $pembayaranLabel ?></dd>
                            </div>
                            <div>
                                <dt>Waktu Diterima Kasir</dt>
                                <dd class="num-tabular"><?= date('d M Y, H:i', strtotime($order['tanggal_masuk'])) ?> WIB</dd>
                            </div>
                            <div>
                                <dt><?= ($currentStep === 3) ? 'Waktu Diambil Pelanggan' : 'Estimasi Waktu Selesai (SLA)' ?></dt>
                                <dd class="num-tabular"><?= date('d M Y, H:i', strtotime($order['tanggal_keluar'])) ?> WIB</dd>
                            </div>
                        </dl>
                    </div>
                <?php endif; ?>
            </form>

            <a class="login-back-btn tracking-back" href="index.php?page=login">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Kembali ke Masuk</span>
            </a>
        </section>
    </main>

    <script>
    function formatNotaDigits(raw) {
        let clean = raw.toUpperCase().replace(/^LG-?/i, '');
        let digits = clean.replace(/\D/g, '').slice(0, 10);
        if (digits.length > 6) {
            return digits.slice(0, 6) + '-' + digits.slice(6);
        }
        return digits;
    }

    function syncTrackingSubmitBtn(val) {
        const digitsCount = (val || '').replace(/\D/g, '').length;
        const btn = document.getElementById('tracking-submit-btn');
        if (btn) {
            btn.disabled = digitsCount < 9;
        }
    }

    function handleTrackInput(input) {
        input.value = formatNotaDigits(input.value);
        syncTrackingSubmitBtn(input.value);
        input.classList.remove('is-invalid');
        const wrap = document.getElementById('nota-prefix-wrap');
        if (wrap) wrap.classList.remove('is-invalid');

        const hint = document.getElementById('nota-hint');
        if (hint) hint.innerHTML = '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('nota-input');
        if (input) {
            input.value = formatNotaDigits(input.value);
            syncTrackingSubmitBtn(input.value);
        }
    });

    function validateTrackingSubmit(form) {
        const input = form.querySelector('#nota-input');
        const wrap = document.getElementById('nota-prefix-wrap');
        const val = formatNotaDigits(input.value.trim());
        input.value = val;
        const hint = document.getElementById('nota-hint');

        if (!val) {
            input.focus();
            if (hint) hint.innerHTML = '<span style="color:#B91C1C;font-weight:600;">Masukkan nomor nota terlebih dahulu.</span>';
            if (wrap) wrap.classList.add('is-invalid');
            return false;
        }

        const isFullSuffix = /^[0-9]{6}-[0-9]{3,4}$/.test(val);
        const isShortOld = /^[0-9]{1,6}$/.test(val);
        if (!isFullSuffix && !isShortOld) {
            if (hint) hint.innerHTML = `<span style="color:#B91C1C;font-weight:600;">Masukkan 9 digit angka nota (contoh: <strong>261114001</strong>).</span>`;
            if (wrap) wrap.classList.add('is-invalid');
            input.focus();
            return false;
        }

        return true;
    }
    </script>
</body>
</html>
