<?php
declare(strict_types=1);










if (!function_exists('env')) {
    require_once __DIR__ . '/config.php';
}

$fromAddress = trim(env('MAIL_FROM', ''));
if ($fromAddress === '') {


    $fromAddress = trim(env('SMTP_USER', ''));
}
if ($fromAddress === '') {
    $fromAddress = 'no-reply@tatianaskinandbeauty.bo';
}

return [
    'host'         => trim(env('SMTP_HOST', '')),
    'port'         => max(1, (int)env('SMTP_PORT', '587')),
    'encryption'   => strtolower(trim(env('SMTP_ENCRYPTION', 'tls'))),
    'auth'         => env('SMTP_AUTH', 'true') === 'true',
    'user'         => trim(env('SMTP_USER', '')),
    'pass'         => env('SMTP_PASS', ''),
    'timeout'      => max(5, (int)env('SMTP_TIMEOUT', '15')),
    'debug'        => max(0, min(4, (int)env('SMTP_DEBUG', '0'))),
    'from_address' => $fromAddress,
    'from_name'    => trim(env('MAIL_FROM_NAME', 'Tatiana Skin and Beauty')),
    'link_base'    => rtrim(trim(env('MAIL_LINK_BASE', '')), '/'),
];
