<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');

// Define o mês e o ano selecionados ou utiliza o mês e ano atuais como padrão
$mes = $_GET['mes'] ?? date('m');
$ano = $_GET['ano'] ?? date('Y');

$sqlCursos = "SELECT ID_curso, Nome_curso
              FROM Curso
              WHERE Status_curso='ATIVO'
              ORDER BY Nome_curso";

$cursos = $conexao->query($sqlCursos);

// Inicializa os valores utilizados para armazenar os totais
$total = 0;
$meuTotal = 0;

if (isset($_GET['curso']) && !empty($_GET['curso'])) {

    $idCurso = $_GET['curso'];
    $idProfessor = $_SESSION['id_professor'];

    // Calcula o total dos pagamentos de um curso realizados no mês e ano selecionados
    $sql = "SELECT SUM(p.Valor) AS total
            FROM Pagamento p
            INNER JOIN Aula a ON p.COD_aula = a.ID_aula
            WHERE a.COD_curso = ?
            AND MONTH(p.Data_pagamento)=?
            AND YEAR(p.Data_pagamento)=?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "iii",
        $idCurso,
        $mes,
        $ano
    );
    $stmt->execute();

    $dados = $stmt->get_result()->fetch_assoc();
    $total = $dados['total'] ?? 0;

    // Calcula o total dos pagamentos de um curso realizados pelo professor no mês e ano selecionados
    $sql = "SELECT SUM(p.Valor) AS total
            FROM Pagamento p
            INNER JOIN Aula a ON p.COD_aula = a.ID_aula
            WHERE a.COD_curso = ?
            AND a.COD_professor = ?
            AND MONTH(p.Data_pagamento)=?
            AND YEAR(p.Data_pagamento)=?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "iiii",
        $idCurso,
        $idProfessor,
        $mes,
        $ano
    );
    $stmt->execute();

    $dados = $stmt->get_result()->fetch_assoc();
    $meuTotal = $dados['total'] ?? 0;
} else {


    $sql = "SELECT SUM(Valor) AS total
        FROM Pagamento
        WHERE MONTH(Data_pagamento)=?
        AND YEAR(Data_pagamento)=?";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "ii",
        $mes,
        $ano
    );

    $stmt->execute();

    $dados = $stmt->get_result()->fetch_assoc();

    $total = $dados['total'] ?? 0;

// Obtém o ID do professor atualmente conectado e calcula o total dos pagamentos realizados por ele no mês e ano selecionados
    $idProfessor = $_SESSION['id_professor'];

    $sql = "SELECT SUM(p.Valor) AS total
            FROM Pagamento p
            INNER JOIN Aula a ON p.COD_aula = a.ID_aula
            WHERE a.COD_professor = ?
            AND MONTH(p.Data_pagamento)=?
            AND YEAR(p.Data_pagamento)=?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "iii",
        $idProfessor,
        $mes,
        $ano
    );
    $stmt->execute();

    $dados = $stmt->get_result()->fetch_assoc();
    $meuTotal = $dados['total'] ?? 0;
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
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>

    <form method="GET">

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
                        <select name="curso" id="curso" onchange="this.form.submit()">

                            <option value="">Geral</option>

                            <?php while ($curso = $cursos->fetch_assoc()) { ?>

                                <option
                                    value="<?php echo $curso['ID_curso']; ?>"
                                    <?php if (isset($_GET['curso']) && $_GET['curso'] == $curso['ID_curso']) echo "selected"; ?>>
                                    <?php echo $curso['Nome_curso']; ?>
                                </option>

                            <?php } ?>

                        </select>

                        <h3><i class='bx bx-calendar'></i></i></i>Mês:</h3>
                        <div class="input-box">


                            <select name="mes" onchange="this.form.submit()">

                                <?php

                                $meses = [
                                    "01" => "Janeiro",
                                    "02" => "Fevereiro",
                                    "03" => "Março",
                                    "04" => "Abril",
                                    "05" => "Maio",
                                    "06" => "Junho",
                                    "07" => "Julho",
                                    "08" => "Agosto",
                                    "09" => "Setembro",
                                    "10" => "Outubro",
                                    "11" => "Novembro",
                                    "12" => "Dezembro"
                                ];

                                foreach ($meses as $numero => $nome) {

                                    echo "
            <option value='$numero'";

                                    if ($mes == $numero) {
                                        echo " selected ";
                                    }

                                    echo ">
                $nome
            </option>";
                                }

                                ?>

                            </select>

                        </div>



                        <div class="input-box">

                            <h3><i class='bx bx-calendar-alt'></i></i></i>Ano:</h3>

                            <select name="ano" onchange="this.form.submit()">

                                <?php
                                // Usamos DISTINCT para não repetir o mesmo ano várias vezes
                                $sqlAnoPagamento = "SELECT DISTINCT YEAR(Data_pagamento) AS ano 
                        FROM Pagamento 
                        WHERE Data_pagamento IS NOT NULL 
                        ORDER BY ano DESC";

                                $resultadoAno = $conexao->query($sqlAnoPagamento);

                                if ($resultadoAno && $resultadoAno->num_rows > 0) {
                                    while ($linha = $resultadoAno->fetch_assoc()) {
                                        $valorAno = $linha['ano'];

                                        // Verifica se este ano é o que já está selecionado na busca 
                                        $selected = (isset($_GET['ano']) && $_GET['ano'] == $valorAno) ? 'selected' : '';

                                        echo "<option value='" . $valorAno . "' $selected>"
                                            . $valorAno
                                            . "</option>";
                                    }
                                }
                                ?>

                            </select>

                        </div>
                        <i class='bx bx-chevron-down'></i>
                    </div>
                </div>
                <div class="report-side">

                    <div class="report-right">
                        <h3><i class='bx bx-dollar'></i></i> Faturamento geral do mês:</h3>
                        <h2>R$ <?php echo number_format($total, 2, ",", "."); ?></h2>
                    </div>

                    <div class="report-right">
                        <h3><i class='bx bx-dollar'></i></i> Seu faturamento do mês:</h3>
                        <h2>R$ <?php echo number_format($meuTotal, 2, ",", "."); ?></h2>
                    </div>
                </div>

            </div>










        </main>
    </form>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
</body>

</html>