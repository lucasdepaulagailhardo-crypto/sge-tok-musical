<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: Login.php");
    exit();
}
include('../../php/conexao.php');



$sql = "SELECT COUNT(*) AS total
        FROM Aluno
        WHERE Status_aluno = 'ATIVO'";

$resultado = $conexao->query($sql);
$alunos = $resultado->fetch_assoc()['total'];


$sql = "SELECT COUNT(*) AS total
        FROM Professor
        WHERE Status_professor = 'ATIVO'";

$resultado = $conexao->query($sql);
$professores = $resultado->fetch_assoc()['total'];



$idProfessor = $_SESSION['id_professor'];

$sql = "SELECT SUM(p.Valor) AS total
        FROM Pagamento p
        INNER JOIN Aula a ON p.COD_aula = a.ID_aula
        WHERE a.COD_professor = ?
        AND p.Status_pagamento = 'PAGO'
        AND MONTH(p.Data_pagamento) = MONTH(CURDATE())
        AND YEAR(p.Data_pagamento) = YEAR(CURDATE())";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idProfessor);
$stmt->execute();

$resultado = $stmt->get_result();
$dados = $resultado->fetch_assoc();

$recebidoMes = $dados['total'] ?? 0;




$idProfessor = $_SESSION['id_professor'];

$referencia = date("Y-m-01");

$sql = "
SELECT 
    a.ID_aula,
    al.Data_matricula,
    p.ID_pagamento

FROM Aula a

INNER JOIN Aluno al
ON a.COD_aluno = al.ID_aluno

LEFT JOIN Pagamento p
ON p.COD_aula = a.ID_aula
AND p.Mes_referencia = ?

WHERE a.COD_professor = ?
AND al.Status_aluno = 'ATIVO'
AND a.Status_aula = 'ATIVO'
";


$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "si",
    $referencia,
    $idProfessor
);

$stmt->execute();

$resultado = $stmt->get_result();


$atrasados = 0;


while ($aula = $resultado->fetch_assoc()) {

    $dia = date("d", strtotime($aula['Data_matricula']));

    $anoMes = date("Y-m", strtotime($referencia));

    $ultimoDia = date("t", strtotime($referencia));


    if ($dia > $ultimoDia) {
        $dia = $ultimoDia;
    }


    $vencimento = $anoMes . "-" . str_pad($dia, 2, "0", STR_PAD_LEFT);


    if (!$aula['ID_pagamento'] && date("Y-m-d") > $vencimento) {

        $atrasados++;
    }
}

$idProfessor = $_SESSION['id_professor'];

$sql = "
SELECT 
    al.Nome_aluno,
    c.Nome_curso,
    p.Valor,
    p.Data_pagamento

FROM Pagamento p

INNER JOIN Aula a
ON p.COD_aula = a.ID_aula

INNER JOIN Aluno al
ON a.COD_aluno = al.ID_aluno

INNER JOIN Curso c
ON a.COD_curso = c.ID_curso

WHERE a.COD_professor = ?
AND al.Status_aluno = 'ATIVO'
AND a.Status_aula = 'ATIVO'

ORDER BY p.Data_pagamento DESC

LIMIT 3
";


$stmt = $conexao->prepare($sql);

$stmt->bind_param("i", $idProfessor);

$stmt->execute();

$ultimosPagamentos = $stmt->get_result();


$idProfessor = $_SESSION['id_professor'];

$referencia = date("Y-m-01");

$sql = "
SELECT 
    al.Nome_aluno,
    al.Data_matricula,
    a.ID_aula

FROM Aula a

INNER JOIN Aluno al
ON a.COD_aluno = al.ID_aluno

LEFT JOIN Pagamento p
ON p.COD_aula = a.ID_aula
AND p.Mes_referencia = ?

WHERE a.COD_professor = ?
AND al.Status_aluno = 'ATIVO'
AND a.Status_aula = 'ATIVO'
AND p.ID_pagamento IS NULL

ORDER BY al.Data_matricula

LIMIT 3
";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "si",
    $referencia,
    $idProfessor
);

$stmt->execute();

$vencimentos = $stmt->get_result();

?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home(administrador)</title>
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
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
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
                    <span class="summary-number"><?php echo $alunos; ?></span>
                    <span class="summary-label">Alunos Ativos</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-purple">
                    <i class='bx bx-chalkboard'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number"><?php echo $professores; ?></span>
                    <span class="summary-label">Professores</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class='bx bx-check-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number">R$ <?php echo number_format($recebidoMes, 2, ",", "."); ?></span>
                    <span class="summary-label">Recebido no Mês</span>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-red">
                    <i class='bx bx-error-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number"><?php echo $atrasados ?></span>
                    <span class="summary-label">Pagamentos Atrasados</span>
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
                <div class="card-icon icon-pink">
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
                    <?php while ($pagamento = $ultimosPagamentos->fetch_assoc()) { ?>

                        <li>

                            <span class="list-name">
                                <?php echo $pagamento['Nome_aluno']; ?>
                            </span>


                            <span class="list-value">
                                R$ <?php echo number_format($pagamento['Valor'], 2, ",", "."); ?>
                            </span>


                            <span class="badge badge-ok">
                                Pago
                            </span>

                        </li>

                    <?php } ?>
                </ul>
            </div>

            <div class="panel">
                <h3><i class='bx bx-calendar-exclamation'></i> Próximos Vencimentos</h3>
                <ul class="list">

                    <?php while ($vencimento = $vencimentos->fetch_assoc()) {

                        $dia = date("d", strtotime($vencimento['Data_matricula']));

                        $anoMes = date("Y-m");

                        $ultimoDia = date("t");

                        if ($dia > $ultimoDia) {
                            $dia = $ultimoDia;
                        }

                        $data = $anoMes . "-" . str_pad($dia, 2, "0", STR_PAD_LEFT);

                    ?>

                        <li>
                            <span class="list-name">
                                <?= $vencimento['Nome_aluno']; ?>
                            </span>

                            <span class="list-value">
                                <?= date("d/m/Y", strtotime($data)); ?>
                            </span>
                        </li>


                    <?php } ?>

                </ul>
            </div>

            <div>
                <a href="Relatorio.php" class="payment-report">
                    Ver Relatórios
                </a>
            </div>

            <div>
                <a href="Pagamento.php" class="payment-report">
                    Registrar Pagamento
                </a>



            </div>
        </div>

    </main>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>

</html>