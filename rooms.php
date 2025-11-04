<?php
declare(strict_types=1);

use App\Controllers\RoomController;

$app = require __DIR__ . '/bootstrap/app.php';

$response = $app->make(RoomController::class)->index();
$response->send();
