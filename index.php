<?php
declare(strict_types=1);

use App\Controllers\DashboardController;

$app = require __DIR__ . '/bootstrap/app.php';

$response = $app->make(DashboardController::class)->index();
$response->send();
