<?php
// Dijalankan dari dalam folder project sipustaka_hmvc

// 1) composer.json: autoload Modules + merge-plugin
$j = json_decode(file_get_contents('composer.json'), true);
$j['autoload']['psr-4']['Modules\\'] = 'Modules/';
$j['extra']['merge-plugin'] = ['include' => ['Modules/*/composer.json']];
$j['config']['allow-plugins']['wikimedia/composer-merge-plugin'] = true;
file_put_contents('composer.json', json_encode($j, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

// 2) .env: koneksi MySQL db_sipustaka
$env = file_get_contents('.env');
$set = [
    'APP_NAME' => 'SiPustaka',
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => '3306',
    'DB_DATABASE' => 'db_sipustaka',
    'DB_USERNAME' => 'root',
    'DB_PASSWORD' => '',
];
foreach ($set as $k => $v) {
    $line = $k.'='.$v;
    if (preg_match('/^#?\s*'.$k.'=.*$/m', $env)) {
        $env = preg_replace('/^#?\s*'.$k.'=.*$/m', $line, $env, 1);
    } else {
        $env .= PHP_EOL.$line;
    }
}
file_put_contents('.env', $env);
echo "composer.json dan .env berhasil diatur\n";
