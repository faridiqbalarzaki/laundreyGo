<?php
namespace App\Core;

/**
 * Class ServiceIcon
 * Single Source of Truth untuk aset logo layanan (assets/img/services/*.svg),
 * pemformatan satuan (kg, pcs, pasang, m2 -> m²), dan alur pengerjaan produksi.
 */
class ServiceIcon {
    /**
     * Katalog lengkap 14 aset ikon layanan di assets/img/services/
     */
    public static function catalog(): array {
        return [
            'cuci-setrika' => [
                'label'    => 'Cuci & Setrika (Pakaian)',
                'file'     => 'img/services/cuci-setrika.svg',
                'bg'       => 'rgba(2, 132, 199, 0.10)',
                'color'    => '#0284C7',
                'keywords' => ['cuci kering + setrika', 'cuci setrika', 'cuci komplit', 'kiloan', 'pakaian', 'baju', 'kemeja']
            ],
            'cuci-kering' => [
                'label'    => 'Cuci Kering / Mesin Cuci',
                'file'     => 'img/services/cuci-kering.svg',
                'bg'       => 'rgba(14, 165, 233, 0.11)',
                'color'    => '#0369A1',
                'keywords' => ['cuci kering saja', 'cuci saja', 'cuci lipat', 'dry clean']
            ],
            'setrika' => [
                'label'    => 'Setrika Uap',
                'file'     => 'img/services/setrika.svg',
                'bg'       => 'rgba(6, 182, 212, 0.11)',
                'color'    => '#0891B2',
                'keywords' => ['setrika']
            ],
            'kilat' => [
                'label'    => 'Kilat / Express',
                'file'     => 'img/services/kilat.svg',
                'bg'       => 'rgba(245, 158, 11, 0.13)',
                'color'    => '#D97706',
                'keywords' => ['kilat', 'express', 'ekspres', 'cepat', 'vip']
            ],
            'bed-cover' => [
                'label'    => 'Bed Cover & Sprei',
                'file'     => 'img/services/bed-cover.svg',
                'bg'       => 'rgba(16, 185, 129, 0.11)',
                'color'    => '#059669',
                'keywords' => ['bed cover', 'bedcover', 'sprei', 'kasur', 'matras']
            ],
            'selimut' => [
                'label'    => 'Selimut & Handuk',
                'file'     => 'img/services/selimut.svg',
                'bg'       => 'rgba(20, 184, 166, 0.11)',
                'color'    => '#0D9488',
                'keywords' => ['selimut', 'blanket', 'handuk', 'quilt']
            ],
            'sepatu' => [
                'label'    => 'Sepatu & Sandal',
                'file'     => 'img/services/sepatu.svg',
                'bg'       => 'rgba(99, 102, 241, 0.10)',
                'color'    => '#4F46E5',
                'keywords' => ['sepatu', 'sandal', 'sneaker', 'shoes', 'boots', 'heels']
            ],
            'karpet' => [
                'label'    => 'Karpet & Permadani',
                'file'     => 'img/services/karpet.svg',
                'bg'       => 'rgba(139, 92, 246, 0.10)',
                'color'    => '#7C3AED',
                'keywords' => ['karpet', 'permadani', 'sajadah', 'tikar', 'keset', 'sofa', 'springbed']
            ],
            'gorden' => [
                'label'    => 'Gorden & Tirai',
                'file'     => 'img/services/gorden.svg',
                'bg'       => 'rgba(14, 165, 233, 0.10)',
                'color'    => '#0284C7',
                'keywords' => ['gorden', 'gordyn', 'tirai', 'vitrase', 'curtain']
            ],
            'jas' => [
                'label'    => 'Jas, Blazer & Gaun',
                'file'     => 'img/services/jas.svg',
                'bg'       => 'rgba(51, 65, 85, 0.10)',
                'color'    => '#334155',
                'keywords' => ['jas', 'blazer', 'kebaya', 'gaun', 'dress', 'almamater', 'batik', 'stelan', 'setelan']
            ],
            'jaket' => [
                'label'    => 'Jaket & Hoodie',
                'file'     => 'img/services/jaket.svg',
                'bg'       => 'rgba(2, 132, 199, 0.10)',
                'color'    => '#0369A1',
                'keywords' => ['jaket', 'hoodie', 'sweater', 'coat', 'mantel', 'kulit', 'jeans', 'denim']
            ],
            'tas' => [
                'label'    => 'Tas, Ransel & Koper',
                'file'     => 'img/services/tas.svg',
                'bg'       => 'rgba(234, 88, 12, 0.10)',
                'color'    => '#EA580C',
                'keywords' => ['tas', 'ransel', 'koper', 'bag', 'carrier', 'dompet', 'helm', 'stroller']
            ],
            'boneka' => [
                'label'    => 'Boneka & Bantal',
                'file'     => 'img/services/boneka.svg',
                'bg'       => 'rgba(236, 72, 153, 0.10)',
                'color'    => '#DB2777',
                'keywords' => ['boneka', 'bantal', 'guling', 'plush', 'baby', 'bayi']
            ],
            'satuan' => [
                'label'    => 'Item Satuan Umum',
                'file'     => 'img/services/satuan.svg',
                'bg'       => 'rgba(16, 185, 129, 0.11)',
                'color'    => '#059669',
                'keywords' => ['satuan', 'pcs', 'item', 'khusus']
            ],
        ];
    }

