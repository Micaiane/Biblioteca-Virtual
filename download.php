<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root"; // Substitua pelo seu nome de usuário do banco de dados
$password = ""; // Substitua pela sua senha do banco de dados
$dbname = "instituto_IMPEN";

// Criar conexão com o banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Verifica se o ID do livro foi passado na URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consulta para selecionar o livro com base no ID
    $sql = "SELECT titulo, pdf FROM livros WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($titulo, $pdfData);
    $stmt->fetch();
    $stmt->close();

    // Configurações de cabeçalho para download do PDF
    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=\"" . $titulo . ".pdf\"");
    header("Content-Length: " . strlen($pdfData));

    // Enviar o conteúdo do PDF para o navegador
    echo $pdfData;
} else {
    echo "ID do livro não fornecido.";
}

// Fechar a conexão
$conn->close();
?>
