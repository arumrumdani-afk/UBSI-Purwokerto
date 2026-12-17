<?php

use Dotenv\Dotenv;
use Symfony\Component\Console\Input\ArrayInput;

$root = dirname(__DIR__);
$environmentFile = $root.'/.env';

if (! is_file($environmentFile) && ! copy($root.'/.env.example', $environmentFile)) {
    fwrite(STDERR, "Gagal menyiapkan file .env.\n");
    exit(1);
}

require $root.'/vendor/autoload.php';

$contents = file_get_contents($environmentFile);
if ($contents === false) {
    fwrite(STDERR, "File .env tidak dapat dibaca.\n");
    exit(1);
}

$environment = Dotenv::parse($contents);
if (! empty($environment['APP_KEY'])) {
    exit(0);
}

if (! array_key_exists('APP_KEY', $environment)
    && file_put_contents($environmentFile, PHP_EOL.'APP_KEY='.PHP_EOL, FILE_APPEND) === false) {
    fwrite(STDERR, "Gagal menambahkan APP_KEY ke .env.\n");
    exit(1);
}

$app = require $root.'/bootstrap/app.php';

exit($app->handleCommand(new ArrayInput([
    'command' => 'key:generate',
    '--no-interaction' => true,
])));