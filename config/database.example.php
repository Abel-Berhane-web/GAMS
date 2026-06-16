<?php
/**
 * GAMS - Database Configuration
 * Auto-detects Local (WAMP) vs Production (InfinityFree)
 */
if (!defined('GAMS_ROOT'))
    die('Direct access not allowed');

// Environment Detection
$is_local = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']);

if ($is_local) {
    // ── Local WAMP Database ──
    return [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'gams_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ];
} else {
    // ── Production Database ──
    return [
        'host' => 'your_production_host',
        'port' => 3306,
        'database' => 'your_production_database',
        'username' => 'your_production_username',
        'password' => 'your_production_password',
        'charset' => 'utf8mb4',
    ];
}
