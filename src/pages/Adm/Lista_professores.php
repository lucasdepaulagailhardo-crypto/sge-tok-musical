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
    <title>Lista de professores</title>
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
rel='stylesheet'> 
 <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
 <link rel="stylesheet" href="../../styles/lista_aluno_professores.css">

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
                <h1>Lista de professores </h1>

    <div class="container-students">
        

        <div class="list">

            <h2>  Professores <i class='bx bx-group'></i></h2>

            <table class="table-students">
                <tbody>
                    <tr><td>Gustavo Amendola</td></tr>
                    <tr><td>Miguel Amendola</td></tr>
                    <tr><td>Gabriely Amendola</td></tr>
                    <tr><td>João Carlos</td></tr>
                </tbody>
            </table>

        </div>

        <div class="info">

            <h2>Informações do professor <i class='bx bx-id-card'></i></h2>

            <div class="data">
                <p><strong>Nome:</strong> Gustavo Amendola</p>
                <p><strong>Curso:</strong> Teclado, Guitarra</p>
               
                
                <p><strong>Telefone:</strong> (17) 99998-9999</p>
                <p><strong>E-mail:</strong> gustavo@email.com</p>
                <p><strong>Senha:</strong> 122314</p>               
                <p><strong>Status:</strong> Ativo</p>
               
               
                
            </div>

        </div>

    </div>
    <div class= "btn">
        <a href="Cadastro_professor.php" class="add">Adicionar professor</a>
        <a href="Editar_professor.php" class="edit">Editar professor</a>
        <a href="Cadastro_professor.php" class="delete">Excluir professor</a>
        </div>
</main>
    

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>

</body>
</html>