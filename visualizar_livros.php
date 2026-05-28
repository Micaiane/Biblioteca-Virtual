<?php
// Conectar ao banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Consulta para selecionar todos os livros
$sql = "SELECT id, titulo, autor, ano_publicacao, categoria FROM livros";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Virtual</title>
</head>
<body>
    <h1>Biblioteca Virtual</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Ano de Publicação</th>
            <th>Categoria</th>
            <th>Ação</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            // Exibe os dados de cada livro
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['titulo']) . "</td>";
                echo "<td>" . htmlspecialchars($row['autor']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ano_publicacao']) . "</td>";
                echo "<td>" . htmlspecialchars($row['categoria']) . "</td>";
                echo "<td><a href='ver_pdf.php?id=" . $row['id'] . "' target='_blank'>Ver PDF</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Nenhum livro encontrado.</td></tr>";
        }
        ?>

    </table>
</body>
</html>

<?php
// Fechar a conexão
$conn->close();
?>

