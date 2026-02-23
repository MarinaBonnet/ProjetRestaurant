<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use ProjetRestaurant\Newsletter\UnsubscribeHandler;

$token = $_GET['token'] ?? null;

$handler = new UnsubscribeHandler();
$handler->handle($token);
