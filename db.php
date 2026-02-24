<?php
$host = "localhost";
$dbname = "aula2";
$username = "root";
$password = "";


$conn = mysqli_connect($host, $username, $password, $dbname);


if (!$conn) {
    die(" Erro na conexão: " . mysqli_connect_error());
}


return $conn;
?>