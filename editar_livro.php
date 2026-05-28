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

// Recupera o ID do livro
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Recupera os dados do livro
    $sql = "SELECT * FROM livros WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $livro = $result->fetch_assoc();
} else {
    echo "ID do livro não fornecido!";
    exit;
}

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $ano_publicacao = $_POST['ano_publicacao'];
    $categoria = $_POST['categoria'];

    // Verifica se um novo PDF foi enviado
    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['pdf']['tmp_name'];
        $fileType = $_FILES['pdf']['type'];

        if ($fileType == "application/pdf") {
            $pdfData = file_get_contents($fileTmpPath);

            // Atualiza o livro com o novo PDF
            $stmt = $conn->prepare("UPDATE livros SET titulo = ?, autor = ?, ano_publicacao = ?, categoria = ?, pdf = ? WHERE id = ?");
            $stmt->bind_param("ssissi", $titulo, $autor, $ano_publicacao, $categoria, $pdfData, $id);
        } else {
            echo "O arquivo enviado não é um PDF.";
            exit;
        }
    } else {
        // Atualiza o livro sem alterar o PDF
        $stmt = $conn->prepare("UPDATE livros SET titulo = ?, autor = ?, ano_publicacao = ?, categoria = ? WHERE id = ?");
        $stmt->bind_param("ssisi", $titulo, $autor, $ano_publicacao, $categoria, $id);
    }

    if ($stmt->execute()) {
        echo "Livro atualizado com sucesso!";
        header("Location: gerenciar_livros.php"); // Redireciona de volta à página de gerenciamento
        exit;
    } else {
        echo "Erro ao atualizar o livro: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Livro</title>
   <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

      h2{
         text-align: center;
            color: #333;
            margin-bottom: 20px;
    }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input[type="text"], 
        input[type="file"], 
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }

        @media (max-width: 600px) {
            form {
                padding: 15px;
                width: 90%;
            }
        }
    </style>

</head>
<body>


<form action="editar_livro.php?id=<?php echo $livro['id']; ?>" method="POST" enctype="multipart/form-data">
    <h2>Editar livro</h2>
    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" value="<?php echo $livro['titulo']; ?>" required>

    <label for="autor">Autor:</label>
    <input type="text" id="autor" name="autor" value="<?php echo $livro['autor']; ?>" required>

    <label for="ano_publicacao">Ano de Publicação:</label>
    <input type="text" id="ano_publicacao" name="ano_publicacao" value="<?php echo $livro['ano_publicacao']; ?>" required>

    <label for="categoria">Categoria:</label>
    <select id="categoria" name="categoria" required>
        <option value="comercial" <?php if ($livro['categoria'] == "comercial") echo "selected"; ?>>Comercial</option>
        <option value="industrial" <?php if ($livro['categoria'] == "industrial") echo "selected"; ?>>Industrial</option>
        <option value="saude" <?php if ($livro['categoria'] == "saude") echo "selected"; ?>>Saúde</option>
        <option value="social" <?php if ($livro['categoria'] == "social") echo "selected"; ?>>Social</option>
    </select>

    <label for="pdf">Substituir PDF (opcional):</label>
    <input type="file" id="pdf" name="pdf" accept="application/pdf">

    <button type="submit">Atualizar Livro</button>
</form>

</body>
</html>
