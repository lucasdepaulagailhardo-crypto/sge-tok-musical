<?php
session_start();
//Esta lista é parecida com a do ADM, a diferença é que aqui aparece apenas alunos do prof logado

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
include('../../php/conexao.php');
$idProfessor = $_SESSION['id_professor'];

$filtroAluno = isset($_GET['aluno']) ? trim($_GET['aluno']) : '';
$filtroCurso = isset($_GET['curso']) ? trim($_GET['curso']) : '';
$filtroProfessor = $idProfessor;

$porPagina = 4;

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;

$inicio = ($pagina - 1) * $porPagina;

$sql = "
SELECT DISTINCT Aluno.*
FROM Aluno
INNER JOIN Aula ON Aula.COD_aluno = Aluno.ID_aluno
WHERE Aluno.Status_aluno = 'ATIVO'
AND Aula.COD_professor = ?";

$sqlTotal = "
SELECT COUNT(DISTINCT Aluno.ID_aluno) as total
FROM Aluno
INNER JOIN Aula ON Aula.COD_aluno = Aluno.ID_aluno
WHERE Aluno.Status_aluno = 'ATIVO'
AND Aula.COD_professor = ?
";

$params = [];
$params[] = $idProfessor;
$tipo = 'i';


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

$paramQuery = $params;
$paramQuery[] = $inicio;
$paramQuery[] = $porPagina;
$tipoQuery = $tipo . 'ii';

$sql .= " ORDER BY Aluno.Nome_aluno
LIMIT ?, ?
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param($tipoQuery, ...$paramQuery);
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
$sqlCursos = "SELECT DISTINCT Curso.* FROM Curso 
INNER JOIN Aula ON Aula.COD_curso = Curso.ID_curso 
WHERE Aula.COD_professor = ?
ORDER BY Curso.Nome_curso";
$stmtCursos = $conexao->prepare($sqlCursos);
$stmtCursos->bind_param("i", $idProfessor);
$stmtCursos->execute();
$resultadoCursos = $stmtCursos->get_result();

//Consulta sobre professores registrados
$sqlProfessores = "SELECT DISTINCT Professor.* FROM Professor 
WHERE Professor.ID_professor = ?
ORDER BY Nome_professor";
$stmtProfessores = $conexao->prepare($sqlProfessores);
$stmtProfessores->bind_param("i", $idProfessor);
$stmtProfessores->execute();
$resultadoProfessores = $stmtProfessores->get_result();

$alunoSelecionado = null;
$temAulaAtiva = false;

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Busca o aluno selecionado
    $sqlInfo = "SELECT * FROM Aluno WHERE ID_aluno = ?";
    $stmt = $conexao->prepare($sqlInfo);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $alunoSelecionado = $stmt->get_result()->fetch_assoc();
    $stmt->close();


    // Verifica se o aluno possui aula ativa
    $sqlVerificaAula = "
        SELECT COUNT(*) AS total
        FROM Aula
        WHERE COD_aluno = ?
        AND Status_aula = 'ATIVO'
    ";

    $stmt = $conexao->prepare($sqlVerificaAula);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultadoAula = $stmt->get_result();
    $dadosAula = $resultadoAula->fetch_assoc();

    $temAulaAtiva = $dadosAula['total'] > 0;

    $stmt->close();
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
        <h1>Lista de alunos</h1>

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


             


                    <?php
                    if ($resultadoProfessores && $resultadoProfessores->num_rows > 0) {
                        while ($professor = $resultadoProfessores->fetch_assoc()) {
                            $selected = (isset($_SESSION['id_professor']) && $_SESSION['id_professor'] == $professor['ID_professor']) ? 'selected' : '';

                           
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

    <?php
$urlAluno = 'Lista_aluno_professor.php?id=' . $aluno['ID_aluno'];

if (!empty($filtroAluno)) {
    $urlAluno .= '&aluno=' . urlencode($filtroAluno);
}

if (!empty($filtroCurso)) {
    $urlAluno .= '&curso=' . urlencode($filtroCurso);
}

if (!empty($filtroProfessor)) {
    $urlAluno .= '&professor=' . urlencode($filtroProfessor);
}
?>

    <tr class="professor-item <?php echo (isset($_GET['id']) && $_GET['id'] == $aluno['ID_aluno']) ? 'selecionado' : ''; ?>"
        onclick="window.location='<?php echo $urlAluno; ?>&pagina=<?php echo $pagina; ?>'">

        <td>
            <?php echo htmlspecialchars($aluno['Nome_aluno']); ?>
        </td>

    </tr>

<?php } ?>

</tbody>
</table>

                <div class="paginas">

                    <?php if ($pagina > 1) { ?>
                        <a href="?pagina=<?php echo $pagina - 1; ?>">
                            ←
                        </a>
                    <?php } ?>

                    <?php if ($pagina < $totalPaginas) { ?>
                        <a href="?pagina=<?php echo $pagina + 1; ?>">
                            →
                        </a>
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

                        <p><strong>CEP:</strong>
                            <?= $alunoSelecionado['Cep_aluno']; ?>
                        </p>

                        <p><strong>Rua:</strong>
                            <?= $alunoSelecionado['Rua_aluno']; ?>
                        </p>

                        <p><strong>Bairro:</strong>
                            <?= $alunoSelecionado['Bairro_aluno']; ?>
                        </p>

                        <p><strong>Cidade:</strong>
                            <?= $alunoSelecionado['Cidade_aluno']; ?>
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
                <a href="Editar_aluno.php?id=<?php echo $_GET['id']; ?>" class="edit">Editar aluno</a>
            <?php } else { ?>
                <a href="#" class="edit" onclick="alert('Selecione um aluno primeiro!'); return false;">
                    Editar aluno
                </a>
            <?php } ?>

            <?php if (isset($_GET['id'])) { ?>

                <a class="delete"
       href="#"
       onclick="abrirModalAluno(
           <?= $alunoSelecionado['ID_aluno']; ?>,
           <?= $temAulaAtiva ? 'true' : 'false'; ?>
       ); return false;">
        Desativar
    </a>

<?php } else { ?>

    <a href="#"
       class="delete"
       onclick="alert('Selecione um aluno primeiro!'); return false;">
        Desativar aluno
    </a>

<?php } ?>

           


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
        </div>

    </main>

        <script>

function abrirModalAluno(idAluno, temAulaAtiva) {

    const modal = document.getElementById("modalDesativar");
    const mensagem = document.getElementById("mensagemDesativar");
    const confirmar = document.getElementById("confirmarDesativacao");

    if (temAulaAtiva) {

        mensagem.innerHTML =
            "Não é possível desativar este aluno.<br><br>" +
            "O aluno ainda está cadastrado em uma ou mais " +
            "<strong>aulas ativas</strong>.";

        // Esconde o botão de confirmação
        confirmar.style.display = "none";

    } else {

        mensagem.innerHTML =
            "Tem certeza que deseja desativar este aluno?";

        // Mostra o botão de confirmação
        confirmar.style.display = "inline-block";

        confirmar.href =
            "../../php/delete_aluno.php?id=" + idAluno;
    }

    modal.style.display = "flex";
}


function fecharModal() {

    document.getElementById("modalDesativar").style.display = "none";

    // Garante que o botão volte a aparecer
    document.getElementById("confirmarDesativacao").style.display =
        "inline-block";
}
</script>

    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>


</body>

</html>