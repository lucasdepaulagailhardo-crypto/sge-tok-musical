<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}
include('../../php/conexao.php');

// Pega os filtros de aluno, curso e professor enviados pela URL e remove espaços extras.
$filtroAluno = isset($_GET['aluno']) ? trim($_GET['aluno']) : '';
$filtroCurso = isset($_GET['curso']) ? trim($_GET['curso']) : '';
$filtroProfessor = isset($_GET['professor']) ? trim($_GET['professor']) : '';

// Define quantos registros aparecem por página, calcula a página atual e a posição inicial dos registros.

$porPagina = 4;

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;

$inicio = ($pagina - 1) * $porPagina;

// Cria as consultas para buscar os alunos ativos e contar quantos alunos ativos existem, evitando duplicados causados pelo JOIN com Aula

$sql = "SELECT DISTINCT Aluno.* FROM Aluno 
LEFT JOIN Aula ON Aluno.ID_aluno = Aula.COD_aluno
    WHERE Status_aluno = 'ATIVO'";

$sqlTotal = "SELECT COUNT(DISTINCT Aluno.ID_aluno) as total FROM Aluno
LEFT JOIN Aula ON Aluno.ID_aluno = Aula.COD_aluno
 WHERE Status_aluno = 'ATIVO'";

// Cria um array para armazenar os valores dos filtros e uma variável para definir o tipo dos parâmetros
$params = [];
$tipo = '';

// Adiciona à consulta os filtros preenchidos de aluno, curso e professor, armazenando seus valores e tipos para o bind_param.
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


// Ordena os alunos pelo nome, aplica a paginação, executa as consultas e calcula o total de páginas.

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
        // Verifica se existem cursos e mostra cada um no select, mantendo selecionado o curso escolhido anteriormente pelo filtro.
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

    <?php
    // Cria a URL da página do aluno, passando o ID dele como parâmetro.
    $urlAluno = 'Lista_alunos.php?id=' . $aluno['ID_aluno'];

    // Adiciona o filtro à URL, caso ele tenha sido preenchido//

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

    <!-- Destaca o aluno selecionado e, ao clicar na linha, abre a página dele mantendo o filtro e a página atual-->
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
                <!-- Mostra o botão de voltar para a página anterior, mantendo os filtros atuais
                 Código de paginação desenvolvido com auxílio de inteligência artificial (ChatGPT)-->
                    <?php if ($pagina > 1) { ?>
                        <?php
                        $paramsPrev = $_GET;
                        $paramsPrev['pagina'] = $pagina - 1;
                        ?>
                        <a href="?<?php echo http_build_query($paramsPrev); ?>">←</a>


                    <?php } // Mostra o botão para avançar para a próxima página, mantendo os filtros atuais ?>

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
    <!-- Mostra os dados do aluno selecionado ou uma mensagem pedindo para selecionar um aluno na lista -->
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
            <!-- Verifica se existe um ID de aluno informado na URL-->
            <?php if (isset($_GET['id'])) { ?>
        <!--Cria o link para editar o aluno selecionado ou exibe um aviso caso nenhum aluno tenha sido selecionado-->
                <a href="Editar_aluno.php?id=<?php echo $_GET['id']; ?>&pagina=<?php echo $pagina; ?>" class="edit">Editar aluno</a>
            <?php } else { ?>
                <a href="#" class="edit" onclick="alert('Selecione um aluno primeiro!'); return false;">
                    Editar aluno
                </a>

                


            <?php } // Cria o botão para desativar o aluno selecionado ou mostra um aviso caso nenhum aluno tenha sido selecionado ?>

       <?php if ($alunoSelecionado) { ?>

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