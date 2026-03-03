<?php
include("conexao.php");

if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($conexao, $_POST['id']);

    $sql = "DELETE FROM pessoa WHERE id = '$id'";
    if (mysqli_query($conexao, $sql)) {
        echo "<script>alert('Pessoa excluída com sucesso!'); window.location='listarPessoa.php';</script>";
    } else {
        echo "Erro ao excluir: " . mysqli_error($conexao);
    }
} else {
    echo "ID não informado!";
}

mysqli_close($conexao);
?>