<?php
include("conexao.php");

// Se vier POST com 'atualizar', atualiza o banco
if (isset($_POST['atualizar'])) {
    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $telefone = mysqli_real_escape_string($conexao, $_POST['telefone']);

    $sql = "UPDATE pessoa SET nome='$nome', email='$email', telefone='$telefone', updatedAt=NOW() WHERE id='$id'";

    if (mysqli_query($conexao, $sql)) {
        echo "<script>alert('Pessoa atualizada com sucesso!'); window.location='listarPessoa.php';</script>";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }
    mysqli_close($conexao);
    exit;
}

// Se vier POST com id para editar, busca os dados
if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $sql = "SELECT * FROM pessoa WHERE id='$id'";
    $resultado = mysqli_query($conexao, $sql);

    if (!$resultado || mysqli_num_rows($resultado) == 0) {
        die("Pessoa não encontrada.");
    }

    $pessoa = mysqli_fetch_assoc($resultado);
} else {
    die("ID não informado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pessoa</title>
    <style>
        form { width: 300px; margin: 50px auto; }
        input { width: 100%; padding: 8px; margin: 5px 0; }
        button { padding: 8px 12px; background-color: #2c7; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Editar Pessoa</h2>

<form method="post" action="">
    <input type="hidden" name="id" value="<?= htmlspecialchars($pessoa['id']) ?>">

    <label>Nome:</label>
    <input type="text" name="nome" value="<?= htmlspecialchars($pessoa['nome']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($pessoa['email']) ?>" required>

    <label>Telefone:</label>
    <input type="text" name="telefone" value="<?= htmlspecialchars($pessoa['telefone']) ?>" required>

    <button type="submit" name="atualizar">Atualizar</button>
</form>

</body>
</html>

<?php
mysqli_close($conexao);
?>