<?php 
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'sistema_presenca';
$port = 3307;

$mysqli = new mysqli($host, $user, $pass, $dbname, $port);

if($mysqli->connect_error) {
    die("Falha na conexao:(" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>