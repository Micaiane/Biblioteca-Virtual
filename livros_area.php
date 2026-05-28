<?php
// Conectar ao banco de dados
$conn = new mysqli('localhost', 'usuario', 'senha', 'sistem_impen');

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Capturar a categoria da URL
$categoria = $_GET['categoria'];

// Consulta para obter livros com base na categoria
$sql = "SELECT * FROM livros WHERE categoria = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $categoria);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros da Área <?php echo ucfirst($categoria); ?></title>
</head>
<body>
    <h1>Livros da Área <?php echo ucfirst($categoria); ?></h1>
    
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<p><strong>" . $row['titulo'] . "</strong> - " . $row['autor'] . "</p>";
        }
    } else {
        echo "<p>Nenhum livro encontrado para essa área.</p>";
    }

    // Fechar conexão
    $stmt->close();
    $conn->close();
    ?>

    <a href="principal.php">Voltar para a página principal</a>
</body>
</html>
