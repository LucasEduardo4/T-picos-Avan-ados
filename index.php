<?php
// Inclui o arquivo de configuração para a conexão
include('config.php');

// Consulta SQL para pegar todos os clientes
$sql = "SELECT * FROM Clientes";
$stmt = $conn->query($sql);

// Exibir os dados
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:nth-child(odd) {
            background-color: #ffffff;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>

<h2>Lista de Clientes</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Endereço</th>
        <th>Cidade</th>
        <th>Telefone</th>
    </tr>

    <?php
    // Verifica se há registros e exibe
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row["Id_Cliente"] . "</td>";
        echo "<td>" . $row["Nome"] . "</td>";
        echo "<td>" . $row["Endereco"] . "</td>";
        echo "<td>" . $row["Cidade"] . "</td>";
        echo "<td>" . $row["Telefone"] . "</td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>

<?php
// Fecha a conexão
$conn = null;
?>
