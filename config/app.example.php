<?php
/**
 * GAMS - Application Configuration
 * Auto-detects Local (WAMP) vs Production (InfinityFree)
 */
if (!defined('GAMS_ROOT'))
    die('Direct access not allowed');

// ── Environment Detection ──
$is_local = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']);
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($is_local) {
    $app_url      = $protocol . '://' . $host . '/GAMS';
    $debug        = true;
    $smtp_port    = 587;
    $smtp_encrypt = 'tls';
} else {
    // Dynamically set production URL to prevent Cross-Domain cookie dropping
    $app_url      = $protocol . '://' . $host;
    $debug        = true;
    // InfinityFree blocks port 587, use 465 (SSL) instead
    $smtp_port    = 465;
    $smtp_encrypt = 'ssl';
}

return [
    'app_name' => 'GAMS',
    'app_name_full' => 'Gondar Agricultural Marketplace System',
    'app_url' => $app_url,
    'debug' => $debug,
    'timezone' => 'Africa/Addis_Ababa',
    'version' => '1.0.0',

    // Chapa Payment Gateway
    // On production, replace TEST keys with LIVE keys
    'chapa' => [
        'secret_key' => $is_local
            ? 'CHASECK_TEST-your_local_secret_key_here'
            : 'CHASECK_LIVE-your_live_secret_key_here',
        'public_key' => $is_local
            ? 'CHAPUBK_TEST-your_local_public_key_here'
            : 'CHAPUBK_LIVE-your_live_public_key_here',
        'api_url' => 'https://api.chapa.co/v1',
        'callback_url' => $app_url . '/webhook/chapa',
        'return_url' => $app_url . '/payment/success',
    ],

    // SMTP (PHPMailer)
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => $smtp_port,
        'encryption' => $smtp_encrypt,
        'username' => 'your_email@gmail.com',
        'password' => 'your_app_password_here',
        'from_email' => 'your_email@gmail.com',
        'from_name' => 'Gondar Agricultural Marketplace System',
    ],

    // Commission & Fees (defaults, overridden by DB settings)
    'commission' => [
        'buyer_rate' => 3,   // 3% from buyer
        'farmer_rate' => 3,   // 3% from farmer
        'cashout_fee' => 3,   // 3% withdrawal fee
        'min_withdrawal' => 300, // 300 ETB minimum
    ],

    // File uploads
    'uploads' => [
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_images' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'allowed_docs' => ['jpg', 'jpeg', 'png', 'pdf'],
        'products_dir' => GAMS_ROOT . '/uploads/products/',
        'documents_dir' => GAMS_ROOT . '/uploads/documents/',
        'ids_dir' => GAMS_ROOT . '/uploads/ids/',
    ],
];
