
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
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros Disponíveis</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<style>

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
    min-height: 100vh;
    background: rgb(215, 231, 231);
}


.login{
    position: relative;
    width: 400px;
    height: 500px;
    background: #fff;
    border-radius: 20px;
    padding: 40px;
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
    margin: 30px 0;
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
    padding: 0 5px;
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
    background-color:  rgb(132, 184, 204);

    color: rgb(241, 244, 245);
    
}

.menu{
    background-color:  rgb(175, 203, 214);
    width: 240px;
    padding: 20px;
    height: 60vh;
}

.Ricardina-footer {
    position: fixed;
    left: 0;
    bottom: 0;
    width: 100%;
    background-color: rgb(175, 203, 214);
    color: #333;
    text-align: center;
    padding: 10px 0;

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
    
    font-size: 70px;
    margin: auto;
    text-align: center;
  top: 400px;
  margin-right: 100px;
  font-family: enddeclare;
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



nav p a:hover {
    text-decoration: underline;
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



.Ricardina-footer p{
    margin-left: 100px;
}

.termos a{
    margin-left: 100px;
}


.cabe{
    background-color: rgb(21,113,136);
    padding: 30px; 
}

.cabe p a{
    color: #fff;
    cursor: pointer;
    text-decoration: none;
}


.cabe p a:hover {
    text-decoration: underline;
}

.logotipo img{
    width: 100px;
    height: 100px;
    padding: 10px;

}

.pmenu{
   margin-left: 600px;
   display: inline-block;
}

.pmenu a{
    color: #fff;
    cursor: pointer;
    text-decoration: none;
    padding-left: 100px;
}

.pmenu a:hover{
    text-decoration: underline;
}


.hero {
    position: relative;
    background: url('f2.jpg') no-repeat center center/cover;
    height: 90vh;
    display: flex;
    justify-content: center;
    align-items: center;
}


.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
}

.icone{
 font-size: 100px;
}

.formato{
    width: 90%;
    background-color: rgb(206, 214, 214);
    margin: auto;
    text-align: center;
   padding: 200px;
}

.Nossos{
    padding: 10px;
}


.texto{
    text-align: justify;
    padding: 10px;
}

.tema{
    color: rgb(0, 0, 82);
}

.sub{
    color: rgb(21,113,136);
    font-size: 24px;
}

.nos{
    font-family: Arial, sans-serif;
    background-color: #003366;
    color: #fff;

}


.container {
    width: 100%;
    padding: 20px;
}

.logo img {
   height: 200px;
   width: 200px;
    margin: 20px auto;
}



.social-icons a {
    margin: 0 10px;
    color: #fff;
    font-size: 30px;
    text-decoration: none;
    margin-left: 50px;
  
}

.social-icons a:hover {
    color: #00cc66;
}


.section {
    margin: 20px 0;
    margin-left: 50px;
}

.section h1 {
    font-size: 1.5em;
    margin-bottom: 10px;
    color: #000;
}

.section ul {
    list-style-type: none;
    padding: 0;
}

.section ul li {
    margin: 10px 0;
    font-size: 1.2em;
}

.section ul li a {
    color: #fff;
    text-decoration: none;
}

.section ul li a:hover {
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

.dashboard{
    margin: 20px;
    background: #fafafa;
    display: flex;
    justify-content: space-between;
    cursor: pointer;
}

.dashboard_1{
    background-color: #fafafa;
    box-shadow: 2px 2px 2px 2px #333;
    width: 300px;
    height: 200px;
    border-radius: 5px;
    padding: 20px;
    font-weight: bold;
    margin: 10px;

}

.dashboard_1:hover{
    background-color: rgb(175, 203, 214);
    transition: 1s;
}
.dashboard_2{
    background-color: #fafafa;
    box-shadow: 2px 2px 2px 2px #333;
    width: 300px;
    height: 200px;
    border-radius: 5px;
    padding: 20px;
    font-weight: bold;
    margin: 10px;
  
}
.dashboard_2:hover{
    background-color: rgb(175, 203, 214);
    transition: 1s;
}
.dashboard_3{
    background-color: #fafafa;
    box-shadow: 2px 2px 2px 2px #333;
    width: 300px;
    height: 200px;
    border-radius: 5px;
    padding: 20px;
    font-weight: bold;
    margin: 10px;

}
.dashboard_3:hover{
    background-color: rgb(175, 203, 214);
    transition: 1s;
}

.dashboard_4{
    background-color: #fafafa;
    box-shadow: 2px 2px 2px 2px #333;
    width: 300px;
    height: 200px;
    border-radius: 5px;
    padding: 20px;
    font-weight: bold;
    margin: 10px;


}
.dashboard_4:hover{
    background-color: rgb(175, 203, 214);
    transition: 1s;
}

.todos{
 margin-top: 200px;
}
.dashboard i{
    font-size: 60px;
}

section div a{
    text-decoration: none;
    color:#000;
    margin-left: 50px;
    cursor: pointer;

}
section div a:hover{
    text-decoration: underline;

}





main {
    margin-left: 250px;
    margin-top: -500px;
    
}

</style>


<body>
    <header class="cabecalho">
        <div class="logo">
            <img src="IMPEn.png" alt="Biblioteca Virtual">
        </div>

        <div class="logo">
            <h1>Biblioteca Virtual</h1>
        </div>
        <div class="logout">
            <p><a href="login.php">Logout</a></p>
        </div>
    </header>

    <nav class="menu" id="menu">
        <div class="pagina"> 
            <p><a href="principal.php">  <i class="fas fa-home"></i> Página Inicial  </a></p>
        </div>


        <br>  
        
       

        <!-- Exibir o campo "Adicionar Livros" apenas se o usuário for administrador -->
        <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador'): ?>
        <div class="contacto">      
            <p><a href="upload_livro.php"> <i class="fas fa-book-open"></i> Adicionar livros</a></p>
        </div>
        <?php endif; ?>

    <br>
 <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador'): ?>
    <div class="contacto">      
        <p><a href="gerenciar_livros.php"> <i class="fas fa-cogs"></i> Gerenciar livros</a></p>
    </div>
<?php endif; ?>


<br>
 <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador'): ?>
    <div class="contacto">      
        <p><a href="gerenciar_usuarios.php"> <i class="fas fa-user-plus"></i> Gerenciar usuários</a></p>
    </div>
<?php endif; ?>

</nav>
    <div class="todos">
        <main>
        
            <!-- Seção de Dashboard -->
            <section class="dashboard">
                <div class="dashboard_1">
                    <i class="fas fa-money-bill-wave"></i> <br><br>
                    <a href="area_comercial.php">ÁREA COMERCIAL</a>
                </div>

                <div class="dashboard_2">  
                    <i class="fas fa-tools"></i> <br><br>
                    <a href="area_industrial.php">ÁREA INDUSTRIAL</a>
                </div>

                <div class="dashboard_3">
                    <i class="fas fa-heart"></i> <br><br>
                    <a href="area_saude.php">ÁREA DE SAÚDE</a>
                </div>

                <div class="dashboard_4">
                    <i class="fas fa-users"></i> <br><br>
                    <a href="area_social.php">ÁREA SOCIAL</a>
                </div>
            </section>

        </main>
    </div>


 
    <footer class="Ricardina-footer">
        <p><strong>&copy; IMPEN 2024 - Todos os direitos reservados.</strong></p>
    </footer>
</body>
</html>



