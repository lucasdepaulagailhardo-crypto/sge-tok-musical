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
    <title>Lista de cursos</title>
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
rel='stylesheet'> 
 <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
 <link rel="stylesheet" href="../../styles/lista_curso.css">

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
               <main>
                <h1>Lista de Cursos</h1>

    <div class="container-courses">
        

        <div class="list">


            <h2>  Cursos <i class='bx bx-library'></i></h2>

            <table class="table-courses">
                <tbody>
                    <tr><td>Violão</td></tr>
                    <tr><td>Guitarra</td></tr>
                    <tr><td>Teclado</td></tr>
                    <tr><td>Viola</td></tr>
                    <tr><td>Cavaquinho</td></tr>
                    <tr><td>Baixo</td></tr>
                    <tr><td>Bateria</td></tr>
                    <tr><td>Violino</td></tr>
                    <tr><td>Canto Popular</td></tr>
                
                </tbody>
            </table>

        </div>



    </div>
     <div class= "btn">
        <a href="Cadastro_curso.php" class="add">Adicionar curso</a>
        <a href="Editar_curso.php" class="edit">Editar curso</a>
        <a href="Cadastro_curso.php" class="delete">Excluir curso</a>
        </div>
 
</main>
    

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>

</body>
</html>