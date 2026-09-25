<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');
$idProfessor = $_SESSION['id_professor'];

$filtroAluno = isset($_GET['aluno']) ? trim($_GET['aluno']) : '';
$filtroMes = isset($_GET['mes']) ? trim($_GET['mes']) : '';
$filtroAno = isset($_GET['ano']) ? trim($_GET['ano']) : '';

$porPagina = 2;

$pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 1;

$inicio = ($pagina - 1) * $porPagina;

$sql = "SELECT
    Pagamento.ID_pagamento,
    Pagamento.Valor,
    Pagamento.Mes_referencia,
    Pagamento.Data_pagamento,
    Pagamento.Data_vencimento,
    Curso.Nome_curso,
    Aluno.Nome_aluno

FROM Pagamento

INNER JOIN Aula
ON Pagamento.COD_aula = Aula.ID_aula

INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Curso
ON Aula.COD_curso = Curso.ID_curso

WHERE Aula.COD_professor = ?";

$sqlTotal = "SELECT COUNT(*) as total FROM Pagamento

INNER JOIN Aula
ON Pagamento.COD_aula = Aula.ID_aula

INNER JOIN Aluno
ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Curso
ON Aula.COD_curso = Curso.ID_curso
WHERE Aula.COD_professor = ?";

$params = [];
$params[] = $idProfessor;
$tipo = 'i';

if (
    !empty($filtroAluno) || !empty($filtroMes) || !empty($filtroAno)
) {
    if (!empty($filtroAluno)) {
        $sql .= " AND Aluno.Nome_aluno LIKE ?";
        $sqlTotal .= " AND Aluno.Nome_aluno LIKE ?";
        $params[] = "%$filtroAluno%";
        $tipo .= 's';
    }

    if (!empty($filtroMes)) {
        $sql .= " AND MONTH(Pagamento.Mes_referencia) = ?";
        $sqlTotal .= " AND MONTH(Pagamento.Mes_referencia) = ?";
        $params[] = $filtroMes;
        $tipo .= 'i';
    }

    if (!empty($filtroAno)) {
        $sql .= " AND YEAR(Pagamento.Mes_referencia) = ?";
        $sqlTotal .= " AND YEAR(Pagamento.Mes_referencia) = ?";
        $params[] = $filtroAno;
        $tipo .= 'i';
    }
}


$paramsQuery = $params;
$paramsQuery[] = $inicio;
$paramsQuery[] = $porPagina;
$tipoQuery = $tipo . 'ii';

$sql .= " ORDER BY Pagamento.Mes_referencia DESC,
         Aluno.Nome_aluno 
         LIMIT ?, ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    $tipoQuery,
    ...$paramsQuery
);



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

$pagamentoSelecionado = null;

