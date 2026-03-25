<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "real_estate_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Помилка підключення до БД: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>