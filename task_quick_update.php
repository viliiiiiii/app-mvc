<?php
declare(strict_types=1);

use App\Controllers\TaskController;

$app = require __DIR__ . '/bootstrap/app.php';

$response = $app->make(TaskController::class)->quickUpdate();
$response->send();
