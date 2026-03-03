<?php 
include("conexao.php");

// Recebendo dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

// Mostrando na tela
echo $nome;
echo "<br>";

echo $email;
echo "<br>";

echo $telefone;
echo "<br><br>";

// Inserindo no banco
$sql = "INSERT INTO pessoa (nome, email, telefone)
        VALUES ('$nome', '$email', '$telefone')";

if (mysqli_query($conexao, $sql)) {
    echo "Dados inseridos com sucesso!";
} else {
    echo "Erro ao inserir: " . mysqli_error($conexao);
}

mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<bodsy>
    <a href="index.html">voltar</a>
</body>
</html>