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
    <title>Relatório de Pagamentos</title>
    <link rel="stylesheet" href="../../styles/Tok.css">
    <link rel="stylesheet" href="../../styles/relatorio.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'> 
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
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
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo $_SESSION['usuario']; ?></a></li>
        </ul>
    </nav>

    <main class="report-page">

        <div class="report-header">
          <i class='bx bx-bar-chart-alt-2'></i>
            <h1>Relatório de Pagamentos (Adm)</h1>
            <p>Relatório completo dos pagamentos realizados do mês</p>
        </div>

        <div class="report">
       

            <div class="report-left">
                <h3><i class='bx bxs-music'></i>Resumo por curso:</h3>
                <div class="input-box">
                    <select name="curso" id="curso" required>
                        <option value="">Selecione o curso</option>
                        <option value="curso1">Violão</option>
                        <option value="curso2">Teclado</option>
                        <option value="curso3">Guitarra</option>
                        <option value="curso4">Baixo</option>
                        <option value="curso5">Canto</option>
                    </select>
                    <i class='bx bx-chevron-down'></i>
                </div>
            </div>
            <div class="report-side">

            <div class="report-right">
                <h3><i class='bx bx-dollar'></i></i> Faturamento geral do mês:</h3>
               </div>

                <div class="report-right">
                <h3><i class='bx bx-dollar'></i></i> Seu faturamento do mês:</h3>
                </div> </div>

               </div>
            

           
               
        

       

       

    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>
</html>