<?php

use App\Core\App;
use App\Core\Container;
use App\Support\Config;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

$config = require __DIR__ . '/../config/app.php';

$app = new App(new Config($config), new Container());

return $app;
