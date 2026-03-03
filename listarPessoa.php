<?php
include("conexao.php");

// Consulta todos os registros
$sql = "SELECT * FROM pessoa";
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
    <title>Lista de Pessoas</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        button {
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
        }
        .editar { background-color: #2c7; color: white; border: none; }
        .excluir { background-color: #c22; color: white; border: none; }
    </style>
</head>
<body>

<table>
    <caption>Lista de Pessoas</caption>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Criado em</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($resultado)) : ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telefone']) ?></td>
                <td><?= htmlspecialchars($row['createdAt']) ?></td>

                <!-- Editar -->
                <td>
                    <form method="post" action="editarPessoa.php">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="editar">Editar</button>
                    </form>
                </td>

                <!-- Excluir -->
                <td>
                    <form method="post" action="excluirPessoa.php" onsubmit="return confirm('Tem certeza que quer excluir?');">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="excluir">Excluir</button>
                    </form>
                </td>

            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
 <a href="index.html">voltar</a>
</body>
</html>

<?php
mysqli_close($conexao);
?>