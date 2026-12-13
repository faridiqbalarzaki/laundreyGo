<?php
/**
 * Konfigurasi Database PostgreSQL
 * Terhubung dengan PostgreSQL (DBngin Mac Port 5433)
 * LaundryGo - Native PHP MVC Ringan
 */

return [
    'driver'   => 'pgsql',
    'host'     => '127.0.0.1',
    'port'     => 5433,
    'database' => 'db_laundryGo',
    'username' => 'postgres',
    'password' => '12345',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_PERSISTENT         => true,
    ]
];