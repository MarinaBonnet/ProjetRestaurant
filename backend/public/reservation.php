<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use ProjetRestaurant\Reservation\ReservationHandler;

$handler = new ReservationHandler();
$handler->handle($_POST);
