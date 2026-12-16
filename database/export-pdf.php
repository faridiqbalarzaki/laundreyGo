<?php
/**
 * Script Export Data PostgreSQL ke PDF / HTML
 * LaundryGo - Native PHP MVC Ringan
 * Jalankan: http://localhost:8000/database/export-pdf.php
 * Atau via CLI: php database/export-pdf.php
 * 
 * Catatan: Script ini menampilkan data dalam format HTML yang
 * bisa dicetak ke PDF melalui browser (Ctrl+P -> Simpan sebagai PDF).
 * Library mPDF auto-download dinonaktifkan untuk menghindari error
 * versi library; gunakan printer PDF bawaan browser saja.
 */

require __DIR__ . '/../config/database.php';

$config = require __DIR__ . '/../config/database.php';

$host     = $config['host'];
$port     = $config['port'];
$dbName   = $config['database'];
$user     = $config['username'];
$password = $config['password'];
$sslStr   = !empty($config['sslmode']) ? ';sslmode=' . $config['sslmode'] : '';

$isCli = (php_sapi_name() === 'cli');

function out($msg, $isCli) {
    if ($isCli) {
        echo $msg . "\n";
    } else {
        echo nl2br(htmlspecialchars((string)$msg)) . "<br>";
    }
}

out("=== EXPORT DATA POSTGRESQL LAUNDRYGO KE PDF ===", $isCli);

// 1. Koneksi ke database postgres default untuk cek database target
try {
    $dsnDefault = "pgsql:host={$host};port={$port};dbname=postgres{$sslStr}";
    $pdoInit = new PDO($dsnDefault, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdoInit->prepare("SELECT 1 FROM pg_database WHERE datname = :dbname");
    $stmt->execute(['dbname' => $dbName]);
    $exists = $stmt->fetchColumn();

    if (!$exists) {
        out("[ERROR] Database '{$dbName}' belum ada. Buat database terlebih dahulu via migrate.php", $isCli);
        die;
    } else {
        out("[INFO] Database '{$dbName}' tersedia.", $isCli);
    }
} catch (PDOException $e) {
    out("[ERROR] Gagal konek: " . $e->getMessage(), $isCli);
    die;
}

// 2. Konek ke database target
try {
    $dsnTarget = "pgsql:host={$host};port={$port};dbname={$dbName}{$sslStr}";
    $pdo = new PDO($dsnTarget, $user, $password, $config['options']);
    out("[OK] Berhasil terhubung ke database '{$dbName}'.", $isCli);
} catch (PDOException $e) {
    out("[ERROR] Gagal konek ke database target: " . $e->getMessage(), $isCli);
    die;
}

// 3. Daftar tabel yang akan diexport
$tables = [
    'role', 'anggota', 'pelanggan', 'kategori_layanan', 'layanan',
    'pesanan', 'detail_pesanan', 'metode_pembayaran', 'pembayaran',
    'kategori_pengeluaran', 'pengeluaran', 'riwayat_status'
];

// 4. Build HTML laporan
$html = '<!DOCTYPE html>';
$html .= '<html lang="id">';
$html .= '<head>';
$html .= '<meta charset="UTF-8">';
$html .= '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
$html .= '<title>Laporan Data PostgreSQL - LaundryGo Aqua</title>';
$html .= '<style>';
$html .= 'body { font-family: system-ui, -apple-system, sans-serif; margin: 40px; color: #1e293b; }';
$html .= 'h1 { color: #0f172a; text-align: center; margin-bottom: 20px; }';
$html .= 'p { text-align: center; color: #64748b; margin-bottom: 30px; }';
$html .= '.table { width: 100%; border-collapse: collapse; margin: 20px 0; }';
$html .= '.table th, .table td { border: 1px solid #cbd5e1; padding: 8px 12px; font-size: 0.85rem; }';
$html .= '.table th { background: #f3f8fc; color: #475569; font-weight: 600; }';
$html .= '.table tr:nth-child(even) { background: #f8fafc; }';
$html .= '.table tr:hover { background: #f1f5f9; }';
$html .= '.section { margin: 40px 0; }';
$html .= '</style>';
$html .= '</head>';
$html .= '<body>';

// Judul
$html .= '<h1>Laporan Data PostgreSQL - LaundryGo Aqua</h1>';
$html .= '<p>Digenerate pada: ' . date('d-m-Y H:i:s') . '</p>';

foreach ($tables as $table) {
    $html .= '<div class="section">';
    $html .= '<h2 style="color:#0f172a;border-bottom:2px solid #cbd5e1;padding-bottom:8px;">' . ucfirst($table) . '</h2>';
    try {
        $stmt = $pdo->query("SELECT * FROM {$table} LIMIT 20");
        $rows = $stmt->fetchAll();
        $html .= '<p style="color:#64748b;font-size:0.8rem;">Menampilkan 20 dari ' . ($stmt->rowCount() ?? '?') . ' baris.</p>';
        $html .= '<table class="table">';
        $html .= '<thead>';
        $html .= '<tr>';
        if ($rows) {
            foreach (array_keys($rows[0]) as $key) {
                $html .= '<th style="padding:8px 12px;">' . htmlspecialchars((string)$key) . '</th>';
            }
        }
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td style="padding:8px 12px;">' . htmlspecialchars((string)$cell) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody>';
        $html .= '</table>';
    } catch (Exception $e) {
        $html .= '<p style="color:#ef4444;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    $html .= '</div>';
}

// Footer
$html .= '<div style="margin-top:40px;padding-top:20px;border-top:1px solid #e2e8f0;font-size:0.75rem;color:#64748b;text-align:center;">';
$html .= 'Digenerate oleh LaundryGo Assistant | ' . date('d-m-Y H:i:s') . '';
$html .= '</div>';

$html .= '</body>';
$html .= '</html>';

// Output
if ($isCli) {
    echo $html . "\n";
} else {
    // Kirim ke browser sebagai HTML yang bisa dicetak ke PDF
    header('Content-Type: text/html; charset=utf-8');
    echo $html;
}

// 5. Tutup koneksi
$pdo = null;

out("\n=== EXPORT SELESAI ===", $isCli);
