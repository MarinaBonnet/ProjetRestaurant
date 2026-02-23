<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use ProjetRestaurant\Reservation\CancelHandler;

$token = $_GET['token'] ?? null;

$handler = new CancelHandler();
$handler->handle($token);
