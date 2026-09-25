<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
include('../../php/conexao.php');
//Pega os filtros de aluno, curso e professor
$filtroAluno = isset($_GET['aluno']) ? trim($_GET['aluno']) : '';
$filtroCurso = isset($_GET['curso']) ? trim($_GET['curso']) : '';
$filtroProfessor = isset($_GET['professor']) ? trim($_GET['professor']) : '';

$porPagina = 4;

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;

$inicio = ($pagina - 1) * $porPagina;
//Cria consultas para buscar alunos ativos
$sql = "
SELECT DISTINCT
    Aluno.ID_aluno,
    Aluno.Nome_aluno

FROM Aula

INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno
WHERE Aula.Status_aula = 'ATIVO' ";

// Conta a quantidade de alunos distintos que possuem pelo menos uma aula ativa
$sqlTotal = "
SELECT COUNT(DISTINCT Aluno.ID_aluno) as total
FROM Aula
INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno
WHERE Aula.Status_aula = 'ATIVO' ";

$params = [];
$tipo = '';

if (!empty($filtroAluno)) {
    $sql .= " AND Aluno.Nome_aluno LIKE ?";
    $sqlTotal .= " AND Aluno.Nome_aluno LIKE ?";
    $params[] = "%" . $filtroAluno . "%";
    $tipo .= 's';
}
if (!empty($filtroCurso)) {
    $sql .= " AND Aula.COD_curso = ?";
    $sqlTotal .= " AND Aula.COD_curso = ?";
    $params[] = $filtroCurso;
    $tipo .= 'i';
}
if (!empty($filtroProfessor)) {
    $sql .= " AND Aula.COD_professor = ?";
    $sqlTotal .= " AND Aula.COD_professor = ?";
    $params[] = $filtroProfessor;
    $tipo .= 'i';
}

$sql .= " ORDER BY Aluno.Nome_aluno
LIMIT ?, ?";

$stmt = $conexao->prepare($sql);

$paramsQuery = $params;
$paramsQuery[] = $inicio;
$paramsQuery[] = $porPagina;
$tipoQuery = $tipo . 'ii';

$stmt->bind_param($tipoQuery, ...$paramsQuery);
$stmt->execute();

$resultado = $stmt->get_result();

$stmtTotal = $conexao->prepare($sqlTotal);
if (!empty($params)) {
    $stmtTotal->bind_param($tipo, ...$params);
}
$stmtTotal->execute();

$resultadoTotal = $stmtTotal->get_result();
$totalRegistros = $resultadoTotal->fetch_assoc()['total'];
$totalPaginas = ceil($totalRegistros / $porPagina);

//Consulta sobre cursos registrados
$sqlCursos = "SELECT * FROM Curso ORDER BY Nome_curso";
$resultadoCursos = $conexao->query($sqlCursos);

//Consulta sobre professores registrados
$sqlProfessores = "SELECT * FROM Professor ORDER BY Nome_professor";
$resultadoProfessores = $conexao->query($sqlProfessores);

$aulaSelecionada = null;

