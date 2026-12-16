<?php
/**
 * Konfigurasi Database PostgreSQL
 * LaundryGo - Native PHP MVC Ringan
 *
 * Di hosting (Railway/cloud), koneksi diambil dari environment variable:
 *   DATABASE_URL (postgres://user:pass@host:port/db) atau PGHOST/PGPORT/PGDATABASE/PGUSER/PGPASSWORD.
 * Jika tidak ada, fallback ke nilai lokal di bawah.
 */

$env = static function (string $key, $default = null) {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return ($value === false || $value === null || $value === '') ? $default : $value;
};

$config = [
    'driver'   => 'pgsql',
    'host'     => $env('PGHOST', '127.0.0.1'),
    'port'     => (int) $env('PGPORT', 5432),
    'database' => $env('PGDATABASE', 'db_laundryGo'),
    'username' => $env('PGUSER', 'faiza'),
    'password' => (string) $env('PGPASSWORD', ''),
    'sslmode'  => $env('PGSSLMODE', null),
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Emulasi prepare = 1 round-trip per query; prepare native ke pooler remote butuh ~3x round-trip
        PDO::ATTR_EMULATE_PREPARES   => true,
    ],
];

$databaseUrl = $env('DATABASE_URL');
if ($databaseUrl !== null) {
    $parts = parse_url($databaseUrl);
    if ($parts !== false) {
        $config['host']     = $parts['host'] ?? $config['host'];
        $config['port']     = isset($parts['port']) ? (int) $parts['port'] : $config['port'];
        $config['username'] = isset($parts['user']) ? rawurldecode($parts['user']) : $config['username'];
        $config['password'] = isset($parts['pass']) ? rawurldecode($parts['pass']) : $config['password'];
        $config['database'] = isset($parts['path']) ? ltrim($parts['path'], '/') : $config['database'];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
            if (!empty($query['sslmode'])) {
                $config['sslmode'] = $query['sslmode'];
            }
        }
    }
}

return $config;
