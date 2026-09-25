<?php
session_start();

//Usado para os horários serem sempre de São Paulo
date_default_timezone_set('America/Sao_Paulo');

if (!isset($_SESSION['usuario'])) {
    header("Location: Login.php");
    exit();
}
include('../../php/conexao.php');


// Conta a quantidade de alunos que estão com cadastro ativo
$sql = "SELECT COUNT(*) AS total
        FROM Aluno
        WHERE Status_aluno = 'ATIVO'";

$resultado = $conexao->query($sql);
$alunos = $resultado->fetch_assoc()['total'];

// Conta a quantidade de professores que estão com cadastro ativo
$sql = "SELECT COUNT(*) AS total
        FROM Professor
        WHERE Status_professor = 'ATIVO'";

$resultado = $conexao->query($sql);
$professores = $resultado->fetch_assoc()['total'];


// Obtém o professor logado para calcular seus pagamentos
$idProfessor = $_SESSION['id_professor'];
// Calcula o total de pagamentos recebidos pelo professor no mês atual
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

$idProfessor = $_SESSION['id_professor'];
// Define o mês atual como referência para verificar os pagamentos
$referencia = date("Y-m-01");

// Busca as aulas do professor e verifica se existe pagamento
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

// Percorre as aulas e define o dia de vencimento com base na data de matrícula
// ajustando para o último dia do mês quando necessário (Com auxílio do GPT)

while ($aula = $resultado->fetch_assoc()) {

    $dia = date("d", strtotime($aula['Data_matricula']));

    $anoMes = date("Y-m", strtotime($referencia));

    $ultimoDia = date("t", strtotime($referencia));


    if ($dia > $ultimoDia) {
        $dia = $ultimoDia;
    }

 // Monta a data de vencimento e verifica se existem pagamentos atrasados
    $vencimento = $anoMes . "-" . str_pad($dia, 2, "0", STR_PAD_LEFT);


    if (!$aula['ID_pagamento'] && date("Y-m-d") > $vencimento) {

        $atrasados++;
    }
}
// Obtém o ID do professor logado para filtrar seus pagamentos
$idProfessor = $_SESSION['id_professor'];
// Busca os 3 pagamentos mais recentes do professor logado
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

// Define o professor logado e o mês de referência usado para verificar os pagamentos
$idProfessor = $_SESSION['id_professor'];

$referencia = date("Y-m-01");
// Busca até 3 alunos ativos que ainda não possuem pagamento no mês de referência,
// calculando a data de vencimento com base no dia da matrícula (Com Auxílio de IA (Claude)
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
            <a href="Lista_alunos.php">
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
        <a href="Lista_professores.php">
            <div class="summary-card">
                
                <div class="summary-icon icon-purple">
                    <i class='bx bx-chalkboard'></i>
                </div>
                
                <div class="summary-info">
                    <span class="summary-number"><?php echo $professores; ?></span>
                    <span class="summary-label">Professores Ativos</span>
                </div>
                
            </div>
            </a>
    <a href="Relatorio.php">
            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class='bx bx-check-circle'></i>
                </div>
                <div class="summary-info">
                    <span class="summary-number">R$ <?php echo number_format($recebidoMes, 2, ",", "."); ?></span>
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
                    <span class="summary-number"><?php echo $atrasados ?></span>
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

                                <small><?= $aula['Nome_curso']; ?> // </small>

                                  <small> <?= $aula['Nome_professor']; ?></small>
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

                                <small><?= $aula['Nome_curso']; ?> //</small>

                                  <small> <?= $aula['Nome_professor']; ?></small>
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

                                <small><?= $aula['Nome_curso']; ?> // </small>

                                  <small> <?= $aula['Nome_professor']; ?></small>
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

                                <small><?= $aula['Nome_curso']; ?> // </small>
                                <small> <?= $aula['Nome_professor']; ?></small>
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

                                <small><?= $aula['Nome_curso']; ?> // </small>

                                <small> <?= $aula['Nome_professor']; ?></small>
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

                                <small><?= $aula['Nome_curso']; ?> // </small>

                                  <small><?= $aula['Nome_professor']; ?></small>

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
        <!--Percorre os alunos e calcula a data de vencimento com base no dia da matrícula-->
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