    /**
     * Resolve key ikon valid berdasarkan ikon tersimpan atau deteksi otomatis dari nama/satuan/kategori.
     */
    public static function resolveKey(string $nama, ?string $savedIcon = null, ?string $satuan = null, ?string $kategori = null): string {
        $catalog = self::catalog();
        $saved = trim((string)$savedIcon);
        if ($saved !== '' && isset($catalog[$saved])) {
            return $saved;
        }

        $n = mb_strtolower(trim($nama));
        $u = mb_strtolower(trim((string)$satuan));
        $k = mb_strtolower(trim((string)$kategori));

        // 1. Cek item spesifik terlebih dahulu (prioritas tinggi agar "Cuci Karpet" -> karpet, bukan cuci-kering)
        $specificOrder = ['karpet', 'gorden', 'sepatu', 'bed-cover', 'selimut', 'jas', 'jaket', 'tas', 'boneka'];
        foreach ($specificOrder as $key) {
            foreach ($catalog[$key]['keywords'] as $kw) {
                if (str_contains($n, $kw)) {
                    return $key;
                }
            }
        }

        // 2. Cek Kilat / Express
        if (str_contains($n, 'kilat') || str_contains($n, 'express') || str_contains($n, 'ekspres') || str_contains($k, 'express')) {
            // Jika eksplisit "Setrika Kilat" tanpa cuci, tetap pakai ikon setrika
            if (str_contains($n, 'setrika') && !str_contains($n, 'cuci')) {
                return 'setrika';
            }
            return 'kilat';
        }

        // 3. Cek Setrika Saja vs Cuci Kering Saja vs Cuci + Setrika
        $hasSetrika = str_contains($n, 'setrika');
        $hasCuci = str_contains($n, 'cuci') || str_contains($n, 'wash') || str_contains($n, 'laundry');
        if ($hasSetrika && !$hasCuci) {
            return 'setrika';
        }
        if (str_contains($n, 'kering saja') || ($hasCuci && !$hasSetrika && ($u === 'kg' || $u === ''))) {
            return 'cuci-kering';
        }
        if ($hasCuci && $hasSetrika) {
            return 'cuci-setrika';
        }

        // 4. Fallback berdasarkan satuan hitung
        if ($u === 'pasang') return 'sepatu';
        if ($u === 'm2') return 'karpet';
        if ($u === 'pcs' || str_contains($k, 'satuan')) return 'satuan';

        return 'cuci-setrika';
    }

    /**
     * Mengembalikan path URL aset SVG untuk key layanan tertentu.
     */
    public static function assetUrl(string $key): string {
        $catalog = self::catalog();
        $file = $catalog[$key]['file'] ?? $catalog['cuci-setrika']['file'];
        return Helper::asset($file);
    }

