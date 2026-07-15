<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Curso</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'> 
 <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
<link rel="stylesheet" href="../../styles/curso.css">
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
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo $_SESSION['usuario']; ?></a></li>
        </ul>
    </nav>

         <main class="container">
     <i class='bx bx-music wrapper'></i>
        <form>
            <h1>Cadastro de Curso</h1>
            <h5>Informe o nome do instrumento</h5>
            
            
           
            <div class="input-box">
                <label class="labels" for="nome"><b>Nome do instrumento </b></label>
                <input placeholder="Digite o nome do instrumento musical" type="text" id="nome" required>
              <i class='bx bxs-piano'></i>
            </div>

               <button type="submit" class="register wrapper">Registrar Curso
                <i class='bx bx-save'></i>
            </button>
             <a href="Lista_cursos.php" class="back">Lista de Cursos
                <i class='bx bx-list-ul'></i>
             
            </a>
   </form>
         </main>
         
    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>

</html>