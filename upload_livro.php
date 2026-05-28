<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
  font-family: Arial, sans-serif;
  background-color: #f5f5f5;
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: center;


  background: url('f11.jpg') no-repeat center center fixed; /* Define a imagem como fundo */
  background-size: cover; /* Ajusta o tamanho da imagem para cobrir toda a tela */

}

.login-container {
  width: 100%;
  max-width: 400px;
  padding: 20px;
  box-sizing: border-box;

  position: relative;
  z-index: 1; /* Garante que o formulário fique acima do fundo */
}

body::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.2); /* Adiciona uma camada transparente sobre o fundo */
  backdrop-filter: blur(0px); /* Torna o desfoque mais visível */
  z-index: 0;
}

        .upload{
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 30px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
          
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"],
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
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

        


    </style>
</head>

<body>
    <div class="upload">

    
    

<?php
// Conectar ao banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $ano_publicacao = $_POST['ano_publicacao'];
    $categoria = $_POST['categoria'];

    // Verifica se o arquivo PDF foi enviado
    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['pdf']['tmp_name'];
        $fileName = $_FILES['pdf']['name'];
        $fileSize = $_FILES['pdf']['size'];
        $fileType = $_FILES['pdf']['type'];

        // Verifica se o arquivo é um PDF
        if ($fileType == "application/pdf") {
            $pdfData = file_get_contents($fileTmpPath);

            // Inserir livro no banco de dados
            $stmt = $conn->prepare("INSERT INTO livros (titulo, autor, ano_publicacao, categoria, pdf) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $titulo, $autor, $ano_publicacao, $categoria, $pdfData);

            if ($stmt->execute()) {
                echo "Livro enviado com sucesso!";
            } else {
                echo "Erro ao enviar o livro: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "O arquivo enviado não é um PDF.";
        }
    } else {
        echo "Erro ao enviar o arquivo.";
    }
}

$conn->close();
?>

<form action="upload_livro.php" method="POST" enctype="multipart/form-data">
    <div class="login-container">
<h1>Enviar Livro</h1>
    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" required>

    <label for="autor">Autor:</label>
    <input type="text" id="autor" name="autor" required>

    <label for="ano_publicacao">Ano de Publicação:</label>
    <input type="text" id="ano_publicacao" name="ano_publicacao" required>

    <label for="categoria">Categoria:</label>
    <select id="categoria" name="categoria" required>
        <option value="comercial">Comercial</option>
        <option value="industrial">Industrial</option>
        <option value="saude">Saúde</option>
        <option value="social">Social</option>
    </select>

    <label for="pdf">Selecione o PDF:</label>
    <input type="file" id="pdf" name="pdf" accept="application/pdf" required>

    <button type="submit">Enviar Livro</button>
</form>
</div>
</div>
</body>
</html>