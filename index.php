<?php
include "autoload.php";
// require __DIR__ . '/vendor/autoload.php';
use vendor\myframe\Application;

$app = new Application();
$app->run();

// $log = new Monolog\Logger('name');
// $log->pushHandler(new Monolog\Handler\StreamHandler('app.log', Monolog\Logger::WARNING));
// $log->warning('Foo');


?>