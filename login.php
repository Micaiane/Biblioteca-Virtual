<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
      
</head>
<body>

<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

// Criando a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificando a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Capturar os dados do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];

    // Verifica se o usuário está cadastrado
    $sql = "SELECT * FROM usuarios WHERE nome = '$nome'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Verificar a senha
        $row = $result->fetch_assoc();
        if (password_verify($senha, $row['senha'])) {
            // Login bem-sucedido
            session_start();
            $_SESSION['nome'] = $nome; // Salva o nome do usuário na sessão
            $_SESSION['tipo_usuario'] = $row['tipo_usuario']; // Armazena o tipo de usuário na sessão
            // Redirecionar para a página principal
            header("Location: livros.php");
            exit(); // Para garantir que o script pare de executar após o redirecionamento
        } else {
            echo "Senha incorreta!";
        }
    } else {
        echo "Usuário não encontrado!";
    }
}

$conn->close();
?>




<style>

          .error {
            color: red;
            margin-bottom: 10px;
        }
        #nome{
            border: none;
        }
        select {
    width: 100%;
    padding: 10px;
    font-size: 13px;
    border: 1px solid #ccc;
    border-radius: 5px;
}


* {
    padding: 0;
    margin: 0;
   
    box-sizing: border-box;
    font-family: sans-serif;
    
}

.contas{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    background: rgb(215, 231, 231);
}


.login{
    position: relative;
    width: 500px;
    height: 500px;
    background: #fff;
    border-radius: 20px;
    padding: 20px;
}

.login01{
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100%;
}

h2{
    font-size: 30px;
    color: #000;
    text-align: center;
}



.input{
    position: relative;
    margin: 10px 0;
    border-bottom: 2px solid #000;
}

.input label{
    position: absolute;
    top: 50%;
    left: 5px;
    transform: translateY(-50%);
    font-size: 16px;
    color: #000;
    pointer-events: none;
    transition: .5s;
}

.input input{
    width: 320px;
    height: 40px;
    font-size: 16px;
    color: #000;
    padding: 0 2px;
    background: transparent;
    border: none;
    outline: none;
}

.input input:focus~label,
.input input:valid~label {
    top: -5px;
}

.lembre{
    margin: -5px 0 15px 5px;
}

.lembre label{
    color:#000;
    font-size: 14px;
}

.lembre label input{
    accent-color: #0ef;
}



#button{
    text-decoration: none;
    text-align: center;
    color: #000;
    padding: 10px;
    width: 100%;
    background-color: #0ef;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.link{
    font-size: 14px;
    text-align: center;
    margin: 15px 0;
}

.link p{
    color: #000;
}


.cabecalho {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: rgb(21,113,136);

    color: white;
    
}

.logo img {
    position: relative;
    height: 20px;
    width: 20px;
    margin-right: 20px;
    border-radius: 50%;
    left: 50px;
}

.logo h1 {
    
    font-size: 30px;
    margin: auto;
    text-align: center;
  top: 400px;
  margin-right: 500px;
}




nav p a {
    color: #2c6db2;
    text-decoration: none;
    font-weight: bold;
   padding: 10px;
 
    font-size: 11px;
    font-family: sans-serif;
   
}
.pagina{
    background-color: #d7e0eb;
    padding: 20px; 
    margin: 10px;
}

.livros{
    background-color: #d7e0eb;
    padding: 20px;
    margin: 10px;
}

.sobre{
    background-color: #d7e0eb;
    padding: 20px;
    margin: 10px;
}

.contacto{
    background-color: #d7e0eb;
    padding: 20px;
    margin: 10px;
   
}



.menu{
    background-color: rgb(175, 203, 214);
    width: 240px;
    padding: 20px;
    height: 60vh;
}

nav p a:hover {
    text-decoration: underline;
}






main {
    margin-left: 250px;
    margin-top: -515px;
    
}



.tudo{
   
    width: auto;
  margin-left: 100px;
    
}

#showcase {
    min-height: 400px;
    text-align: center;
    color: rgb(21,113,136);
    margin-right: 200px;
}
#showcase h1 {
    margin-top: 100px;
    padding: 50px;
    font-size: 55px;
    margin-bottom: 10px;
}
#showcase p {
    font-size: 20px;
}
#search-box {
    margin: 20px 0;

}
#search-box input[type="text"] {
    width: 80%;
    padding: 10px;
    border: none;
    border-radius: 5px;
    margin-right: 10px;
    background:  rgb(175, 203, 214);
 
}
#search-box input[type="submit"] {
    padding: 10px 20px;
    background: #0779e4;
    border: none;
    color: #fff;
    border-radius: 5px;
    cursor: pointer;
}



@media (max-width: 768px) {
    header ul li {
        display: block;
        text-align: center;
        padding: 10px 0;
    }
    #showcase {
        min-height: 300px;
    }
    #showcase h1 {
        font-size: 40px;
    }
    #showcase p {
        font-size: 16px;
    }
}



body {
  font-family: Arial, sans-serif;
  background-color: #f5f5f5;
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;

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
  backdrop-filter: blur(1px); /* Torna o desfoque mais visível */
  z-index: 0;
}

.login-card {
  background-color: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  padding: 30px;
}

.login-title {
  font-size: 24px;
  margin-bottom: 20px;
  text-align: center;
  color: #333;
}


.form-group {
  margin-bottom: 20px;
}


.form-input {
  width: 100%;
  padding: 10px;
  font-size: 16px;
  border: 1px solid #ddd;
  border-radius: 5px;
  box-sizing: border-box;
}

.form-input:focus {
  outline: none;
  border-color: #007BFF;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}


.form-label {
  display: block;
  margin-top: 5px;
  font-size: 14px;
  color: #555;
}

.form-group-checkbox {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}

.checkbox-label {
  font-size: 14px;
  color: #555;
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

.form-link {
  color: #007BFF;
  text-decoration: none;
}

.form-link:hover {
  text-decoration: underline;
}


</style>


<div class="login-container">
  <div class="login-card">
    <form action="login.php" autocomplete="on" method="post" class="login-form">
      <h2 class="login-title">Login</h2>
      <div class="form-group">
      <label for="nome" class="form-label">Nome do Usuário</label>
      <br>
        <input type="text" id="nome" name="nome" class="form-input" required>
       
      
      <div class="form-group">
      <label for="senha" class="form-label">Senha</label>
      <br>
        <input type="password" id="senha" name="senha" class="form-input" required>
        
      </div>
      <div class="form-group-checkbox">
        <label for="lembre" class="checkbox-label">
          <input type="checkbox" id="lembre" class="form-checkbox"> Lembre de mim
        </label>
      </div>
      <div class="form-group">
        <button type="submit" id="button" class="form-button">Login</button>
      </div>
      <div class="form-footer">
        <p>Não tem conta? <a href="criar_conta.php" class="form-link">Criar conta</a></p>
      </div>
    </form>
  </div>
</div>



   

</body>
</html>