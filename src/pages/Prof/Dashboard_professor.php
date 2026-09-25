<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');

$idProfessor = $_SESSION['id_professor'];



$sql = "
SELECT COUNT(DISTINCT Aula.COD_aluno) AS total
FROM Aula
INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno
WHERE Aula.COD_professor = ?
AND Aula.Status_aula = 'ATIVO'
AND Aluno.Status_aluno = 'ATIVO'
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idProfessor);
$stmt->execute();

$resultado = $stmt->get_result();
$alunos = $resultado->fetch_assoc()['total'];








$sql = "SELECT SUM(p.Valor) AS total
        FROM Pagamento p
        INNER JOIN Aula a ON p.COD_aula = a.ID_aula
        WHERE a.COD_professor = ?
        AND MONTH(p.Data_pagamento) = MONTH(CURDATE())
        AND YEAR(p.Data_pagamento) = YEAR(CURDATE())";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idProfessor);
$stmt->execute();

$resultado = $stmt->get_result();
$dados = $resultado->fetch_assoc();

$recebidoMes = $dados['total'] ?? 0;


 $sql = "
SELECT 
    a.COD_professor,
    a.Dia_semana,
    a.Horario_inicio,
    a.Horario_final,
    al.Nome_aluno,
    p.Nome_professor,
    c.Nome_curso
FROM Aula a
INNER JOIN Aluno al
    ON a.COD_aluno = al.ID_aluno
INNER JOIN Professor p
    ON a.COD_professor = p.ID_professor
INNER JOIN Curso c
    ON a.COD_curso = c.ID_curso
WHERE a.Status_aula = 'ATIVO'
AND al.Status_aluno = 'ATIVO'
AND a.COD_professor = ?
ORDER BY 
    FIELD(
        a.Dia_semana,
        'Domingo',
        'Segunda-feira',
        'Terça-feira',
        'Quarta-feira',
        'Quinta-feira',
        'Sexta-feira',
        'Sábado'
    ),
    a.Horario_inicio
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idProfessor);
$stmt->execute();


$horarios = $stmt->get_result();

$aulasSemana = [
    'Segunda-feira' => [],
    'Terça-feira' => [],
    'Quarta-feira' => [],
    'Quinta-feira' => [],
    'Sexta-feira' => [],
    'Sábado' => []
];

while ($aula = $horarios->fetch_assoc()) {
    if (isset($aulasSemana[$aula['Dia_semana']])) {
        $aulasSemana[$aula['Dia_semana']][] = $aula;
    }
}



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




$referencia = date("Y-m-01");

$sql = "
SELECT 
    al.Nome_aluno,
    al.Data_matricula,
    a.ID_aula,
    LEAST(
        LAST_DAY(CURDATE()),
        DATE(CONCAT(YEAR(CURDATE()), '-', LPAD(MONTH(CURDATE()),2,'0'), '-', LPAD(DAY(al.Data_matricula),2,'0')))
    ) AS data_vencimento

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

ORDER BY data_vencimento ASC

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
    <title>Home(professor)</title>
    <link rel="stylesheet" href="../../styles/Tok_professor.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
</head>

