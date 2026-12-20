<?php
$host = '192.168.100.20';
$port = 3306;
$user = 'cantina';
$password = 'ifrn';
$dbname = 'cantina_ifrn';

$connect = mysqli_connect($host, $user, $password, $dbname, $port);

if (mysqli_connect_errno()) {
     die("Erro ao conectar: " . mysqli_connect_error());
}
?>
