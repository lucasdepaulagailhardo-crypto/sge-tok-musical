<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Professor</title><link
href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
rel='stylesheet'> 
 <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
<link rel="stylesheet" href="../../styles/professor.css">
<link rel="stylesheet" href="../../styles/Tok.css">



</head>
<body>
    
    
       <nav>
        <a class="logo" href="Dashboard_adm.php">T<span class="orange">o</span>k Musical</a>
        <div class="mobile-menu">
            <div class="line1"></div>
            <div class="line2"></div>
            <div class="line3"></div>
            <div class="line4"></div>
        </div>

       <ul class="nav-list">
            <li><a href="Dashboard_adm.php">Início</a></li>
            <li><a href="Cadastro_aluno.php">Cadastrar Aluno</a></li>
            <li><a href="Cadastro_professor.php">Cadastrar Professor</a></li>
            <li><a href="Cadastro_curso.php">Cadastrar Curso</a></li>
            <li><a href="Relatorio.php">Relatórios</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-Miguel Amendola</a></li>
        </ul>
    </nav>
   
   
    
     
   
  
    <main class="container">
     <i class='bx bx-briefcase wrapper'></i>
        <form>
            <h1>Cadastro de Professor</h1>
            <h5>Preencha os dados do professor</h5>
            
            
           
            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do professor </b></label>
                <input placeholder="Digite o nome completo do professor" type="text" id="nome" required>
                <i class='bx bx-edit-alt'></i>
            </div>
                 <div class="input-box">
                    <label class="labels" for="tel"><b>Telefone</b></label>
                <input placeholder="(11) 99999-9999" type="tel" id="tel" required>
                    <i class='bx bx-phone'></i>
                 </div>
                  <div class="input-box">
                <label class="labels" for="email"><b>Email </b></label>
                <input placeholder="Digite seu email" type="email" id="email">
                <i class="bx bx-envelope"></i>
            </div>
            <div class="input-box">
                    <label class="labels" for="senha"><b>Senha</b></label>
                <input placeholder="Digite sua senha" type="password" id="senha">
                    <i class="bx bx-lock-alt"></i>
            </div>

            <div class="checkbox">
                <label class="labels"><b>Habilitar como administrador</b></label> 
                <input type="checkbox" id="adm">
            </div>
           
        
          
            <button type="submit" class="register wrapper">Registrar 
                <i class='bx bx-save'></i>
            </button>
             <a href="Lista_professores.php" class="back">Lista de Professores
                <i class='bx bx-list-ul'></i>
            </a>
         
        </form>
    </main>
    
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>
 
</html>