<?php
include("conexao.php");

// Recebe o termo de pesquisa do formulário
$pesquisa = '';
if (isset($_POST['nome'])) {
    $pesquisa = mysqli_real_escape_string($conexao, $_POST['nome']);
}

// Consulta usando LIKE
$sql = "SELECT * FROM pessoa WHERE nome LIKE '%$pesquisa%'";
$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    die("Erro na consulta: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Pessoas</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
        form { margin-bottom: 20px; }
        input { padding: 8px; width: 200px; }
        button { padding: 8px 12px; cursor: pointer; }
        table { border-collapse: collapse; width: 80%; margin: 0 auto; }
        th, td { border: 1px solid #333; padding: 8px 12px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>

<h2>Pesquisar Pessoas por Nome</h2>

<form method="post" action="">
    <input type="text" name="nome" placeholder="Digite parte do nome" value="<?= htmlspecialchars($pesquisa) ?>" required autocomplete="off">
    <button type="submit">Pesquisar</button>
</form>

<?php if (mysqli_num_rows($resultado) > 0) : ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($resultado)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['telefone']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php elseif ($pesquisa != ''): ?>
    <p>Nenhuma pessoa encontrada com esse nome.</p>
<?php endif; ?>

</body>
</html>

<?php
mysqli_close($conexao);
?>