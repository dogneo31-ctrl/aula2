<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "pessoa";

// Criar conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

// Verificar conexão
if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

?>