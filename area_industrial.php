<?php

// Iniciar a sessão
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['nome'])) {
    // Se o usuário não estiver logado, redirecionar para a página de login
    header("Location: principal.php");
    exit();
}

echo "Bem-vindo, " . $_SESSION['nome'] . "!";


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "instituto_IMPEN";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$sql = "SELECT id, titulo, autor, ano_publicacao FROM livros WHERE categoria = 'industrial'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros da Área Industrial</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<style>

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    margin: 0;
    padding: 0;
}
ul {
    list-style-type: none;
    padding: 0;
    margin: 20px;
}

li {
    background: #e7f3ff; 
    border: 1px solid #b3d7ff;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 10px;
    transition: background 0.3s;
}

li:hover {
    background: #cce5ff; 
}

a {
    text-decoration: none;
    color: #003366; 
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}



.logout p a{
    text-decoration: none;
    background-color: red;
    color: #000;
    padding: 10px;
    border-radius: 5px;
 

}
.logout p a:hover{
 background-color:crimson;
}
.logout{
 margin-top: -200px;
}
.virtual{
    color: #f4f4f4;
}

ul {
    list-style-type: none;
    padding: 0;
    margin: 20px;
}

li {
    background:rgb(175, 203, 214);
    border: 1px solid #b3d7ff;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 10px;
    transition: background 0.3s;
}

li:hover {
    background: #cce5ff; 
}

a {
    text-decoration: none;
    color: #003366; 
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}


table {
            width: 100%;
            border-collapse: collapse;
         
            width:150vh;
            margin-left: 10px;
        }
        h2{
            width:150vh;
        }

        table, th, td {
            border: 1px solid #b3d7ff;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: rgb(21,113,136);
            color: white;
        }

        tr:nth-child(even) {
            background-color: rgb(175, 203, 214);
        }

         /* Estilos para o campo de pesquisa */
         .search-container {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            width: 150vh;
            margin-left: 10px;
            margin-bottom: 20px;
            font-size: 16px;
            border: 1px solid #b3d7ff;
            border-radius: 5px;
        }

        .logout p a{
    text-decoration: none;
    background-color: red;
    color: #000;
    padding: 10px;
    border-radius: 5px;
 

}
.logout p a:hover{
 background-color:crimson;
}
.logout{
 margin-top: -200px;
}

.logo img {
   height: 200px;
   width: 200px;
    margin: 20px auto;
}

.virtual{
    color: #f4f4f4;
}


.menu{
    background-color: rgb(175, 203, 214);
    width: 240px;
    padding: 20px;
    height: 92vh;
}


main {
    margin-left: 250px;
    margin-top: -300px;
    
}
       
</style>
<body>
<header class="cabecalho">
    

    <div class="logo">
        <img src="IMPEn.png" alt="Biblioteca Virtual">
    </div>
    

    <div class="logo">
        <h2 class="virtual">Biblioteca Virtual</h2>
    </div>

    <div class="logout">
            <p><a href="login.php">Logout</a></p>
        </div>
</header>


<nav class="menu" id="menu">
        <div class="pagina"> 
            <p><a href="livros.php">  <i class="fas fa-home"></i> Página Principal </a></p>
        </div>
        <br>  
        <div class="sobre">       
        <p> <a href="sobre.html"> <i class="fas fa-info-circle"></i> Sobre </a></p>
    </div> 
 <br>   
    <div class="contacto">      
       <p> <a href="contacto.html"> <i class="fas fa-phone"> </i>  Contacto </i></a></p>
    </div>  
<br>
     <main>
    
    <div class="area"> 
        <br>
    <h2>Livros da Área Industrial</h2>
    <br>
     <!-- Campo de pesquisa -->
     <div class="search-container">
                <input type="text" id="searchInput" onkeyup="searchBooks()" placeholder="Pesquise por título, autor ou ano de publicação...">
            </div>

            <!-- Tabela de livros -->
            <table id="bookTable">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Ano de Publicação</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( $result->num_rows > 0 ): ?>
                        <?php while ( $row = $result->fetch_assoc() ): ?>
                            <tr>
                                <td><?php echo $row['titulo']; ?></td>
                                <td><?php echo $row['autor']; ?></td>
                                <td><?php echo $row['ano_publicacao']; ?></td>
                                <td><a href="ver_pdf.php?id=<?php echo $row['id']; ?>">ler livro</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum livro disponível nesta área.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php $conn->close(); ?>
        </div>
    </main>
</div>
                    </main>
<br>
<br>
<footer class="Ricardina-footer">
    <p><strong>&copy; IMPEN 2024 - Todos os direitos reservados.</strong></p>
</footer>

<script>
    function searchBooks() {
        // Declarações
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("bookTable");
        tr = table.getElementsByTagName("tr");

        // Percorrer todas as linhas da tabela e esconder as que não correspondem à pesquisa
        for (i = 1; i < tr.length; i++) {
            tr[i].style.display = "none"; // Esconde a linha inicialmente

            // Procurar nos campos Título, Autor e Ano de Publicação
            td = tr[i].getElementsByTagName("td");
            for (var j = 0; j < td.length; j++) {
                if (td[j]) {
                    txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = ""; // Mostra a linha se houver correspondência
                        break;
                    }
                }
            }
        }
    }
</script>
</body>
</html>
