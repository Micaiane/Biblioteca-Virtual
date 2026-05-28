<?php
// Inicia a sessão
session_start();

// Verifica se o usuário é administrador
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    echo "Acesso negado!";
    exit;
}

// Conectar ao banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Verificar se o formulário de pesquisa foi submetido
$filtro = '';
if (isset($_GET['pesquisa']) && !empty($_GET['pesquisa'])) {
    $pesquisa = $conn->real_escape_string($_GET['pesquisa']);
    $filtro = "WHERE id LIKE '%$pesquisa%' OR titulo LIKE '%$pesquisa%' OR autor LIKE '%$pesquisa%' OR ano_publicacao LIKE '%$pesquisa%' OR categoria LIKE '%$pesquisa%'";
}

// Recuperar livros filtrados ou todos se não houver pesquisa
$sql = "SELECT id, titulo, autor, ano_publicacao, categoria FROM livros $filtro";
$result = $conn->query($sql);

$contador = 1; // Inicia o contador
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Livros</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<h1>Gerenciar Livros</h1>
<br>
<!-- Formulário de pesquisa -->
<form method="GET" action="">
    <input type="text" id="pesquisa" name="pesquisa" value="<?php echo isset($_GET['pesquisa']) ? $_GET['pesquisa'] : ''; ?>" placeholder="Pesquise por id, título, autor, ano ou categoria">

</form>

<br>

<table border="1">
    <tr>
        <th>#</th> <!-- Coluna do contador -->
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Ano de Publicação</th>
        <th>Categoria</th>
        <th>Ações</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $contador++; ?></td> <!-- Exibe o contador e incrementa -->
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['titulo']; ?></td>
                <td><?php echo $row['autor']; ?></td>
                <td><?php echo $row['ano_publicacao']; ?></td>
                <td><?php echo $row['categoria']; ?></td>
                <td>
                    <a class="btn-edit" href="editar_livro.php?id=<?php echo $row['id']; ?>">Editar</a>
                    <a class="btn-delete" href="excluir_livro.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">Nenhum livro encontrado.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>

<?php
$conn->close();
?>