if (isset($_GET['id'])) {

    $id = $_GET['id'];




    $sqlInfo = "SELECT
    Pagamento.*,
    Curso.Nome_curso,
    Aluno.Nome_aluno,
    Professor.Nome_professor
FROM Pagamento

INNER JOIN Aula
    ON Pagamento.COD_aula = Aula.ID_aula

INNER JOIN Aluno
    ON Aula.COD_aluno = Aluno.ID_aluno

INNER JOIN Curso
    ON Aula.COD_curso = Curso.ID_curso

INNER JOIN Professor
    ON Aula.COD_professor = Professor.ID_professor

WHERE Pagamento.ID_pagamento = ?
AND Aula.COD_professor = ?";

    $stmt = $conexao->prepare($sqlInfo);
    $stmt->bind_param("ii", $id, $idProfessor);
    $stmt->execute();

    $pagamentoSelecionado = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de pagamentos</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/lista_pagamento.css">

    <link rel="stylesheet" href="../../styles/Tok.css">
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
    <main>
        <h1>Lista de pagamentos </h1>

        <div class="filtros">

            <form method="GET">

                <input
                    type="text"
                    name="aluno"
                    placeholder="Pesquisar aluno..."
                    value="<?php echo $_GET['aluno'] ?? ''; ?>">


                <select name="mes">

                    <option value="">Todos os meses</option>

                    <?php
                    $meses = [
                        1 => 'Janeiro',
                        2 => 'Fevereiro',
                        3 => 'Março',
                        4 => 'Abril',
                        5 => 'Maio',
                        6 => 'Junho',
                        7 => 'Julho',
                        8 => 'Agosto',
                        9 => 'Setembro',
                        10 => 'Outubro',
                        11 => 'Novembro',
                        12 => 'Dezembro'
                    ];
                    foreach ($meses as $numero => $nome) {
                        $selected = (isset($_GET['mes']) && $_GET['mes'] == $numero) ? 'selected' : '';
                        echo "<option value='$numero' $selected>$nome</option>";
                    }
                    ?>

                </select>


                <select name="ano">

                    <option value="">Todos os anos</option>

                    <?php
                    // Usamos DISTINCT para não repetir o mesmo ano várias vezes
                    $sqlAnoPagamento = "SELECT DISTINCT YEAR(Data_pagamento) AS ano 
                        FROM Pagamento 
                        INNER JOIN Aula ON Pagamento.COD_aula = Aula.ID_aula
                        WHERE Data_pagamento IS NOT NULL
                        AND Aula.COD_professor = ? 
                        ORDER BY ano DESC";

                    $sqlAnoPagamento = $conexao->prepare($sqlAnoPagamento);
                    $sqlAnoPagamento->bind_param("i", $idProfessor);
                    $sqlAnoPagamento->execute();

                    $resultadoAno = $sqlAnoPagamento->get_result();

                    if ($resultadoAno && $resultadoAno->num_rows > 0) {
                        while ($linha = $resultadoAno->fetch_assoc()) {
                            $valorAno = $linha['ano'];

                            // Verifica se este ano é o que já está selecionado na busca (via GET)
                            $selected = (isset($_GET['ano']) && $_GET['ano'] == $valorAno) ? 'selected' : '';

                            echo "<option value='" . $valorAno . "' $selected>"
                                . $valorAno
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

                <h2> Aulas <i class='bx bx-group'></i></h2>

                <table class="table-students">
                    <tbody>
                       <?php while ($pagamento = $resultado->fetch_assoc()) { ?>

    <?php
    $urlPagamento = 'Lista_pagamento.php?id=' . $pagamento['ID_pagamento'];

    if (!empty($filtroAluno)) {
        $urlPagamento .= '&aluno=' . urlencode($filtroAluno);
    }

    if (!empty($filtroCurso)) {
        $urlPagamento .= '&curso=' . urlencode($filtroCurso);
    }

    if (!empty($filtroProfessor)) {
        $urlPagamento .= '&professor=' . urlencode($filtroProfessor);
    }

      if (!empty($filtroAno)) {
        $urlPagamento .= '&ano=' . urlencode($filtroAno);
    }

    if (!empty($filtroMes)) {
        $urlPagamento .= '&mes=' . urlencode($filtroMes);
    }

    $urlPagamento .= '&pagina=' . $pagina;
    ?>

    <tr
        class="professor-item <?php echo (isset($_GET['id']) && $_GET['id'] == $pagamento['ID_pagamento']) ? 'selecionado' : ''; ?>"
        onclick="window.location='<?php echo $urlPagamento; ?>&pagina=<?php echo $pagina; ?>'">

        <td>
            <strong><?= htmlspecialchars($pagamento['Nome_aluno']); ?></strong><br>
            <?= htmlspecialchars($pagamento['Nome_curso']); ?><br>
            <?= date("m/Y", strtotime($pagamento['Mes_referencia'] . "-01")); ?>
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

                <h2>Informações do pagamento <i class='bx bx-id-card'></i></h2>

                <div class="data">

                    <?php if ($pagamentoSelecionado) { ?>

                        <p>
                            <strong>Aluno:</strong>
                            <?= $pagamentoSelecionado['Nome_aluno']; ?>
                        </p>

                        <p>
                            <strong>Curso:</strong>
                            <?= $pagamentoSelecionado['Nome_curso']; ?>
                        </p>

                        <p>
                            <strong>Valor:</strong>
                            R$ <?= number_format($pagamentoSelecionado['Valor'], 2, ",", "."); ?>
                        </p>

                        <p>
                            <strong>Referência:</strong>
                            <?= date("m/Y", strtotime($pagamentoSelecionado['Mes_referencia'] . "-01")); ?>
                        </p>

                        <p>
                            <strong>Vencimento:</strong>
                            <?= date("d/m/Y", strtotime($pagamentoSelecionado['Data_vencimento'])); ?>
                        </p>

                        <p>
                            <strong>Pagamento:</strong>
                            <?= date("d/m/Y", strtotime($pagamentoSelecionado['Data_pagamento'])); ?>
                        </p>

                        <p>
                            <strong>Professor:</strong>
                            <?= $pagamentoSelecionado['Nome_professor']; ?>
                        </p>

                    <?php } else { ?>

                        <p>Selecione um pagamento.</p>

                    <?php } ?>



                </div>

            </div>

        </div>
        <div class="btn">
            <a href="Pagamento.php" class="add">Novo pagamento</a>
            <?php if (isset($_GET['id'])) { ?>

                <a href="Editar_pagamento.php?id=<?php echo $_GET['id']; ?>&pagina=<?php echo $pagina; ?>" class="edit">
                    Editar pagamento
                </a>


            <?php } else { ?>

                <a href="#" class="edit" onclick="alert('Selecione um pagamento primeiro!'); return false;">
                    Editar pagamento
                </a>

            <?php } ?>
<?php if (isset($_GET['id'])) { ?>

    <a class="delete"
       href="#"
       onclick="abrirModalPagamento(
           <?= (int)$_GET['id']; ?>
       ); return false;">
        Cancelar pagamento
    </a>

<?php } else { ?>

    <a href="#"
       class="delete"
       onclick="alert('Selecione um pagamento primeiro!'); return false;">
        Cancelar pagamento
    </a>

<?php } ?>
        </div>

        <div id="modalCancelarPagamento" class="modal-desativar">

    <div class="modal-conteudo">

        <h2>Atenção</h2>

        <p id="mensagemCancelarPagamento"></p>

        <div class="botoes-modal">

            <a id="confirmarCancelamentoPagamento" href="#">
                Sim, cancelar
            </a>

            <button type="button" onclick="fecharModalPagamento()">
                Não 
            </button>

        </div>

    </div>

</div>

    </main>

 <script>
function abrirModalPagamento(idPagamento) {

    const modal = document.getElementById("modalCancelarPagamento");
    const mensagem = document.getElementById("mensagemCancelarPagamento");
    const confirmar = document.getElementById("confirmarCancelamentoPagamento");

    mensagem.innerHTML =
        "Tem certeza que deseja cancelar este pagamento?<br><br>" +
        "Essa ação <strong>não pode</strong> ser desfeita.";

    confirmar.href =
        "../../php/delete_pagamento.php?id=" +
        idPagamento +
        "&pagina=<?php echo (int)$pagina; ?>";

    modal.style.display = "flex";
}

function fecharModalPagamento() {
    document.getElementById("modalCancelarPagamento").style.display = "none";
}
</script>


    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>

</html>