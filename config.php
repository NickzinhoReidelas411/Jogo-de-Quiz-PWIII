<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "quiz_pentest";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

session_start();
?>