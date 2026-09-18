<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location:../Adm/Login.php");
    exit();
}

include('../../php/conexao.php');

$filtroCurso = isset($_GET['curso']) ? trim($_GET['curso']) : '';
$filtroProfessor = isset($_GET['professor']) ? trim($_GET['professor']) : '';

$sql = "SELECT DISTINCT Professor.* FROM Professor 
        LEFT JOIN Aula ON Aula.COD_professor = Professor.ID_professor
        WHERE Professor.Status_professor = 'ATIVO'
        ";

$params = [];
$tipo = '';

if (!empty($filtroCurso)) {
    $sql .= " AND Aula.COD_curso = ? ";
    $params[] = $filtroCurso;
    $tipo .= 'i';
}
if (!empty($filtroProfessor)) {
    $sql .= " AND Professor.Nome_professor LIKE ? ";
    $params[] = "%" . $filtroProfessor . "%";
    $tipo .= 's';
}

$sql .= " ORDER BY Professor.Nome_professor";

$tipoQuery = $tipo;
$paramsQuery = $params;

$stmt = $conexao->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($tipoQuery, ...$paramsQuery);
}
$stmt->execute();

$resultado = $stmt->get_result();

//Consulta sobre cursos registrados
$sqlCursos = "SELECT * FROM Curso ORDER BY Nome_curso";
$resultadoCursos = $conexao->query($sqlCursos);


$professorSelecionado = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sqlInfo = "SELECT * FROM Professor WHERE ID_professor = ?";
    $stmt = $conexao->prepare($sqlInfo);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $professorSelecionado = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de professores</title>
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
        <h1>Lista de professores </h1>

        <div class="filtros">

            <form method="GET">

                <input
                    type="text"
                    name="professor"
                    placeholder="Pesquisar professor..."
                    value="<?php echo $_GET['professor'] ?? ''; ?>">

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

                <button type="submit">

                    <i class='bx bx-search'></i>

                    Pesquisar

                </button>
            </form>
        </div>

        <?php
        if (isset($_SESSION['mensagem'])) {
            echo "<p class='ok' id='erro_login'>" . $_SESSION['mensagem'] . "</p>";
            unset($_SESSION['mensagem']);
        }
        ?>

        <div class="container-students">


            <div class="list">

                <h2> Professores <i class='bx bx-group'></i></h2>

                <table class="table-students">
                    <tbody>
                        

    <?php while ($professor = $resultado->fetch_assoc()) { ?>

    <?php
    $urlProfessor = 'Lista_professores.php?id=' . $professor['ID_professor'];

    if (!empty($filtroProfessor)) {
        $urlProfessor .= '&professor=' . urlencode($filtroProfessor);
    }

    if (!empty($filtroCurso)) {
        $urlProfessor .= '&curso=' . urlencode($filtroCurso);
    }
    ?>

    <tr class="professor-item <?php echo (isset($_GET['id']) && $_GET['id'] == $professor['ID_professor']) ? 'selecionado' : ''; ?>"
        onclick="window.location='<?php echo $urlProfessor; ?>'">

        <td>
            <?php echo htmlspecialchars($professor['Nome_professor']); ?>
        </td>

    </tr>

<?php } ?>

</tbody>
</table>
            </div>

            <div class="info">

                <h2>Informações do professor <i class='bx bx-id-card'></i></h2>

                <div class="data">

                    <?php if ($professorSelecionado) { ?>

                        <p><strong>Nome:</strong>
                            <?= $professorSelecionado['Nome_professor']; ?>
                        </p>

                        <p><strong>Telefone:</strong>
                            <?= $professorSelecionado['Telefone_professor']; ?>
                        </p>

                        <p><strong>E-mail:</strong>
                            <?= $professorSelecionado['Email_professor']; ?>
                        </p>

                        <p><strong>Status:</strong>
                            <?= $professorSelecionado['Status_professor']; ?>
                        </p>

                        <p><strong>Tipo:</strong>
                            <?= $professorSelecionado['Tipo_professor']; ?>
                        </p>

                    <?php } else { ?>

                        <p>Selecione um professor na lista.</p>

                    <?php } ?>



                </div>

            </div>

        </div>
        <div class="btn">
            <a href="Cadastro_professor.php" class="add">Adicionar professor</a>
            <?php if (isset($_GET['id'])) { ?>

                <a href="Editar_professor.php?id=<?php echo $_GET['id']; ?>" class="edit">
                    Editar professor
                </a>

            <?php } else { ?>

                <a href="#" class="edit" onclick="alert('Selecione um professor primeiro!'); return false;">
                    Editar professor
                </a>

            <?php } ?>

            <?php if (isset($_GET['id'])) { ?>

                <a href="../../php/delete_professor.php?id=<?php echo $_GET['id']; ?>"
                    class="delete"
                    onclick="return confirm('Deseja desativar este professor?');">
                    Desativar professor
                </a>

            <?php } else { ?>

                <a href="#" class="delete" onclick="alert('Selecione um professor primeiro!'); return false;">
                    Desativar professor
                </a>

            <?php } ?>
        </div>
    </main>


    <script src="../../js/mobile-navbar.js"></script>
    <script src="../../js/logout.js"></script>
    <script src="../../js/ocult.js"></script>

</body>

</html>