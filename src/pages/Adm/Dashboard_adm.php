<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: Login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../../styles/Tok.css">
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

    <main class="dashboard-page">

       
        <div class="dashboard-hero">
            <h1 class="painel">Bem-vindo, Admin</h1>
            <p>Aqui está um resumo geral do Tok Musical</p>
        </div>

        
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon icon-blue">
                    <i class='bx bx-group'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number">58</span>
                    <span class="summary-label">Alunos Ativos</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-purple">
                    <i class='bx bx-chalkboard'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number">6</span>
                    <span class="summary-label">Professores</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class='bx bx-check-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number">R$ 2.000,00</span>
                    <span class="summary-label">Recebido no Mês</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-red">
                    <i class='bx bx-error-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number">7</span>
                    <span class="summary-label">Pagamentos Pendentes</span>
                </div>
            </div>
        </div>

       
        <div class="dashboard-container">

            <div class="dashboard-card">
                <div class="card-icon icon-blue">
                    <i class='bx bx-group'></i>
                </div>
                <h2>Alunos</h2>
                <p>Gerencie os alunos cadastrados</p>
                <a href="Lista_alunos.php" class="dashboard-btn">
                    Ver Alunos <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon icon-purple">
                    <i class='bx bx-chalkboard'></i>
                </div>
                <h2>Professores</h2>
                <p>Gerencie os professores cadastrados</p>
                <a href="Lista_professores.php" class="dashboard-btn">
                    Ver Professores <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon icon-green">
                    <i class='bx bx-music'></i>
                </div>
                <h2>Cursos</h2>
                <p>Gerencie os cursos disponíveis</p>
                <a href="Lista_cursos.php" class="dashboard-btn">
                    Ver Cursos <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon icon-yellow">
                    <i class='bx bx-calendar-event'></i>
                </div>
                <h2>Aulas</h2>
                <p>Gerencie as aulas cadastradas</p>
                <a href="Lista_aulas.php" class="dashboard-btn">
                    Ver Aulas <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

        </div>

        
        <div class="dashboard-bottom">

            <div class="panel">
                <h3><i class='bx bx-receipt'></i> Últimos Pagamentos</h3>
                <ul class="list">
                    <li>
                        <span class="list-name">João Pedro</span>
                        <span class="list-value">R$ 200,00</span>
                        <span class="badge badge-ok">Pago</span>
                    </li>
                    <li>
                        <span class="list-name">Maria Clara</span>
                        <span class="list-value">R$ 220,00</span>
                        <span class="badge badge-ok">Pago</span>
                    </li>
                    <li>
                        <span class="list-name">Victor Hugo</span>
                        <span class="list-value">R$ 200,00</span>
                        <span class="badge badge-pending">Pendente</span>
                    </li>
                </ul>
            </div>

            <div class="panel">
                <h3><i class='bx bx-calendar-exclamation'></i> Próximos Vencimentos</h3>
                <ul class="list">
                    <li>
                        <span class="list-name">Ana Beatriz</span>
                        <span class="list-value">15/07/2026</span>
                    </li>
                    <li>
                        <span class="list-name">Pedro Henrique</span>
                        <span class="list-value">18/07/2026</span>
                    </li>
                    <li>
                        <span class="list-name">Eduardo Felipe</span>
                        <span class="list-value">20/07/2026</span>
                    </li>
                </ul>
            </div>

            <div>
                <a href="Relatorio.php" class="payment-report" >
                    Ver Relatórios 
                </a>
            </div>

            <div>
                <a href="Pagamento.php" class="payment-report" >
                    Registrar Pagamento
                </a>

           

        </div> </div>

    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>

</html>