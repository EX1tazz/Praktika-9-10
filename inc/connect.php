<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ant';

$connect = mysqli_connect($host, $user, $password, $database);

if (!$connect) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

mysqli_set_charset($connect, 'utf8');
?>