    /**
     * Mengembalikan metadata lengkap ikon layanan (key, url, bg, color, label).
     */
    public static function meta(string $nama, ?string $savedIcon = null, ?string $satuan = null, ?string $kategori = null): array {
        $catalog = self::catalog();
        $key = self::resolveKey($nama, $savedIcon, $satuan, $kategori);
        $entry = $catalog[$key] ?? $catalog['cuci-setrika'];
        return [
            'key'   => $key,
            'url'   => Helper::asset($entry['file']),
            'bg'    => $entry['bg'],
            'color' => $entry['color'],
            'label' => $entry['label']
        ];
    }

    /**
     * Format label satuan agar m2 selalu tampil rapi sebagai m².
     */
    public static function formatUnit(?string $satuan): string {
        $u = trim((string)($satuan ?: 'kg'));
        return strtolower($u) === 'm2' ? 'm²' : $u;
    }

    public const WORKFLOW_LABELS = [
        'wash_iron' => 'Cuci → Setrika',
        'wash_only' => 'Cuci Saja',
        'iron_only' => 'Setrika Saja',
    ];

    /**
     * Single Source of Truth alur pengerjaan produksi (sinkron antara Tarif Admin, Kasir & Petugas Produksi).
     * Selalu memprioritaskan $savedAlur yang tersimpan di kolom layanan.alur_pengerjaan.
     * Mengembalikan ['mode' => 'wash_iron'|'wash_only'|'iron_only', 'label' => string]
     */
    public static function workflow(string $nama, ?string $kategori = null, ?string $satuan = null, ?string $savedAlur = null): array {
        $saved = strtolower(trim((string)$savedAlur));
        if ($saved !== '' && isset(self::WORKFLOW_LABELS[$saved])) {
            return ['mode' => $saved, 'label' => self::WORKFLOW_LABELS[$saved]];
        }

        $n = mb_strtolower(trim($nama));
        $u = mb_strtolower(trim((string)$satuan));
        $k = mb_strtolower(trim((string)$kategori));

        $hasSetrika = str_contains($n, 'setrika');
        $hasCuci = str_contains($n, 'cuci');
        $isKilat = str_contains($n, 'kilat') || str_contains($n, 'express') || str_contains($k, 'express');

        // 1. Setrika Saja (mis. "Setrika Saja", "Setrika Kilat")
        if ($hasSetrika && !$hasCuci) {
            return ['mode' => 'iron_only', 'label' => self::WORKFLOW_LABELS['iron_only']];
        }

        // 2. Layanan eksplisit Cuci + Setrika atau Kilat umum
        if (($hasCuci && $hasSetrika) || ($isKilat && !$hasSetrika && !in_array($u, ['pasang', 'm2'], true))) {
            return ['mode' => 'wash_iron', 'label' => self::WORKFLOW_LABELS['wash_iron']];
        }

        // 3. Item non-setrika / cuci khusus (Cuci Kering Saja, Sepatu, Karpet, Bed Cover, Selimut, Tas, Boneka, Guling, pasang, m2)
        $noIronKeywords = ['kering saja', 'cuci saja', 'sepatu', 'sandal', 'karpet', 'permadani', 'sajadah', 'bed cover', 'bedcover', 'selimut', 'handuk', 'tas', 'ransel', 'koper', 'boneka', 'bantal', 'guling', 'helm', 'stroller', 'sofa', 'kasur'];
        if (in_array($u, ['pasang', 'm2'], true)) {
            return ['mode' => 'wash_only', 'label' => self::WORKFLOW_LABELS['wash_only']];
        }
        foreach ($noIronKeywords as $kw) {
            if (str_contains($n, $kw)) {
                return ['mode' => 'wash_only', 'label' => self::WORKFLOW_LABELS['wash_only']];
            }
        }

        // Default untuk pakaian/jas/gorden/kiloan umum
        return ['mode' => 'wash_iron', 'label' => self::WORKFLOW_LABELS['wash_iron']];
    }

    /**
     * Daftar ringkas katalog untuk dikirim ke frontend JS (Admin Modal & POS & Petugas).
     */
    public static function clientCatalog(): array {
        $out = [];
        foreach (self::catalog() as $key => $entry) {
            $out[$key] = [
                'key'      => $key,
                'label'    => $entry['label'],
                'url'      => Helper::asset($entry['file']),
                'bg'       => $entry['bg'],
                'color'    => $entry['color'],
                'keywords' => $entry['keywords']
            ];
        }
        return $out;
    }
}
