<?php
$host = "localhost";
$user = "root"; // seu usuário do MySQL
$pass = ""; // sua senha do MySQL (deixe vazio se não tiver)
$dbname = "projeto1"; // nome do banco de dados

$conn = new mysqli($host, $user, $pass, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
