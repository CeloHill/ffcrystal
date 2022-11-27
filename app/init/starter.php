<?php

require 'init.php';
use App\Init\Init;

session_start();
$_local = 'online';
if($_SERVER['HTTP_HOST'] == 'localhost'){
    $_local = 'local';
}

date_default_timezone_set('America/Sao_Paulo');

define('CGV', '561');
$app = new Init($_local);
$app->autoload();
