<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$config = require __DIR__ . '/../config/app.php';

$app = new App\Core\App($config);
$app->run();
