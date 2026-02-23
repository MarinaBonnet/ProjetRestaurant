<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use ProjetRestaurant\Newsletter\SubscribeHandler;

$handler = new SubscribeHandler();
$handler->handle($_POST);
