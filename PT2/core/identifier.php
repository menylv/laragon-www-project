<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
define('BASE_URL', $basePath);

?>