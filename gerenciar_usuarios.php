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

// Recuperar todos os usuários (incluindo a senha)
$sql_usuarios = "SELECT id, nome, email, tipo_usuario, senha FROM usuarios"; 
$result_usuarios = $conn->query($sql_usuarios);

// Contar o número de usuários
$total_usuarios = $result_usuarios->num_rows;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Livros e Usuários</title>
    <link rel="stylesheet" href="styles.css"> 
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(175, 203, 214);
            margin: 0;
            padding: 20px;

            
        }




        h1 {
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        table th {
            background-color: rgb(21, 113, 136);
            
        }
        .btn-delete {
            background-color: #ff4d4d;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-delete:hover {
            background-color: #ff1a1a;
        }
        .toggle-btn {
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .toggle-btn:hover {
            background-color: #45a049;
        }
        .contador {
            font-weight: bold;
        }
        p {
            text-align: center;
            font-size: 1.2em;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h1>Gerenciar Usuários</h1>

<!-- Exibir o número total de usuários -->
<p><strong>Total de usuários cadastrados:</strong> <?php echo $total_usuarios; ?></p>

<!-- Tabela para gerenciar usuários -->
<table border="1" id="usuarios-table">
    <tr>
        <th>Nº</th> <!-- Nova coluna para o contador -->
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Tipo de Usuário</th>
        <th>Senha</th> <!-- Nova coluna para a senha -->
        <th>Ações</th>
    </tr>
    <?php $counter = 1; while ($row_usuario = $result_usuarios->fetch_assoc()): ?>
        <tr id="usuario-<?php echo $row_usuario['id']; ?>">
            <td class="contador"><?php echo $counter++; ?></td> <!-- Exibindo o contador -->
            <td><?php echo $row_usuario['id']; ?></td>
            <td><?php echo $row_usuario['nome']; ?></td>
            <td><?php echo $row_usuario['email']; ?></td>
            <td>
                <?php 
                // Exibir o tipo de usuário corretamente
                echo $row_usuario['tipo_usuario'] === 'administrador' ? 'Administrador' : 'Comum'; 
                ?>
            </td>
            <td>
                <input type="text" value="<?php echo $row_usuario['senha']; ?>" readonly id="senha-<?php echo $row_usuario['id']; ?>" style="width: 100px;">
                <button onclick="togglePassword(<?php echo $row_usuario['id']; ?>)">Mostrar/Ocultar</button>
            </td>
            <td>
                <button class="btn-delete" onclick="excluirUsuario(<?php echo $row_usuario['id']; ?>)">Excluir</button>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<script>
// Função para excluir um usuário
function excluirUsuario(id) {
    if (confirm('Tem certeza que deseja excluir este usuário?')) {
        $.ajax({
            url: 'excluir_usuario.php',
            type: 'POST',
            data: { id: id },
            success: function(response) {
                // Remove a linha da tabela
                $('#usuario-' + id).remove();
                alert('Usuário excluído com sucesso!');
                // Reordenar o contador após exclusão
                reordenarContador();
            },
            error: function() {
                alert('Erro ao excluir o usuário.');
            }
        });
    }
}

// Função para reordenar o contador
function reordenarContador() {
    $('#usuarios-table .contador').each(function(index) {
        $(this).text(index + 1); // Atualiza o número de acordo com a nova ordem
    });
}

// Função para mostrar/ocultar a senha
function togglePassword(id) {
    var passwordField = document.getElementById('senha-' + id);
    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
</script>

</body>
</html>

<?php
$conn->close();
?>