// Verifica se foi informado o ID do aluno pela URL
if (isset($_GET['id'])) {

    $id = $_GET['id'];
    // Define o mês atual como referência para verificar o pagamento
    $referencia = date("Y-m-01");

        // Busca as informações das aulas ativas do aluno,
        // incluindo professor, curso, horários, data de matrícula
        // e o pagamento referente ao mês atual

    $sqlInfo = "
SELECT
    Aula.ID_aula,
    Professor.Nome_professor,
    Curso.Nome_curso,
    Aula.Dia_semana,
    Aula.Horario_inicio,
    Aula.Horario_final,
    Aula.Valor_aula,
    Aluno.Data_matricula,
    Pagamento.ID_pagamento

FROM Aula

INNER JOIN Professor
ON Aula.COD_professor = Professor.ID_professor

INNER JOIN Curso
ON Aula.COD_curso = Curso.ID_curso

INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno

LEFT JOIN Pagamento
ON Pagamento.COD_aula = Aula.ID_aula
AND Pagamento.Mes_referencia = ?

WHERE Aula.COD_aluno = ?

AND Aula.Status_aula = 'ATIVO'

ORDER BY Aula.Dia_semana, Aula.Horario_inicio
";


    $stmt = $conexao->prepare($sqlInfo);

    $stmt->bind_param("si", $referencia, $id);

    $stmt->execute();


    $resultadoAulas = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de aulas</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/lista_aulas.css">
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
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>
    <main>
        <h1>Lista de aulas (Adm)</h1>
        <div class="filtros">

            <form method="GET">

                <input
                    type="text"
                    name="aluno"
                    placeholder="Pesquisar aluno..."
                    value="<?php echo $_GET['aluno'] ?? ''; ?>">


                <select name="curso">

                    <option value="">Cursos</option>

                    <?php
                    if ($resultadoCursos && $resultadoCursos->num_rows > 0) {
                        while ($curso = $resultadoCursos->fetch_assoc()) {
                            // Mantém a opção selecionada caso já tenha sido enviada via GET
                            $selected = (isset($_GET['curso']) && $_GET['curso'] == $curso['ID_curso']) ? 'selected' : '';

                            echo "<option value='" . $curso['ID_curso'] . "' $selected>"
                                . htmlspecialchars($curso['Nome_curso'])
                                . "</option>";
                        }
                    }
                    ?>

                </select>


                <select name="professor">

                    <option value="">Professor</option>


                    <?php
                    if ($resultadoProfessores && $resultadoProfessores->num_rows > 0) {
                        while ($professor = $resultadoProfessores->fetch_assoc()) {
                            $selected = ($filtroProfessor == $professor['ID_professor']) ? 'selected' : '';

                            echo "<option value='" . $professor['ID_professor'] . "' $selected>"
                                . htmlspecialchars($professor['Nome_professor'])
                                . "</option>";
                        }
                    }
                    ?>

                </select>


                <button type="submit">

                    <i class='bx bx-search'></i>

                    Pesquisar

                </button>
            </form>
        </div>


        <?php
        if (isset($_SESSION['mensagem'])) {
            echo $_SESSION['mensagem'];
            unset($_SESSION['mensagem']);
        }
        ?>


        <div class="container-students">


            <div class="list">

                <h2> Alunos<i class='bx bx-group'></i></h2>

                <table class="table-students">
                    <tbody>
                       <?php while ($aula = $resultado->fetch_assoc()) { ?>

    <?php
    // Monta o endereço da página de aulas mantendo o ID do aluno
$urlAula = 'Lista_aulas.php?id=' . $aula['ID_aluno'];

// Adiciona o filtro de aluno à URL, caso esteja preenchido
if (!empty($filtroAluno)) {
    $urlAula .= '&aluno=' . urlencode($filtroAluno);
}

if (!empty($filtroCurso)) {
    $urlAula .= '&curso=' . urlencode($filtroCurso);
}

if (!empty($filtroProfessor)) {
    $urlAula.= '&professor=' . urlencode($filtroProfessor);
}
?>
    <!-- Destaca o aluno selecionado e mantém os filtros e a página atual-->
     
    <tr class="aula-item <?php echo (isset($_GET['id']) && $_GET['id'] == $aula['ID_aluno']) ? 'selecionado' : ''; ?>"
        onclick="window.location='<?php echo $urlAula; ?>&pagina=<?php echo $pagina; ?>'">

        <td>
            <?php echo htmlspecialchars($aula['Nome_aluno']); ?>
        </td>

    </tr>

<?php } ?>

</tbody>
</table>

                <div class="paginas">

                    <?php if ($pagina > 1) { ?>
                        <?php
                        $paramsPrev = $_GET;
                        $paramsPrev['pagina'] = $pagina - 1;
                        ?>
                        <a href="?<?php echo http_build_query($paramsPrev); ?>">←</a>
                    <?php } ?>

                    <?php if ($pagina < $totalPaginas) { ?>
                        <?php
                        $paramsNext = $_GET;
                        $paramsNext['pagina'] = $pagina + 1;
                        ?>
                        <a href="?<?php echo http_build_query($paramsNext); ?>">→</a>
                    <?php } ?>

                </div>

            </div>

            <div class="info">

                <h2>Informações da aula <i class='bx bx-id-card'></i></h2>

                <div class="data">

                   <!--Código abaixo feito com auxílio de IA (ChatGpt) -->

                    <?php if (isset($resultadoAulas) && $resultadoAulas->num_rows > 0) { ?>

                        <?php while ($aula = $resultadoAulas->fetch_assoc()) { ?>

                            <div class="aula">

                                <p><strong>Professor:</strong>
                                    <?= $aula['Nome_professor']; ?>
                                </p>

                                <p><strong>Curso:</strong>
                                    <?= $aula['Nome_curso']; ?>
                                </p>

                                <p><strong>Dia:</strong>
                                    <?= $aula['Dia_semana']; ?>
                                </p>

                                <p><strong>Horário:</strong>
                                    <?= $aula['Horario_inicio']; ?> às <?= $aula['Horario_final']; ?>
                                </p>

                                <p><strong>Valor da Aula:</strong>
                                    R$ <?= number_format($aula['Valor_aula'], 2, ",", "."); ?>
                                </p>

                                <?php $dia = date("d", strtotime($aula['Data_matricula']));

                                $anoMes = date("Y-m", strtotime($referencia));

                                $ultimoDiaMes = date("t", strtotime($referencia));

                                if ($dia > $ultimoDiaMes) {
                                    $dia = $ultimoDiaMes;
                                }

                                $vencimento = $anoMes . "-" . str_pad($dia, 2, "0", STR_PAD_LEFT);


                                $hoje = date("Y-m-d");

                                if ($aula['ID_pagamento']) {

                                    $status = "PAGO";
                                } elseif ($hoje > $vencimento) {

                                    $status = "ATRASADO";
                                } else {

                                    $status = "PENDENTE";
                                } ?>
                                <p><strong>Status:</strong>

                                    <?php

                                    if ($status == "PAGO") {
                                        echo "<span class='pago'>Pago</span>";
                                    } elseif ($status == "PENDENTE") {
                                        echo "<span class='pendente'>Pendente</span>";
                                    } else {
                                        echo "<span class='atrasado'>Atrasado</span>";
                                    }

                                    ?>

                                </p>

                                <a href="Editar_aula.php?id=<?= $aula['ID_aula']; ?>" class="edit">
                                    Editar
                                </a>

                               <?php if ($status == "PENDENTE" || $status == "ATRASADO"): ?>


<!--Essa parte do código foi feita com auxílio de IA (ChatGpt) para criar um modal de confirmação antes de desativar a aula, caso o pagamento esteja pendente ou atrasado.-->

    <a class="delete" href="#"
       onclick="abrirModal(<?= $aula['ID_aula']; ?>, '<?= $status; ?>'); return false;">
        Desativar
    </a>

<?php else: ?>

    <a class="delete" href="../../php/delete_aula.php?id=<?= $aula['ID_aula']; ?>"
       onclick="abrirModal(<?= $aula['ID_aula']; ?>, '<?= $status; ?>'); return false;">
        Desativar
    </a>

<?php endif; ?>

                                <hr>

                            </div>

                        <?php } ?>

                    <?php } else { ?>

                        <p>Selecione um aluno na lista.</p>

                    <?php } ?>

                </div>

            </div>

        </div>
        <div class="btn">
            <a href="Cadastro_aula.php" class="add">Adicionar aula</a>

        </div>
    </main>

    <div id="modalDesativar" class="modal-desativar">

    <div class="modal-conteudo">

        <h2> Atenção</h2>

        <p id="mensagemDesativar"></p>

        <div class="botoes-modal">

         <a id="confirmarDesativacao" href="#">
                Sim, desativar
            </a>

            <button type="button" onclick="fecharModal()">
                Cancelar
            </button>

           

        </div>

    </div>

</div>

<script>

function abrirModal(idAula, status) {

    const modal = document.getElementById("modalDesativar");
    const mensagem = document.getElementById("mensagemDesativar");
    const confirmar = document.getElementById("confirmarDesativacao");

    if (status === "ATRASADO") {

        mensagem.innerHTML =
            "O aluno possui um pagamento <strong>atrasado</strong>.<br><br>" +
            "Tem certeza que deseja desativar esta aula?";

    } else if (status === "PENDENTE") {

        mensagem.innerHTML =
            "O aluno possui um pagamento <strong>pendente</strong>.<br><br>" +
            "Tem certeza que deseja desativar esta aula?";

    } else if (status === "PAGO") {

        mensagem.innerHTML =
    "Tem certeza que deseja desativar esta aula?";

    }

    confirmar.href = "../../php/delete_aula.php?id=" + idAula;

    modal.style.display = "flex";
}


function fecharModal() {

    document.getElementById("modalDesativar").style.display = "none";

}

</script>


    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>

</html>