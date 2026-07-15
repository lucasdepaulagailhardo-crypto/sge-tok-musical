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
    <title>Lista de alunos</title>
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
                <h1>Lista de alunos (Adm)</h1>

    <div class="container-students">
        

        <div class="list">

            <h2>  Alunos <i class='bx bx-group'></i></h2>

            <table class="table-students">
                <tbody>
                    <tr><td>Victor Hugo</td></tr>
                    <tr><td>Ana Oliveira</td></tr>
                    <tr><td>Lucas Paula</td></tr>
                    <tr><td>Beatriz Costa</td></tr>
                </tbody>
            </table>

        </div>

        <div class="info">

            <h2>Informações do aluno <i class='bx bx-id-card'></i></h2>

            <div class="data">
                <p><strong>Nome:</strong> Victor Hugo</p>
                <p><strong>Curso:</strong> Guitarra</p>
                <p><strong>CPF:</strong> 123.456.789-00</p>
                <p><strong>Professor:</strong> Miguel Amendola</p>
                <p><strong>Telefone:</strong> (17) 99999-9999</p>
                <p><strong>E-mail:</strong> joao@email.com</p>
                <p><strong>Mensalidade:</strong> R$ 200,00</p>
                <p><strong>Status:</strong> Pago</p>
                <p><strong>Matrícula:</strong> 22/01/2026</p>
                <p><strong>Idade:</strong> 20 anos</p>
                <p><strong>Nascimento:</strong> 21/01/2026</p>
                <p><strong>Endereço:</strong> Rua Exemplo, 123</p>
            </div>

        </div>

    </div>
    <div class= "btn">
        <a href="Cadastro_aluno.php" class="add">Adicionar aluno</a>
        <a href="Editar_aluno.php" class="edit">Editar aluno</a>
        <a href="Cadastro_aluno.html" class="delete">Excluir aluno</a>
        </div>
</main>
    

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>

</body>
</html>