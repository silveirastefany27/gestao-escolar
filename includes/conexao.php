<?php
$host = "localhost";
$user = "root";
$pass = "12345678";
$dbname = "escola_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>