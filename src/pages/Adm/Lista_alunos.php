<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
include('../../php/conexao.php');

$filtroAluno = isset($_GET['aluno']) ? trim($_GET['aluno']) : '';
$filtroCurso = isset($_GET['curso']) ? trim($_GET['curso']) : '';
$filtroProfessor = isset($_GET['professor']) ? trim($_GET['professor']) : '';

$porPagina = 4;

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;

$inicio = ($pagina - 1) * $porPagina;

$sql = "SELECT DISTINCT Aluno.* FROM Aluno 
LEFT JOIN Aula ON Aluno.ID_aluno = Aula.COD_aluno
    WHERE Status_aluno = 'ATIVO'";

$sqlTotal = "SELECT COUNT(DISTINCT Aluno.ID_aluno) as total FROM Aluno
LEFT JOIN Aula ON Aluno.ID_aluno = Aula.COD_aluno
 WHERE Status_aluno = 'ATIVO'";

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
} elseif (!isset($_GET['professor'])) {
    $sql .= " AND Aula.COD_professor = ? ";
    $sqlTotal .= " AND Aula.COD_professor = ? ";
    $filtroProfessor = $_SESSION['id_professor'];
    $params[] = $filtroProfessor;
    $tipo .= "i";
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

$alunoSelecionado = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sqlInfo = "SELECT * FROM Aluno WHERE ID_aluno = ?";
    $stmt = $conexao->prepare($sqlInfo);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $alunoSelecionado = $stmt->get_result()->fetch_assoc();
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
            <li><a href="Cadastro_aula.php">Cadastrar Aula</a></li>
            <li><a href="Pagamento.php"> Pagamento</a></li>
            <li><a href="../../php/logout.php" onclick="return confirmarSaida();">Sair</a></li>
            <li><a href="Editar_adm.php" class="welcome">Olá, Admin-<?php echo nomeExibido($_SESSION['usuario']); ?></a></li>
        </ul>
    </nav>
    <main>
        <h1>Lista de alunos (Adm)</h1>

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

                <h2> Alunos <i class='bx bx-group'></i></h2>

                <table class="table-students">
                    <tbody>
                        <?php while ($aluno = $resultado->fetch_assoc()) { ?>

                            <tr class="professor-item <?php echo (isset($_GET['id']) && $_GET['id'] == $aluno['ID_aluno']) ? 'selecionado' : ''; ?>"
                                onclick="window.location='Lista_alunos.php?id=<?php echo $aluno['ID_aluno']; ?>&pagina=<?php echo $pagina; ?>'">

                                <td>
                                    <?php echo htmlspecialchars($aluno['Nome_aluno']); ?>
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

                <h2>Informações do aluno <i class='bx bx-id-card'></i></h2>

                <div class="data">

                    <?php if ($alunoSelecionado) { ?>

                        <p><strong>Nome:</strong>
                            <?= $alunoSelecionado['Nome_aluno']; ?>
                        </p>

                        <p><strong>Telefone:</strong>
                            <?= $alunoSelecionado['Telefone_aluno']; ?>
                        </p>

                        <p><strong>RG:</strong>
                            <?= $alunoSelecionado['RG_aluno']; ?>
                        </p>

                        <p><strong>Status:</strong>
                            <?= $alunoSelecionado['Status_aluno']; ?>
                        </p>

                        <p><strong>CPF:</strong>
                            <?= $alunoSelecionado['Cpf_aluno']; ?>
                        </p>

                        <p><strong>Endereço:</strong>
                            <?= $alunoSelecionado['Endereco_aluno']; ?>
                        </p>

                        <p><strong>Matrícula:</strong>
                            <?= $alunoSelecionado['Data_matricula']; ?>
                        </p>

                        <p><strong>Nasimento:</strong>
                            <?= $alunoSelecionado['Data_nascimento']; ?>
                        </p>

                        <p><strong>Telefone responsável:</strong>
                            <?= $alunoSelecionado['Telefone_responsavel']; ?>
                        </p>

                        <p><strong>Nome responsável:</strong>
                            <?= $alunoSelecionado['Nome_responsavel']; ?>
                        </p>


                    <?php } else { ?>

                        <p>Selecione um aluno na lista.</p>

                    <?php } ?>
                </div>

            </div>

        </div>
        <div class="btn">
            <a href="Cadastro_aluno.php" class="add">Adicionar aluno</a>
            <?php if (isset($_GET['id'])) { ?>
                <a href="Editar_aluno.php?id=<?php echo $_GET['id']; ?>&pagina=<?php echo $pagina; ?>" class="edit">Editar aluno</a>
            <?php } else { ?>
                <a href="#" class="edit" onclick="alert('Selecione um aluno primeiro!'); return false;">
                    Editar aluno
                </a>
            <?php } ?>

            <?php if (isset($_GET['id'])) { ?>

                <a href="../../php/delete_aluno.php?id=<?php echo $_GET['id']; ?>"
                    class="delete"
                    onclick="return confirm('Deseja desativar este aluno?');">
                    Excluir aluno
                </a>

            <?php } else { ?>

                <a href="#" class="delete" onclick="alert('Selecione um aluno primeiro!'); return false;">
                    Excluir aluno
                </a>

            <?php } ?>
        </div>
    </main>


    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>

</html>