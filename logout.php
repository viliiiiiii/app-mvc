<?php
declare(strict_types=1);

use App\Controllers\AuthController;

$app = require __DIR__ . '/bootstrap/app.php';

$response = $app->make(AuthController::class)->logout();
$response->send();
