<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
           * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            font-family: Arial, sans-serif;
            background: url('f11.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            z-index: 0;
        }

        .create-account-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 350px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
        }

        .create-account-title {
            font-size: 24px;
            margin-bottom: 15px;
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #555;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #007BFF;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .form-button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .form-button:hover {
            background-color: #0056b3;
        }

        .form-footer {
            text-align: center;
            margin-top: 10px;
        }

        .form-likk {
            color: #007BFF;
            text-decoration: none;
        }

        .form-likk:hover {
            text-decoration: underline;
        }


    </style>
</head>
<body>
<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $codigo_estudante = trim($_POST['codigo_estudante']);
    $tipo_usuario = trim($_POST['tipo_usuario']);

    // Validação básica
    if (strlen($senha) < 8) {
        $error_message = "A senha deve ter no mínimo 8 caracteres!";
    }

    $senhas_simples = ['123456', 'senha', 'password', 'admin', 'qwerty'];
    if (in_array($senha, $senhas_simples)) {
        $error_message = "Por favor, escolha uma senha mais segura!";
    }

    if (empty($error_message)) {
        $senha_criptografada = password_hash($senha, PASSWORD_BCRYPT);

        // Verificar e-mail e código do estudante usando prepared statements
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ? OR codigo_estudante = ?");
        $stmt->bind_param("ss", $email, $codigo_estudante);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error_message = "O e-mail ou o código de estudante já estão cadastrados!";
        } else {
            // Inserir usuário
            $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, codigo_estudante, tipo_usuario) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $email, $senha_criptografada, $codigo_estudante, $tipo_usuario);

            if ($stmt->execute()) {
                $success_message = "Conta criada com sucesso!";
                header("Location: login.php");
                exit();
            } else {
                $error_message = "Erro ao criar a conta. Por favor, tente novamente.";
            }
        }
        $stmt->close();
    }
}

$conn->close();
?>

<div class="create-account-container">
    <form action="criar_conta.php" autocomplete="on" method="post" class="create-account-form">
        <h2 class="create-account-title">Criar Conta</h2>

        <?php if (!empty($error_message)): ?>
            <div style="color: red; text-align: center; margin-bottom: 10px;">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div style="color: green; text-align: center; margin-bottom: 10px;">
                <?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" id="nome" name="nome" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="codigo_estudante" class="form-label">Código do Estudante</label>
            <input type="text" id="codigo_estudante" name="codigo_estudante" class="form-input" required maxlength="10">
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" id="senha" name="senha" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="tipo_usuario" class="form-label">Tipo de Conta</label>
            <select id="tipo_usuario" name="tipo_usuario" class="form-select" required>
                <option value="comum">Usuário</option>
                <option value="administrador">Administrador</option>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" id="button" class="form-button">Criar Conta</button>
        </div>

        <div class="form-footer">
            <p>Já tem uma conta? <a href="login.php" class="form-likk">Login</a></p>
        </div>
    </form>
</div>

</body>
</html>

