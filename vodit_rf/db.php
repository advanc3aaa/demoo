<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "vodit_rf");

if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