<body>
    <nav>
        <a class="logo" href="Dashboard_professor.php">T<span class="orange">o</span>k Musical</a>
        <div class="mobile-menu">
            <div class="line1"></div>
            <div class="line2"></div>
            <div class="line3"></div>
            <div class="line4"></div>
        </div>

        <ul class="nav-list">
            <li><a href="Dashboard_professor.php">Início</a></li>
            <li><a href="Cadastro_aluno.php">Cadastrar Aluno</a></li>
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Relatorio_professor.php">Relatórios</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_professor.php" class="welcome">Olá, Prof-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>

    <main class="dashboard-page">


        <div class="dashboard-hero">
            <h1 class="painel">Bem-vindo, Professor</h1>
            <p>Aqui está um resumo geral do Tok Musical</p>
        </div>


        <div class="summary-grid">
            <a href="Lista_aluno_professor.php">
            <div class="summary-card">
                <div class="summary-icon icon-blue">
                    <i class='bx bx-group'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number"><?php echo $alunos; ?></span>
                    <span class="summary-label">Alunos Ativos</span>
                </div>
            </div>
            </a>

            <a href="Relatorio_professor.php">
            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class='bx bx-check-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number"><?php echo $recebidoMes; ?></span>
                    <span class="summary-label">Recebido no Mês</span>
                </div>
            </div>
            </a>
        <a href="Lista_aulas.php">
            <div class="summary-card">
                <div class="summary-icon icon-red">
                    <i class='bx bx-error-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number"><?php echo $atrasados; ?></span>
                    <span class="summary-label">Pagamentos Atrasados</span>
                </div>
            </div>
        </a>
        </div>


        <div class="dashboard-container">

            <div class="dashboard-card">
                <div class="card-icon icon-blue">
                    <i class='bx bx-group'></i>
                </div>
                <h2>Alunos</h2>
                <p>Gerencie os alunos cadastrados</p>
                <a href="Lista_aluno_professor.php" class="dashboard-btn">
                    Ver Alunos <i class='bx bx-right-arrow-alt'></i>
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

         <div class="panel panel-horario">
         <div class="tabela-scroll">
          <h3><i class='bx bx-time-five'></i> Aulas da semana</h3>

        <table class="tabela-horarios">

            <thead>
                <tr>
                    <th>Segunda</th>
                    <th>Terça</th>
                    <th>Quarta</th>
                    <th>Quinta</th>
                    <th>Sexta</th>
                    <th>Sábado</th>
                </tr>
            </thead>

            <tbody>
                <tr>

                    <!-- Segunda -->
                    <td>
                        <?php foreach ($aulasSemana['Segunda-feira'] as $aula) { ?>

                            <div class="aula <?= ($aula['COD_professor'] == $_SESSION['id_professor']) ? 'aula-adm' : ''; ?>">
                                <strong>
                                    <?= date("H:i", strtotime($aula['Horario_inicio'])); ?>
                                    -
                                    <?= date("H:i", strtotime($aula['Horario_final'])); ?>
                                </strong>

                                <br>

                                <?= $aula['Nome_aluno']; ?>

                                <br>

                                <small><?= $aula['Nome_curso']; ?></small>

                                 
                            </div>

                        <?php } ?>
                    </td>

                    <!-- Terça -->
                    <td>
                        <?php foreach ($aulasSemana['Terça-feira'] as $aula) { ?>

                            <div class="aula <?= ($aula['COD_professor'] == $_SESSION['id_professor']) ? 'aula-adm' : ''; ?>">
                                <strong>
                                    <?= date("H:i", strtotime($aula['Horario_inicio'])); ?>
                                    -
                                    <?= date("H:i", strtotime($aula['Horario_final'])); ?>
                                </strong>

                                <br>

                                <?= $aula['Nome_aluno']; ?>

                                <br>

                                <small><?= $aula['Nome_curso']; ?></small>

                                
                            </div>

                        <?php } ?>
                    </td>

                    <!-- Quarta -->
                    <td>
                        <?php foreach ($aulasSemana['Quarta-feira'] as $aula) { ?>

                            <div class="aula <?= ($aula['COD_professor'] == $_SESSION['id_professor']) ? 'aula-adm' : ''; ?>">
                                <strong>
                                    <?= date("H:i", strtotime($aula['Horario_inicio'])); ?>
                                    -
                                    <?= date("H:i", strtotime($aula['Horario_final'])); ?>
                                </strong>

                                <br>

                                <?= $aula['Nome_aluno']; ?>

                                <br>

                                <small><?= $aula['Nome_curso']; ?></small>

                                
                            </div>

                        <?php } ?>
                    </td>

                    <!-- Quinta -->
                    <td>
                        <?php foreach ($aulasSemana['Quinta-feira'] as $aula) { ?>

                            <div class="aula <?= ($aula['COD_professor'] == $_SESSION['id_professor']) ? 'aula-adm' : ''; ?>">
                                <strong>
                                    <?= date("H:i", strtotime($aula['Horario_inicio'])); ?>
                                    -
                                    <?= date("H:i", strtotime($aula['Horario_final'])); ?>
                                </strong>

                                <br>

                                <?= $aula['Nome_aluno']; ?>

                                <br>

                                <small><?= $aula['Nome_curso']; ?></small>
                               
                            </div>

                        <?php } ?>
                    </td>

                    <!-- Sexta -->
                    <td>
                        <?php foreach ($aulasSemana['Sexta-feira'] as $aula) { ?>

                            <div class="aula <?= ($aula['COD_professor'] == $_SESSION['id_professor']) ? 'aula-adm' : ''; ?>">
                                <strong>
                                    <?= date("H:i", strtotime($aula['Horario_inicio'])); ?>
                                    -
                                    <?= date("H:i", strtotime($aula['Horario_final'])); ?>
                                </strong>

                                <br>

                                <?= $aula['Nome_aluno']; ?>

                                <br>

                                <small><?= $aula['Nome_curso']; ?></small>

                           
                            </div>

                        <?php } ?>
                    </td>

                    <!-- Sábado -->
                    <td>
                        <?php foreach ($aulasSemana['Sábado'] as $aula) { ?>

                            <div class="aula <?= ($aula['COD_professor'] == $_SESSION['id_professor']) ? 'aula-adm' : ''; ?>">
                                <strong>
                                    <?= date("H:i", strtotime($aula['Horario_inicio'])); ?>
                                    -
                                    <?= date("H:i", strtotime($aula['Horario_final'])); ?>
                                </strong>

                                <br>

                                <?= $aula['Nome_aluno']; ?>

                                <br>

                                <small><?= $aula['Nome_curso']; ?> </small>

                                  

                            </div>

                        <?php } ?>
                    </td>

                </tr>
            </tbody>

        </table>

    </div>
         

</div>
   


           <div class="panel">
    <h3><i class='bx bx-receipt'></i> Últimos Pagamentos</h3>

    <?php if ($ultimosPagamentos->num_rows === 0) { ?>

        <p class="sem-aulas">Nenhum pagamento feito.</p>

    <?php } else { ?>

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

    <?php } ?>

</div>

           <div class="panel">
    <h3><i class='bx bx-calendar-exclamation'></i> Próximos Vencimentos</h3>

    <?php if ($vencimentos->num_rows === 0) { ?>

        <p class="sem-aulas">Nenhum vencimento próximo.</p>

    <?php } else { ?>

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

    <?php } ?>

</div>

            <div>
                <a href="Relatorio_professor.php" class="payment-report">
                    Ver Relatório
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