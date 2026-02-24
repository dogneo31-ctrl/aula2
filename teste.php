<?php

$conn = require 'db.php';

$result = mysqli_query($conn, "SELECT NOW() AS hora");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo " Conexão funcionando!<br>";
    echo "Hora do banco: " . $row['hora'];
} else {
    echo " Erro na consulta: " . mysqli_error($conn);
}

mysqli_close($conn);
?>